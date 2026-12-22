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

namespace local_dttutor;

use local_dttutor\fixtures\fake_ai_client;
use local_dttutor\httpclient\ai_client;

defined('MOODLE_INTERNAL') || die();

require_once(__DIR__ . '/fixtures/fake_ai_client.php');

/**
 * Tests for the course and user deletion observers.
 *
 * @package    local_dttutor
 * @category   test
 * @copyright  2026 Datacurso
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \local_dttutor\observer
 */
final class observer_test extends \advanced_testcase {
    /**
     * Bind a fake AI client in the DI container.
     *
     * @return fake_ai_client
     */
    private function fake_remote_api(): fake_ai_client {
        $fake = new fake_ai_client();
        // Whatever is asked, the service confirms a deletion that removed nothing.
        $fake->defaultresponse = ['deleted' => true, 'deleted_sessions' => 0, 'deleted_messages' => 0];
        \core\di::set(ai_client::class, $fake);
        return $fake;
    }

    /**
     * Insert a stored session row.
     *
     * @param int $userid
     * @param int $courseid
     * @param string $remoteid
     */
    private function add_session(int $userid, int $courseid, string $remoteid): void {
        global $DB;
        $now = time();
        $DB->insert_record('local_dttutor_session', (object)[
            'userid' => $userid,
            'courseid' => $courseid,
            'cmid' => 0,
            'remotesessionid' => $remoteid,
            'timecreated' => $now,
            'timemodified' => $now,
        ]);
    }

    /**
     * MDL-INT-032: deleting data when a course or a user is removed.
     */
    public function test_deleting_a_course_removes_its_config_and_sessions(): void {
        global $DB;
        $this->resetAfterTest();
        $this->setAdminUser();
        $generator = $this->getDataGenerator();
        $course = $generator->create_course();
        $othercourse = $generator->create_course();
        $studenta = $generator->create_and_enrol($course, 'student');
        $studentb = $generator->create_and_enrol($course, 'student');
        course_config::update($course->id, ['indexing_enabled' => 1]);
        course_config::update($othercourse->id, ['indexing_enabled' => 1]);
        $this->add_session((int)$studenta->id, (int)$course->id, 'sess-a');
        $this->add_session((int)$studentb->id, (int)$course->id, 'sess-b');
        $this->add_session((int)$studenta->id, (int)$othercourse->id, 'sess-a-other');
        $fake = $this->fake_remote_api();

        delete_course($course->id, false);

        $this->assertFalse($DB->record_exists('local_dttutor_course_config', ['courseid' => $course->id]));
        $this->assertTrue($DB->record_exists('local_dttutor_course_config', ['courseid' => $othercourse->id]));
        $this->assertSame(0, $DB->count_records('local_dttutor_session', ['courseid' => $course->id]));
        $this->assertSame(1, $DB->count_records('local_dttutor_session', ['courseid' => $othercourse->id]));
        $this->assertSame(['POST /chat/sessions/purge'], $fake->get_call_signatures());
        $this->assertSame(
            ['all_users' => true, 'userid' => '0', 'course_id' => (string)$course->id],
            $fake->calls[0]['body']
        );
    }

    /**
     * MDL-INT-032: deleting data when a course or a user is removed.
     */
    public function test_deleting_a_user_removes_their_sessions(): void {
        global $DB;
        $this->resetAfterTest();
        $this->setAdminUser();
        $generator = $this->getDataGenerator();
        $course = $generator->create_course();
        $othercourse = $generator->create_course();
        $student = $generator->create_and_enrol($course, 'student');
        $other = $generator->create_and_enrol($course, 'student');
        $this->add_session((int)$student->id, (int)$course->id, 'sess-student');
        $this->add_session((int)$student->id, (int)$othercourse->id, 'sess-student-other');
        $this->add_session((int)$other->id, (int)$course->id, 'sess-other');
        $fake = $this->fake_remote_api();

        delete_user($student);

        $this->assertSame(0, $DB->count_records('local_dttutor_session', ['userid' => $student->id]));
        $this->assertSame(1, $DB->count_records('local_dttutor_session', ['userid' => $other->id]));
        // One request for the person, so their conversations in every course go at once.
        $this->assertSame(['POST /chat/sessions/purge'], $fake->get_call_signatures());
        $this->assertSame(['all_users' => false, 'userid' => (string)$student->id], $fake->calls[0]['body']);
    }

    /**
     * MDL-INT-032: deleting data when a course or a user is removed.
     */
    public function test_remote_failure_does_not_block_course_deletion(): void {
        global $DB;
        $this->resetAfterTest();
        $this->setAdminUser();
        $generator = $this->getDataGenerator();
        $course = $generator->create_course();
        $student = $generator->create_and_enrol($course, 'student');
        $this->add_session((int)$student->id, (int)$course->id, 'sess-a');
        $fake = $this->fake_remote_api();
        $fake->enqueue(new \moodle_exception('error_unexpected', 'local_dttutor'));

        delete_course($course->id, false);

        $this->assertDebuggingCalled();
        $this->assertSame(0, $DB->count_records('local_dttutor_session'));
        $this->assertFalse($DB->record_exists('course', ['id' => $course->id]));
    }

    /**
     * MDL-INT-032: deleting data when a course or a user is removed.
     */
    public function test_course_deletion_completes_when_the_remote_client_cannot_be_built(): void {
        global $DB;
        $this->resetAfterTest();
        $this->setAdminUser();
        $course = $this->getDataGenerator()->create_course();
        $student = $this->getDataGenerator()->create_and_enrol($course, 'student');
        $this->add_session((int)$student->id, (int)$course->id, 'sess-a');
        // Resolving the AI client throws, as when the provider is unconfigured or not installed.
        fake_ai_client::bind_unavailable();

        delete_course($course->id, false);

        // Once for the deletion by course, once for the fallback that deletes the known sessions.
        $this->assertDebuggingCalledCount(2);
        $this->assertSame(0, $DB->count_records('local_dttutor_session'));
        $this->assertFalse($DB->record_exists('course', ['id' => $course->id]));
    }

    /**
     * Deleting a user this plugin never stored a conversation for asks the service nothing.
     *
     * Every user deletion on the site fires this observer, so an unconfigured or disabled provider
     * must not turn into a logged failure (and a queued purge) for people the tutor never met.
     */
    public function test_deleting_a_user_without_sessions_asks_nothing(): void {
        $this->resetAfterTest();
        $this->setAdminUser();
        $course = $this->getDataGenerator()->create_course();
        $student = $this->getDataGenerator()->create_and_enrol($course, 'student');
        fake_ai_client::bind_unavailable();

        delete_user($student);

        $this->assertDebuggingNotCalled();
        $this->assertSame([], local\pending_deletion::pending());
    }

    /**
     * Deleting a course this plugin never stored a conversation for asks the service nothing.
     */
    public function test_deleting_a_course_without_sessions_asks_nothing(): void {
        global $DB;
        $this->resetAfterTest();
        $this->setAdminUser();
        $course = $this->getDataGenerator()->create_course();
        course_config::update($course->id, ['indexing_enabled' => 1]);
        fake_ai_client::bind_unavailable();

        delete_course($course->id, false);

        $this->assertDebuggingNotCalled();
        $this->assertSame([], local\pending_deletion::pending());
        $this->assertFalse($DB->record_exists('local_dttutor_course_config', ['courseid' => $course->id]));
    }
}
