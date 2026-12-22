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
 * Each user and course has one row in config_plugins holding "day:used", read and written directly
 * (never through the cached config API), so it survives a cache purge and is shared by every web
 * server. It does not depend on the stored conversations: deleting one gives no question back.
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

    /** @var string Prefix of the counter rows, followed by "{userid}_{courseid}". */
    private const COUNTER_PREFIX = 'dayquota_';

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
        $name = self::counter_name($userid, $courseid);
        $lock = null;
        try {
            $factory = \core\lock\lock_config::get_lock_factory(self::LOCK_TYPE);
            $lock = $factory->get_lock($name, self::LOCK_TIMEOUT, self::LOCK_MAX_LIFETIME);
            if ($lock === false) {
                throw new \moodle_exception('error_conversation_counter_unavailable', 'local_dttutor');
            }

            $used = self::used_today($userid, $courseid);
            if ($used >= $max) {
                throw new \moodle_exception('error_daily_message_limit', 'local_dttutor', '', $max);
            }
            $conditions = ['plugin' => 'local_dttutor', 'name' => $name];
            $value = self::today() . ':' . ($used + 1);
            $id = $DB->get_field('config_plugins', 'id', $conditions);
            if ($id) {
                $DB->set_field('config_plugins', 'value', $value, ['id' => $id]);
            } else {
                $DB->insert_record('config_plugins', (object)($conditions + ['value' => $value]));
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
        $value = $DB->get_field('config_plugins', 'value', [
            'plugin' => 'local_dttutor',
            'name' => self::counter_name($userid, $courseid),
        ]);
        [$day, $used] = explode(':', $value === false ? ':0' : $value, 2) + [1 => '0'];
        return $day === self::today() ? (int)$used : 0;
    }

    /**
     * Delete the counters of a user, of a course, or of a user in a course.
     *
     * @param int|null $userid Null for every user.
     * @param int|null $courseid Null for every course.
     */
    public static function forget(?int $userid, ?int $courseid): void {
        global $DB;

        if ($userid === null && $courseid === null) {
            return;
        }
        if ($userid !== null && $courseid !== null) {
            $DB->delete_records('config_plugins', [
                'plugin' => 'local_dttutor',
                'name' => self::counter_name($userid, $courseid),
            ]);
            return;
        }

        $pattern = $DB->sql_like_escape(self::COUNTER_PREFIX)
            . ($userid ?? '%') . $DB->sql_like_escape('_') . ($courseid ?? '%');
        $DB->delete_records_select(
            'config_plugins',
            'plugin = :plugin AND ' . $DB->sql_like('name', ':name'),
            ['plugin' => 'local_dttutor', 'name' => $pattern]
        );
    }

    /**
     * Delete the counters of past days, which no longer limit anything.
     */
    public static function forget_past_days(): void {
        global $DB;

        $select = 'plugin = :plugin AND ' . $DB->sql_like('name', ':name')
            . ' AND ' . $DB->sql_like('value', ':today', true, true, true);
        $DB->delete_records_select('config_plugins', $select, [
            'plugin' => 'local_dttutor',
            'name' => $DB->sql_like_escape(self::COUNTER_PREFIX) . '%',
            'today' => self::today() . ':%',
        ]);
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

    /**
     * Name of the counter row of a user in a course.
     *
     * @param int $userid
     * @param int $courseid
     * @return string
     */
    private static function counter_name(int $userid, int $courseid): string {
        return self::COUNTER_PREFIX . $userid . '_' . $courseid;
    }
}
