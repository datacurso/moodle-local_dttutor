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
 *   into unlimited answers;
 * - each user has a bounded number of questions per course and day ({@see daily_quota}), reserved
 *   before anything is asked of the service.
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

    /** @var string Prefix of the counter rows holding the messages used by each conversation. */
    private const COUNTER_PREFIX = 'msgcount_';

    /** @var string Component the counter rows are stored under in config_plugins. */
    private const COUNTER_PLUGIN = 'local_dttutor';

    /** @var string Type of the lock factory the counters share. */
    private const LOCK_TYPE = 'local_dttutor_msgcount';

    /** @var string[] Error codes this gate raises itself; any other failure means the counter is unavailable. */
    private const OWN_ERRORS = ['error_conversation_message_limit', 'error_conversation_counter_unavailable'];

    /** @var string[] Error codes of the AI Provider whose message is written for the user and is shown as it comes. */
    private const PROVIDER_MESSAGE_ERRORCODES = [
        'request_site_limit_reached',
        'request_limit_unavailable',
        'request_signature_invalid',
    ];

    /** @var int Seconds a message waits for the lock of its conversation. */
    private const LOCK_TIMEOUT = 5;

    /** @var int Seconds after which a lock left by a dead request is released. */
    private const LOCK_MAX_LIFETIME = 30;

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
     * Whether an error is the AI Provider refusing a request because of the request limit, because the user
     * already has a request running, or for one of the other refusals it words for the user (license over its site
     * limit, request counter unavailable, signature not accepted).
     *
     * @param \Throwable $error Error thrown while contacting the service.
     * @return bool
     */
    public static function is_limit_refusal(\Throwable $error): bool {
        if (!($error instanceof \moodle_exception)) {
            return false;
        }
        return $error->errorcode === 'error_ratelimit_exceeded'
            || $error->errorcode === 'error_request_in_progress'
            || self::is_unexplained_refusal($error)
            || self::is_provider_message_refusal($error);
    }

    /**
     * Whether an error is a 429 of the request limit that the installed AI Provider raises as a plain HTTP error,
     * because its release does not know that answer. It gives no moment to try again.
     *
     * @param \moodle_exception $error The error.
     * @return bool
     */
    private static function is_unexplained_refusal(\moodle_exception $error): bool {
        return $error->module === 'aiprovider_datacurso'
            && $error->errorcode === 'httperror'
            && (int)$error->a === 429;
    }

    /**
     * Whether an error is a refusal whose message the AI Provider writes for the user.
     *
     * The provider raises the refusal of an unavailable counter under the code of its generic HTTP error, so it is
     * told apart by its class.
     *
     * @param \moodle_exception $error The error.
     * @return bool
     */
    private static function is_provider_message_refusal(\moodle_exception $error): bool {
        return in_array($error->errorcode, self::PROVIDER_MESSAGE_ERRORCODES, true)
            || $error instanceof \aiprovider_datacurso\local\request_limit_unavailable;
    }

    /**
     * The message that tells the user a conversation could not be started because of the limit.
     *
     * @param \Throwable $error The refusal, see {@see self::is_limit_refusal()}.
     * @return string Message with the time to try again, in the language of the user.
     */
    public static function limit_message(\Throwable $error): string {
        if ($error instanceof \moodle_exception && $error->errorcode === 'error_request_in_progress') {
            return get_string('error_request_in_progress', 'local_dttutor');
        }
        if ($error instanceof \moodle_exception && self::is_provider_message_refusal($error)) {
            // The provider words these in the language of the user.
            return $error->getMessage();
        }
        $resetat = property_exists($error, 'resetat') ? (int)$error->resetat : 0;
        return self::retry_message($resetat);
    }

    /**
     * The limit message with the moment to try again, or the one that says "later" when there is none.
     *
     * The moment is worded by the AI provider, relative to now, in the language and time zone of the user.
     *
     * @param int $resetat Unix time the user may try again, 0 when unknown.
     * @return string
     */
    public static function retry_message(int $resetat): string {
        if ($resetat <= 0) {
            return get_string('error_ratelimit_exceeded_later', 'local_dttutor');
        }
        return get_string(
            'error_ratelimit_exceeded',
            'local_dttutor',
            \local_dttutor\local\provider_support::format_reset_time($resetat)
        );
    }

    /**
     * The whole gate for one question: reserve it in the daily quota, then start the conversation,
     * then admit the message. When the quota refuses, the start is never called, so nothing is asked
     * of the service.
     *
     * @param int $userid User asking.
     * @param int $courseid Course of the conversation.
     * @param int|null $cmid Module of the conversation, or null for the whole course.
     * @param callable $startsession Starts the conversation with the service and returns its handle, or null.
     * @return array ['refusal' => array|null as in {@see self::admit()}, 'sessionid' => string|null]
     */
    public static function open(int $userid, int $courseid, ?int $cmid, callable $startsession): array {
        try {
            daily_quota::reserve($userid, $courseid);
        } catch (\moodle_exception $e) {
            $exhausted = $e->errorcode === 'error_daily_message_limit';
            return [
                'refusal' => [
                    'status' => $exhausted ? 429 : 503,
                    'body' => [
                        'error' => $exhausted ? 'daily_message_limit' : 'conversation_not_started',
                        'message' => $e->getMessage(),
                    ],
                ],
                'sessionid' => null,
            ];
        }

        $sessionid = null;
        $startfailure = null;
        try {
            $sessionid = $startsession();
        } catch (\Throwable $e) {
            $startfailure = $e;
        }

        return [
            'refusal' => self::admit($userid, $courseid, $cmid, $sessionid, $startfailure),
            'sessionid' => $sessionid,
        ];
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
     * The counter is a row of the database (config_plugins, read and written directly, never through
     * the cached config API), so it survives a cache purge, an upgrade or a cache store evicting keys,
     * and is shared by every web server. The read, the increment and the write happen under a Moodle
     * lock, so two simultaneous messages cannot both take the last place. It fails closed: when the
     * lock or the counter cannot be used the message is refused.
     *
     * @param string $sessionid Conversation handle.
     * @param int $locktimeout Seconds to wait for the lock of the conversation.
     * @throws \moodle_exception When the conversation already took its maximum of messages, or the
     *                           counter could not be read or written.
     */
    public static function take_message(string $sessionid, int $locktimeout = self::LOCK_TIMEOUT): void {
        global $DB;

        $max = self::max_messages();
        if ($max === 0) {
            return;
        }

        $name = self::counter_name($sessionid);
        $lock = null;
        try {
            $factory = \core\lock\lock_config::get_lock_factory(self::LOCK_TYPE);
            $lock = $factory->get_lock($name, $locktimeout, self::LOCK_MAX_LIFETIME);
            if ($lock === false) {
                throw new \moodle_exception('error_conversation_counter_unavailable', 'local_dttutor');
            }

            $conditions = ['plugin' => self::COUNTER_PLUGIN, 'name' => $name];
            $row = $DB->get_record('config_plugins', $conditions, 'id, value');
            $used = $row ? (int)$row->value : 0;
            if ($used >= $max) {
                throw new \moodle_exception('error_conversation_message_limit', 'local_dttutor', '', $max);
            }
            if ($row) {
                $DB->set_field('config_plugins', 'value', (string)($used + 1), ['id' => $row->id]);
            } else {
                $DB->insert_record('config_plugins', (object)($conditions + ['value' => '1']));
            }
        } catch (\Throwable $e) {
            if ($e instanceof \moodle_exception && in_array($e->errorcode, self::OWN_ERRORS, true)) {
                throw $e;
            }
            debugging('Conversation counter unavailable: ' . get_class($e), DEBUG_DEVELOPER);
            throw new \moodle_exception('error_conversation_counter_unavailable', 'local_dttutor');
        } finally {
            if ($lock) {
                $lock->release();
            }
        }
    }

    /**
     * Messages a conversation has taken so far.
     *
     * @param string $sessionid Conversation handle.
     * @return int
     */
    public static function messages_taken(string $sessionid): int {
        global $DB;
        $value = $DB->get_field('config_plugins', 'value', [
            'plugin' => self::COUNTER_PLUGIN,
            'name' => self::counter_name($sessionid),
        ]);
        return $value === false ? 0 : (int)$value;
    }

    /**
     * Forget the messages taken by a conversation that no longer exists.
     *
     * @param string $sessionid Conversation handle.
     */
    public static function forget(string $sessionid): void {
        global $DB;
        $DB->delete_records('config_plugins', [
            'plugin' => self::COUNTER_PLUGIN,
            'name' => self::counter_name($sessionid),
        ]);
    }

    /**
     * Name of the counter row of a conversation.
     *
     * @param string $sessionid Conversation handle.
     * @return string
     */
    private static function counter_name(string $sessionid): string {
        return self::COUNTER_PREFIX . sha1($sessionid);
    }
}
