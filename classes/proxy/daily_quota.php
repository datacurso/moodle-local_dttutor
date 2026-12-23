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

/**
 * Cumulative quota of questions one user may ask the tutor in one course in one day (DTT-SEC-006-R1).
 *
 * The window is the calendar day of the site time zone, not of the user: a user can change the
 * time zone of the profile, which would otherwise open a new window at will.
 *
 * Each user and course has one row in user_preferences holding "day:used". It is read and written
 * directly, never through the preference API, whose copy kept in the session is stale when the same
 * user has several sessions; so it survives a cache purge and is shared by every web server. Core
 * removes it with the user. It does not depend on the stored conversations: deleting one gives no
 * question back.
 *
 * A question is reserved before anything is asked of the service and counts even when its answer
 * fails. It fails closed: when the lock or the counter cannot be used the question is refused.
 *
 * @package    local_dttutor
 * @copyright  2026 Datacurso
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class daily_quota {
    /** @var int Questions per user, course and day when the administrator configured nothing. */
    public const DEFAULT_MAX_MESSAGES = 100;

    /** @var string Setting holding the daily quota; 0 accepts no question at all. */
    public const SETTING = 'maxdailymessages';

    /** @var string Prefix of the preference name of a counter, followed by the course id. */
    public const PREFERENCE_PREFIX = 'local_dttutor_dayquota_';

    /** @var string Type of the lock factory the counters share. */
    private const LOCK_TYPE = 'local_dttutor_dayquota';

    /** @var string[] Error codes raised here; any other failure means the counter is unavailable. */
    private const OWN_ERRORS = ['error_daily_message_limit', 'error_conversation_counter_unavailable'];

    /** @var int Seconds a question waits for the lock of its counter. */
    private const LOCK_TIMEOUT = 5;

    /** @var int Seconds after which a lock left by a dead request is released. */
    private const LOCK_MAX_LIFETIME = 30;

    /**
     * Questions one user may ask in one course in one day.
     *
     * There is no unlimited value: anything that is not a whole number of zero or more is the default.
     *
     * @return int
     */
    public static function max_messages(): int {
        $value = trim((string)get_config('local_dttutor', self::SETTING));
        return ctype_digit($value) ? (int)$value : self::DEFAULT_MAX_MESSAGES;
    }

    /**
     * Reserve one question of today, or refuse it.
     *
     * @param int $userid User asking.
     * @param int $courseid Course the question is asked in.
     * @throws \moodle_exception When today's quota is used up, or it could not be checked.
     */
    public static function reserve(int $userid, int $courseid): void {
        global $DB;

        $max = self::max_messages();
        $lockname = $userid . '_' . $courseid;
        $lock = null;
        try {
            $factory = \core\lock\lock_config::get_lock_factory(self::LOCK_TYPE);
            $lock = $factory->get_lock($lockname, self::LOCK_TIMEOUT, self::LOCK_MAX_LIFETIME);
            if ($lock === false) {
                throw new \moodle_exception('error_conversation_counter_unavailable', 'local_dttutor');
            }

            $used = self::used_today($userid, $courseid);
            if ($used >= $max) {
                throw new \moodle_exception('error_daily_message_limit', 'local_dttutor', '', $max);
            }
            $conditions = ['userid' => $userid, 'name' => self::preference_name($courseid)];
            $value = self::today() . ':' . ($used + 1);
            $id = $DB->get_field('user_preferences', 'id', $conditions);
            if ($id) {
                $DB->set_field('user_preferences', 'value', $value, ['id' => $id]);
            } else {
                $DB->insert_record('user_preferences', (object)($conditions + ['value' => $value]));
            }
        } catch (\Throwable $e) {
            if ($e instanceof \moodle_exception && in_array($e->errorcode, self::OWN_ERRORS, true)) {
                throw $e;
            }
            debugging('Daily quota unavailable: ' . get_class($e), DEBUG_DEVELOPER);
            throw new \moodle_exception('error_conversation_counter_unavailable', 'local_dttutor');
        } finally {
            if ($lock) {
                $lock->release();
            }
        }
    }

    /**
     * Questions a user has already asked today in a course.
     *
     * @param int $userid
     * @param int $courseid
     * @return int
     */
    public static function used_today(int $userid, int $courseid): int {
        global $DB;
        $value = $DB->get_field('user_preferences', 'value', [
            'userid' => $userid,
            'name' => self::preference_name($courseid),
        ]);
        [$day, $used] = self::parse((string)$value);
        return $day === self::today() ? $used : 0;
    }

    /**
     * Name of the preference holding the counter of a course.
     *
     * @param int $courseid
     * @return string
     */
    public static function preference_name(int $courseid): string {
        return self::PREFERENCE_PREFIX . $courseid;
    }

    /**
     * The stored counters of a user.
     *
     * @param int $userid
     * @return array<int, array{value: string, day: string, used: int}> Keyed by course id.
     */
    public static function counters_of(int $userid): array {
        global $DB;
        [$like, $params] = self::name_like();
        $rows = $DB->get_records_select_menu(
            'user_preferences',
            "userid = :userid AND $like",
            $params + ['userid' => $userid],
            'name',
            'name, value'
        );

        $counters = [];
        foreach ($rows as $name => $value) {
            [$day, $used] = self::parse($value);
            $courseid = (int)substr($name, strlen(self::PREFERENCE_PREFIX));
            $counters[$courseid] = ['value' => $value, 'day' => $day, 'used' => $used];
        }
        return $counters;
    }

    /**
     * Delete the counters of a course, for every user or for one.
     *
     * The counters of a deleted user are removed by core with the rest of their preferences.
     *
     * @param int $courseid
     * @param int|null $userid Null for every user.
     */
    public static function forget(int $courseid, ?int $userid = null): void {
        global $DB;
        $conditions = ['name' => self::preference_name($courseid)];
        if ($userid !== null) {
            $conditions['userid'] = $userid;
        }
        $DB->delete_records('user_preferences', $conditions);
    }

    /**
     * Delete the counters of past days, which no longer limit anything.
     */
    public static function forget_past_days(): void {
        global $DB;
        [$like, $params] = self::name_like();
        $select = $like . ' AND ' . $DB->sql_like('value', ':today', true, true, true);
        $DB->delete_records_select('user_preferences', $select, $params + ['today' => self::today() . ':%']);
    }

    /**
     * SQL condition matching the preference names of the counters.
     *
     * @return array Condition and its parameters.
     */
    private static function name_like(): array {
        global $DB;
        return [
            $DB->sql_like('name', ':name'),
            ['name' => $DB->sql_like_escape(self::PREFERENCE_PREFIX) . '%'],
        ];
    }

    /**
     * Split a stored value.
     *
     * @param string $value "day:used", or empty when there is no counter.
     * @return array{0: string, 1: int} Day and questions used.
     */
    private static function parse(string $value): array {
        [$day, $used] = explode(':', $value, 2) + [1 => '0'];
        return [$day, (int)$used];
    }

    /**
     * The current day of the site, which names the window.
     *
     * @return string Date as Ymd.
     */
    private static function today(): string {
        return \core\di::get(\core\clock::class)->now()
            ->setTimezone(\core_date::get_server_timezone_object())
            ->format('Ymd');
    }
}
