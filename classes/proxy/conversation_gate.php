<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

namespace local_dttutor\proxy;

use local_dttutor\session_store;

/**
 * Gate between the start of a conversation and the answers given in it (DTT-SEC-006-R1).
 *
 * The AI Provider counts the start of a conversation (`/chat/start/v2`) against the request limit of
 * the user. The answer itself travels through the chat proxy, outside the provider, so it is never
 * counted there. Without this gate a refused or failed start could be ignored and the answer would
 * still be given. The gate closes that way round:
 *
 * - an answer is only given in a conversation the user has started through the counted path: the
 *   conversation is the one Moodle stored for that user, course and module when the start succeeded,
 *   and it is never taken from the browser;
 * - each conversation accepts a bounded number of messages, so one counted start cannot be turned
 *   into unlimited answers.
 *
 * @package    local_dttutor
 * @copyright  2026 Datacurso
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class conversation_gate {
    /**
     * Messages one conversation accepts when the administrator configured nothing.
     *
     * A study session is a few dozen exchanges at most; thirty leaves room for a long one. With the
     * default of ten conversations a day in the AI Provider, one user can obtain at most 300 answers
     * a day.
     */
    public const DEFAULT_MAX_MESSAGES = 30;

    /** @var string Setting holding the messages one conversation accepts; 0 turns the cap off. */
    public const SETTING = 'maxconversationmessages';

    /** @var string Prefix of the cache keys holding the messages used by each conversation. */
    private const CACHE_PREFIX = 'msgcount_';

    /**
     * Messages one conversation accepts.
     *
     * @return int The cap; 0 when the administrator turned it off explicitly.
     */
    public static function max_messages(): int {
        $value = get_config('local_dttutor', self::SETTING);
        if ($value === false || $value === null || trim((string)$value) === '' || !is_numeric($value)) {
            return self::DEFAULT_MAX_MESSAGES;
        }
        return max(0, (int)$value);
    }

    /**
     * Whether an error is the AI Provider refusing a request because of the request limit.
     *
     * @param \Throwable $error Error thrown while contacting the service.
     * @return bool
     */
    public static function is_limit_refusal(\Throwable $error): bool {
        return $error instanceof \moodle_exception && $error->errorcode === 'error_ratelimit_exceeded';
    }

    /**
     * The message that tells the user a conversation could not be started because of the limit.
     *
     * @param \Throwable $error The refusal, see {@see self::is_limit_refusal()}.
     * @return string Message with the time to try again, in the language of the user.
     */
    public static function limit_message(\Throwable $error): string {
        $resetat = property_exists($error, 'resetat') ? (int)$error->resetat : 0;
        if ($resetat <= 0) {
            return get_string('error_ratelimit_exceeded_later', 'local_dttutor');
        }
        return get_string(
            'error_ratelimit_exceeded',
            'local_dttutor',
            userdate($resetat, get_string('strftimedatetime', 'langconfig'))
        );
    }

    /**
     * Decide whether the answer of a message may be requested, and the refusal to give when it may not.
     *
     * The single decision point of the chat proxy: it is taken after the start of the conversation
     * was attempted and before anything is asked of the service that answers.
     *
     * @param int $userid User asking.
     * @param int $courseid Course of the conversation.
     * @param int|null $cmid Module of the conversation, or null for the whole course.
     * @param string|null $sessionid Conversation handle the start returned, null when there is none.
     * @param \Throwable|null $startfailure Why the start failed, null when it did not.
     * @return array|null Null when the message is admitted (it has been taken from the conversation), or the
     *                    refusal as ['status' => HTTP status, 'body' => ['error' => code, 'message' => text]].
     */
    public static function admit(int $userid, int $courseid, ?int $cmid, ?string $sessionid, ?\Throwable $startfailure): ?array {
        if ($startfailure !== null && self::is_limit_refusal($startfailure)) {
            \local_dttutor_log('CONVERSATION_START_LIMITED', [], true);
            return [
                'status' => 429,
                'body' => ['error' => 'conversation_limit_exceeded', 'message' => self::limit_message($startfailure)],
            ];
        }

        if ($startfailure !== null) {
            // Say what the user can act on (no licence) instead of a generic refusal.
            \local_dttutor_log('SESSION_START_FAILED', ['exception' => get_class($startfailure)], true);
            return [
                'status' => 503,
                'body' => [
                    'error' => 'conversation_not_started',
                    'message' => handler::unavailable_response($startfailure)['error'],
                ],
            ];
        }

        try {
            self::assert_started($userid, $courseid, $cmid, $sessionid);
            self::take_message((string)$sessionid);
        } catch (\moodle_exception $e) {
            $full = $e->errorcode === 'error_conversation_message_limit';
            return [
                'status' => $full ? 429 : 503,
                'body' => [
                    'error' => $full ? 'conversation_message_limit' : 'conversation_not_started',
                    'message' => $e->getMessage(),
                ],
            ];
        }

        return null;
    }

    /**
     * Refuse an answer unless the conversation was started, through the counted path, by this user.
     *
     * The conversation is the handle Moodle stored for the user, course and module once the service
     * accepted the start; nothing the browser sends takes part in the choice.
     *
     * @param int $userid User asking.
     * @param int $courseid Course of the conversation.
     * @param int|null $cmid Module of the conversation, or null for the whole course.
     * @param string|null $sessionid Conversation handle the start returned, null when it failed.
     * @throws \moodle_exception When the conversation was not started for this user.
     */
    public static function assert_started(int $userid, int $courseid, ?int $cmid, ?string $sessionid): void {
        $stored = session_store::get_remote_session_id($userid, $courseid, $cmid);
        if ($sessionid === null || $sessionid === '' || $stored === null || $stored !== $sessionid) {
            throw new \moodle_exception('error_conversation_not_started', 'local_dttutor');
        }
    }

    /**
     * Take one message of the conversation, or refuse it when the conversation is full.
     *
     * Called before the answer is requested, so a refused message costs nothing. A message that is
     * taken counts even when its answer fails: the cap bounds attempts, not successes.
     *
     * @param string $sessionid Conversation handle.
     * @throws \moodle_exception When the conversation already took its maximum of messages.
     */
    public static function take_message(string $sessionid): void {
        $max = self::max_messages();
        if ($max === 0) {
            return;
        }

        $cache = self::cache();
        $key = self::cache_key($sessionid);
        $used = $cache === null ? 0 : (int)$cache->get($key);
        if ($used >= $max) {
            throw new \moodle_exception('error_conversation_message_limit', 'local_dttutor', '', $max);
        }
        $cache?->set($key, $used + 1);
    }

    /**
     * Messages a conversation has taken so far.
     *
     * @param string $sessionid Conversation handle.
     * @return int
     */
    public static function messages_taken(string $sessionid): int {
        $cache = self::cache();
        return $cache === null ? 0 : (int)$cache->get(self::cache_key($sessionid));
    }

    /**
     * Forget the messages taken by a conversation that no longer exists.
     *
     * @param string $sessionid Conversation handle.
     */
    public static function forget(string $sessionid): void {
        self::cache()?->delete(self::cache_key($sessionid));
    }

    /**
     * Cache key of a conversation.
     *
     * @param string $sessionid Conversation handle.
     * @return string
     */
    private static function cache_key(string $sessionid): string {
        return self::CACHE_PREFIX . sha1($sessionid);
    }

    /**
     * Cache holding the counters; it is the one of the conversations, so it is shared by every web server.
     *
     * @return \cache|null Null when the cache cannot be built.
     */
    private static function cache(): ?\cache {
        try {
            return \cache::make('local_dttutor', 'sessions');
        } catch (\Throwable $e) {
            debugging('Conversation cache unavailable: ' . get_class($e), DEBUG_DEVELOPER);
            return null;
        }
    }
}
