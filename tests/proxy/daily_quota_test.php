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

use core_privacy\local\request\approved_contextlist;
use core_privacy\local\request\approved_userlist;
use local_dttutor\privacy\provider;
use local_dttutor\session_store;
use local_dttutor\task\purge_old_conversations;

/**
 * Tests for the daily quota of questions per user and course (DTT-SEC-006-R1).
 *
 * @package    local_dttutor
 * @copyright  2026 Datacurso
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \local_dttutor\proxy\daily_quota
 * @covers     \local_dttutor\proxy\conversation_gate
 */
final class daily_quota_test extends \advanced_testcase {
    /**
     * A user and a course with the quota set.
     *
     * @param int $max Questions per day.
     * @return int[] User id and course id.
     */
    private function prepare(int $max): array {
        $this->resetAfterTest();
        set_config(daily_quota::SETTING, (string)$max, 'local_dttutor');
        $user = $this->getDataGenerator()->create_user();
        $course = $this->getDataGenerator()->create_course();
        return [(int)$user->id, (int)$course->id];
    }

    /**
     * Ask one question the way the chat proxy does: the start stores the conversation it returns.
     *
     * @param int $userid
     * @param int $courseid
     * @param int $calls Incremented every time the service would have been contacted.
     * @return array|null The refusal, or null when the question is admitted.
     */
    private function ask(int $userid, int $courseid, int &$calls): ?array {
        $result = conversation_gate::open($userid, $courseid, null, function () use ($userid, $courseid, &$calls) {
            $calls++;
            $sessionid = "conv-$userid-$courseid";
            session_store::upsert($userid, $courseid, null, $sessionid);
            return $sessionid;
        });
        return $result['refusal'];
    }

    /**
     * Nothing configured, or a value that is not a whole number of zero or more: the default applies.
     */
    public function test_default_applies_to_missing_and_invalid_values(): void {
        $this->resetAfterTest();
        unset_config(daily_quota::SETTING, 'local_dttutor');
        $this->assertSame(100, daily_quota::max_messages());

        foreach (['', 'abc', '-4'] as $value) {
            set_config(daily_quota::SETTING, $value, 'local_dttutor');
            $this->assertSame(100, daily_quota::max_messages(), "Value '$value'.");
        }
        set_config(daily_quota::SETTING, '7', 'local_dttutor');
        $this->assertSame(7, daily_quota::max_messages());
    }

    /**
     * Zero is a quota of zero, never an unlimited one.
     */
    public function test_zero_accepts_no_question(): void {
        [$userid, $courseid] = $this->prepare(0);
        $calls = 0;

        $refusal = $this->ask($userid, $courseid, $calls);

        $this->assertSame('daily_message_limit', $refusal['body']['error']);
        $this->assertSame(0, $calls);
    }

    /**
     * The question over the quota is refused with the notice, and the service is not contacted for it.
     */
    public function test_question_over_the_quota_is_refused_before_the_service_is_contacted(): void {
        [$userid, $courseid] = $this->prepare(2);
        $calls = 0;

        $this->assertNull($this->ask($userid, $courseid, $calls));
        $this->assertNull($this->ask($userid, $courseid, $calls));
        $refusal = $this->ask($userid, $courseid, $calls);

        $this->assertSame(429, $refusal['status']);
        $this->assertSame('daily_message_limit', $refusal['body']['error']);
        $this->assertSame(get_string('error_daily_message_limit', 'local_dttutor', 2), $refusal['body']['message']);
        $this->assertSame(2, $calls);
        $this->assertSame(2, daily_quota::used_today($userid, $courseid));
    }

    /**
     * The quota is reserved before the service is contacted, not after its answer.
     */
    public function test_question_is_reserved_before_the_service_is_contacted(): void {
        [$userid, $courseid] = $this->prepare(5);
        $seen = null;

        conversation_gate::open($userid, $courseid, null, function () use ($userid, $courseid, &$seen) {
            $seen = daily_quota::used_today($userid, $courseid);
            return null;
        });

        $this->assertSame(1, $seen);
    }

    /**
     * Another user and another course keep their own quota.
     */
    public function test_another_user_and_another_course_are_not_affected(): void {
        [$userid, $courseid] = $this->prepare(1);
        $other = (int)$this->getDataGenerator()->create_user()->id;
        $othercourse = (int)$this->getDataGenerator()->create_course()->id;
        $calls = 0;

        $this->assertNull($this->ask($userid, $courseid, $calls));
        $this->assertNotNull($this->ask($userid, $courseid, $calls));

        $this->assertNull($this->ask($other, $courseid, $calls));
        $this->assertNull($this->ask($userid, $othercourse, $calls));
    }

    /**
     * The window is the calendar day of the site: it opens again at its midnight, not before.
     */
    public function test_quota_opens_again_on_the_next_day_of_the_site(): void {
        [$userid, $courseid] = $this->prepare(1);
        set_config('timezone', 'America/Bogota');
        $zone = new \DateTimeZone('America/Bogota');
        $clock = $this->mock_clock_with_frozen((new \DateTime('2026-12-21 23:59:00', $zone))->getTimestamp());
        $calls = 0;

        $this->assertNull($this->ask($userid, $courseid, $calls));
        $this->assertNotNull($this->ask($userid, $courseid, $calls));

        $clock->bump(120);

        $this->assertSame(0, daily_quota::used_today($userid, $courseid));
        $this->assertNull($this->ask($userid, $courseid, $calls));
    }

    /**
     * Starting another conversation, or deleting it, does not give the user new questions.
     */
    public function test_deleting_the_conversation_does_not_reset_the_quota(): void {
        [$userid, $courseid] = $this->prepare(1);
        $calls = 0;
        $this->assertNull($this->ask($userid, $courseid, $calls));

        session_store::forget("conv-$userid-$courseid");
        purge_all_caches();

        $this->assertNotNull($this->ask($userid, $courseid, $calls));
    }

    /**
     * A question refused by the daily quota takes no message of its conversation.
     */
    public function test_refused_day_takes_no_message_of_the_conversation(): void {
        [$userid, $courseid] = $this->prepare(1);
        $calls = 0;
        $this->ask($userid, $courseid, $calls);
        $this->ask($userid, $courseid, $calls);

        $this->assertSame(1, conversation_gate::messages_taken("conv-$userid-$courseid"));
    }

    /**
     * Without the lock the question is refused and nothing is asked of the service.
     */
    public function test_question_is_refused_when_the_quota_cannot_be_checked(): void {
        global $CFG;
        [$userid, $courseid] = $this->prepare(5);
        $calls = 0;

        $CFG->lock_factory = '\\core\\lock\\does_not_exist';
        $refusal = $this->ask($userid, $courseid, $calls);
        $this->assertDebuggingCalled();
        unset($CFG->lock_factory);

        $this->assertSame(503, $refusal['status']);
        $this->assertSame(get_string('error_conversation_counter_unavailable', 'local_dttutor'), $refusal['body']['message']);
        $this->assertSame(0, $calls);
        $this->assertSame(0, daily_quota::used_today($userid, $courseid));
    }

    /**
     * Each way of erasing a person or a course removes its counters, and only those.
     */
    public function test_privacy_and_deletions_remove_the_counters(): void {
        [$userid, $courseid] = $this->prepare(5);
        $second = (int)$this->getDataGenerator()->create_user()->id;
        $third = (int)$this->getDataGenerator()->create_user()->id;
        $context = \context_course::instance($courseid);
        foreach ([$userid, $second, $third] as $id) {
            daily_quota::reserve($id, $courseid);
        }

        $user = \core_user::get_user($userid);
        provider::delete_data_for_user(new approved_contextlist($user, 'local_dttutor', [$context->id]));
        $this->assertSame(0, daily_quota::used_today($userid, $courseid));
        $this->assertSame(1, daily_quota::used_today($second, $courseid));

        provider::delete_data_for_users(new approved_userlist($context, 'local_dttutor', [$second]));
        $this->assertSame(0, daily_quota::used_today($second, $courseid));
        $this->assertSame(1, daily_quota::used_today($third, $courseid));

        provider::delete_data_for_all_users_in_context($context);
        $this->assertSame(0, daily_quota::used_today($third, $courseid));

        daily_quota::reserve($third, $courseid);
        delete_user(\core_user::get_user($third));
        $this->assertSame(0, daily_quota::used_today($third, $courseid));

        daily_quota::reserve($userid, $courseid);
        delete_course($courseid, false);
        $this->assertSame(0, daily_quota::used_today($userid, $courseid));
        // No AI service here: the remote purge reports it could not be asked, which is not under test.
        $this->resetDebugging();
    }

    /**
     * The daily task removes the counters of past days and keeps the ones of today.
     */
    public function test_retention_task_removes_counters_of_past_days(): void {
        global $DB;
        [$userid, $courseid] = $this->prepare(5);
        $other = (int)$this->getDataGenerator()->create_user()->id;
        $clock = $this->mock_clock_with_frozen(1800000000);
        daily_quota::reserve($userid, $courseid);
        set_user_preference('local_dttutor_other', 'kept', $userid);
        $clock->bump(2 * DAYSECS);
        daily_quota::reserve($other, $courseid);

        (new purge_old_conversations())->execute();

        $name = 'local_dttutor_dayquota_' . $courseid;
        $this->assertFalse($DB->record_exists('user_preferences', ['userid' => $userid, 'name' => $name]));
        $this->assertTrue($DB->record_exists('user_preferences', ['userid' => $other, 'name' => $name]));
        $this->assertTrue($DB->record_exists('user_preferences', ['userid' => $userid, 'name' => 'local_dttutor_other']));
    }

    /**
     * The counter is a preference of the user, one per course, and stays out of the plugin configuration.
     */
    public function test_counter_is_a_user_preference_and_not_plugin_configuration(): void {
        global $DB;
        [$userid, $courseid] = $this->prepare(5);
        $this->mock_clock_with_frozen(1800000000);
        $config = (array)get_config('local_dttutor');

        daily_quota::reserve($userid, $courseid);
        daily_quota::reserve($userid, $courseid);

        $value = $DB->get_field('user_preferences', 'value', [
            'userid' => $userid,
            'name' => 'local_dttutor_dayquota_' . $courseid,
        ]);
        $this->assertMatchesRegularExpression('/^\d{8}:2$/', (string)$value);
        $this->assertEquals($config, (array)get_config('local_dttutor'));
    }

    /**
     * Two questions that overlap for the last one of the day: the one reserved second is refused.
     */
    public function test_overlapping_questions_cannot_both_take_the_last_one(): void {
        [$userid, $courseid] = $this->prepare(1);
        $second = null;
        $calls = 0;

        $first = conversation_gate::open($userid, $courseid, null, function () use ($userid, $courseid, &$second, &$calls) {
            // The second question arrives while the first one is still talking to the service.
            $second = $this->ask($userid, $courseid, $calls);
            session_store::upsert($userid, $courseid, null, 'first');
            return 'first';
        });

        $this->assertNull($first['refusal']);
        $this->assertSame('daily_message_limit', $second['body']['error']);
        $this->assertSame(0, $calls);
        $this->assertSame(1, daily_quota::used_today($userid, $courseid));
    }

    /**
     * A privacy request finds the course of a counter even with no conversation left, and exports it.
     */
    public function test_privacy_finds_and_exports_the_counter(): void {
        [$userid, $courseid] = $this->prepare(5);
        $this->mock_clock_with_frozen(1800000000);
        $context = \context_course::instance($courseid);
        daily_quota::reserve($userid, $courseid);

        $this->assertContainsEquals($context->id, provider::get_contexts_for_userid($userid)->get_contextids());
        $userlist = new \core_privacy\local\request\userlist($context, 'local_dttutor');
        provider::get_users_in_context($userlist);
        $this->assertContainsEquals($userid, $userlist->get_userids());

        provider::export_user_preferences($userid);
        $exported = (array)\core_privacy\local\request\writer::with_context(\context_system::instance())
            ->get_user_preferences('local_dttutor');
        $name = 'local_dttutor_dayquota_' . $courseid;
        $this->assertArrayHasKey($name, $exported);
        $day = (new \DateTime('@1800000000'))->setTimezone(\core_date::get_server_timezone_object())->format('Ymd');
        $this->assertSame("$day:1", $exported[$name]->value);
        $this->assertSame(
            get_string('privacy:export:dayquota', 'local_dttutor', (object)['courseid' => $courseid, 'day' => $day, 'used' => 1]),
            $exported[$name]->description
        );
    }
}
