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

defined('MOODLE_INTERNAL') || die();

require_once(__DIR__ . '/../fixtures/provider_dependency_trait.php');

use local_dttutor\session_store;

/**
 * Tests for the gate between the start of a conversation and its answers (DTT-SEC-006-R1).
 *
 * @package    local_dttutor
 * @copyright  2026 Datacurso
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \local_dttutor\proxy\conversation_gate
 */
final class conversation_gate_test extends \advanced_testcase {
    use \local_dttutor\fixtures\provider_dependency_trait;

    /**
     * Store a conversation as the counted start leaves it.
     *
     * @param int $userid
     * @param int $courseid
     * @param int|null $cmid
     * @param string $sessionid
     */
    private function start(int $userid, int $courseid, ?int $cmid, string $sessionid): void {
        session_store::upsert($userid, $courseid, $cmid, $sessionid);
    }

    /**
     * A refusal of the provider as it is thrown, with the moment to try again.
     *
     * @param int $resetat
     * @return \moodle_exception
     */
    private function limit_refusal(int $resetat): \moodle_exception {
        return new class ($resetat) extends \moodle_exception {
            /** @var int Moment the user may try again. */
            public int $resetat;

            /**
             * Constructor.
             *
             * @param int $resetat
             */
            public function __construct(int $resetat) {
                $this->resetat = $resetat;
                parent::__construct('error_ratelimit_exceeded', 'aiprovider_datacurso');
            }
        };
    }

    /**
     * Nothing configured: the documented default applies and nothing errors.
     */
    public function test_default_cap_applies_when_nothing_is_configured(): void {
        $this->resetAfterTest();
        unset_config(conversation_gate::SETTING, 'local_dttutor');

        $this->assertSame(30, conversation_gate::DEFAULT_MAX_MESSAGES);
        $this->assertSame(30, conversation_gate::max_messages());
    }

    /**
     * The administrator may change the cap, turn it off with 0, and a junk value falls back to the default.
     */
    public function test_cap_follows_the_setting(): void {
        $this->resetAfterTest();

        set_config(conversation_gate::SETTING, '5', 'local_dttutor');
        $this->assertSame(5, conversation_gate::max_messages());

        set_config(conversation_gate::SETTING, '0', 'local_dttutor');
        $this->assertSame(0, conversation_gate::max_messages());

        set_config(conversation_gate::SETTING, '', 'local_dttutor');
        $this->assertSame(30, conversation_gate::max_messages());

        set_config(conversation_gate::SETTING, 'abc', 'local_dttutor');
        $this->assertSame(30, conversation_gate::max_messages());

        set_config(conversation_gate::SETTING, '-4', 'local_dttutor');
        $this->assertSame(0, conversation_gate::max_messages());
    }

    /**
     * Only the limit refusal of the provider is recognised as such.
     */
    public function test_limit_refusal_is_recognised(): void {
        $this->assertTrue(conversation_gate::is_limit_refusal($this->limit_refusal(time() + 60)));
        $plain = new \moodle_exception('error_ratelimit_exceeded', 'aiprovider_datacurso');
        $this->assertTrue(conversation_gate::is_limit_refusal($plain));
        $this->assertFalse(conversation_gate::is_limit_refusal(new \moodle_exception('invalidcourseid')));
        $this->assertFalse(conversation_gate::is_limit_refusal(new \RuntimeException('boom')));
    }

    /**
     * A refusal because a request is already running is a limit refusal too, and says to wait for the answer.
     */
    public function test_request_in_progress_is_recognised_and_told_apart(): void {
        $inprogress = new \moodle_exception('error_request_in_progress', 'aiprovider_datacurso');

        $this->assertTrue(conversation_gate::is_limit_refusal($inprogress));
        $this->assertSame(
            get_string('error_request_in_progress', 'local_dttutor'),
            conversation_gate::limit_message($inprogress)
        );
        $refusal = conversation_gate::admit(1, 1, null, null, $inprogress);
        $this->resetDebugging();
        $this->assertSame(429, $refusal['status']);
        $this->assertSame('conversation_limit_exceeded', $refusal['body']['error']);
        $this->assertSame(get_string('error_request_in_progress', 'local_dttutor'), $refusal['body']['message']);
    }

    /**
     * Refusals of the provider whose message is written for the user: the license over its site limit, the request
     * counter that could not decide and the signature that was not accepted.
     *
     * @return array<string, array{0: string}>
     */
    public static function provider_message_refusals(): array {
        return [
            'license over its site limit' => ['request_site_limit_reached'],
            'request counter unavailable' => ['request_limit_unavailable'],
            'signature not accepted' => ['request_signature_invalid'],
        ];
    }

    /**
     * These refusals are limit refusals too, and the conversation is refused with the message of the provider.
     *
     * @dataProvider provider_message_refusals
     * @param string $errorcode Error code the provider raises.
     */
    public function test_provider_message_refusals_are_recognised_and_show_the_provider_message(string $errorcode): void {
        $refusal = new \moodle_exception($errorcode, 'aiprovider_datacurso');

        $this->assertTrue(conversation_gate::is_limit_refusal($refusal));
        $this->assertSame($refusal->getMessage(), conversation_gate::limit_message($refusal));
        $admitted = conversation_gate::admit(1, 1, null, null, $refusal);
        $this->resetDebugging();
        $this->assertSame(429, $admitted['status']);
        $this->assertSame('conversation_limit_exceeded', $admitted['body']['error']);
        $this->assertSame($refusal->getMessage(), $admitted['body']['message']);
    }

    /**
     * The provider raises the refusal of an unavailable counter under the code of its generic HTTP error.
     */
    public function test_counter_unavailable_is_recognised_by_its_class(): void {
        if (!class_exists(\aiprovider_datacurso\local\request_limit_unavailable::class)) {
            $this->markTestSkipped('aiprovider_datacurso is not installed.');
        }
        $refusal = new \aiprovider_datacurso\local\request_limit_unavailable('Counter is down');

        $this->assertTrue(conversation_gate::is_limit_refusal($refusal));
        $this->assertSame('Counter is down', conversation_gate::limit_message($refusal));
        $generic = new \moodle_exception('httperror', 'aiprovider_datacurso', '', 503);
        $this->assertFalse(conversation_gate::is_limit_refusal($generic));
    }

    /**
     * The message carries the moment to try again, or says "later" when the refusal does not carry it.
     */
    public function test_limit_message_carries_the_retry_time(): void {
        $this->resetAfterTest();
        $resetat = time() + 3600;

        $message = conversation_gate::limit_message($this->limit_refusal($resetat));
        $this->assertStringContainsString(\local_dttutor\local\provider_support::format_reset_time($resetat), $message);

        $later = conversation_gate::limit_message(new \moodle_exception('error_ratelimit_exceeded', 'aiprovider_datacurso'));
        $this->assertSame(get_string('error_ratelimit_exceeded_later', 'local_dttutor'), $later);
    }

    /**
     * The limit messages read as approved, in English and in Spanish with "usted", and take a relative moment.
     */
    public function test_limit_messages_read_as_approved(): void {
        global $CFG;
        $this->resetAfterTest();
        // The test site has English only; the plugin ships its Spanish strings, so the language only has to exist.
        $langdir = $CFG->dataroot . '/lang/es';
        if (!is_dir($langdir)) {
            mkdir($langdir, $CFG->directorypermissions, true);
        }
        file_put_contents(
            $langdir . '/langconfig.php',
            "<?php\n\$string['thislanguage'] = 'Espanol';\n\$string['thislanguageint'] = 'Spanish';\n"
        );
        $sm = get_string_manager();
        $sm->reset_caches();

        $this->assertSame(
            'You have reached the AI usage limit. You can use it again tomorrow at 8:00 AM.',
            $sm->get_string('error_ratelimit_exceeded', 'local_dttutor', 'tomorrow at 8:00 AM', 'en')
        );
        $this->assertSame(
            'You have reached the AI usage limit. Please try again later.',
            $sm->get_string('error_ratelimit_exceeded_later', 'local_dttutor', null, 'en')
        );
        $this->assertSame(
            'Your AI usage limit could not be checked right now, so the request was not sent. '
                . 'Please try again in a few minutes.',
            $sm->get_string('error_conversation_counter_unavailable', 'local_dttutor', null, 'en')
        );
        $this->assertSame(
            'No se pudo comprobar su límite de uso de IA en este momento, así que la solicitud no se envió. '
                . 'Inténtelo de nuevo en unos minutos.',
            $sm->get_string('error_conversation_counter_unavailable', 'local_dttutor', null, 'es')
        );
        $this->assertSame(
            'Alcanzó el límite de uso de IA. Podrá volver a usarla mañana a las 8:00 a. m.',
            $sm->get_string('error_ratelimit_exceeded', 'local_dttutor', 'mañana a las 8:00 a. m.', 'es')
        );
        $this->assertSame(
            'Alcanzó el límite de uso de IA. Inténtelo de nuevo más tarde.',
            $sm->get_string('error_ratelimit_exceeded_later', 'local_dttutor', null, 'es')
        );
    }

    /**
     * A start refused by the limit is refused to the user with the message, and nothing else goes on.
     */
    public function test_start_refused_by_the_limit_is_shown_with_the_retry_time(): void {
        $this->resetAfterTest();
        $user = $this->getDataGenerator()->create_user();
        $course = $this->getDataGenerator()->create_course();
        $resetat = time() + 600;

        $refusal = conversation_gate::admit((int)$user->id, (int)$course->id, null, null, $this->limit_refusal($resetat));
        $this->assertDebuggingCalled();

        $this->assertSame(429, $refusal['status']);
        $this->assertSame('conversation_limit_exceeded', $refusal['body']['error']);
        $this->assertStringContainsString(
            \local_dttutor\local\provider_support::format_reset_time($resetat),
            $refusal['body']['message']
        );
    }

    /**
     * A refused start cannot be bypassed even when an older conversation handle is stored for the user.
     */
    public function test_refused_start_is_refused_even_with_a_stored_conversation(): void {
        $this->resetAfterTest();
        $user = $this->getDataGenerator()->create_user();
        $course = $this->getDataGenerator()->create_course();
        $this->start((int)$user->id, (int)$course->id, null, 'old-session');

        $refusal = conversation_gate::admit(
            (int)$user->id,
            (int)$course->id,
            null,
            'old-session',
            $this->limit_refusal(time() + 600)
        );
        $this->assertDebuggingCalled();

        $this->assertSame(429, $refusal['status']);
        $this->assertSame(0, conversation_gate::messages_taken('old-session'));
    }

    /**
     * Any other failure of the start refuses the answer too: the answer path cannot replace the start.
     */
    public function test_other_start_failure_refuses_the_answer(): void {
        $this->resetAfterTest();
        $user = $this->getDataGenerator()->create_user();
        $course = $this->getDataGenerator()->create_course();

        $refusal = conversation_gate::admit((int)$user->id, (int)$course->id, null, null, new \RuntimeException('down'));
        $this->assertDebuggingCalled();

        $this->assertSame(503, $refusal['status']);
        $this->assertSame('conversation_not_started', $refusal['body']['error']);
        $this->assertSame(get_string('error_unexpected', 'local_dttutor'), $refusal['body']['message']);
    }

    /**
     * Without a conversation handle nothing is answered.
     */
    public function test_no_conversation_handle_refuses_the_answer(): void {
        $this->resetAfterTest();
        $user = $this->getDataGenerator()->create_user();
        $course = $this->getDataGenerator()->create_course();

        foreach ([null, ''] as $handle) {
            $refusal = conversation_gate::admit((int)$user->id, (int)$course->id, null, $handle, null);
            $this->assertSame(503, $refusal['status']);
            $this->assertSame('conversation_not_started', $refusal['body']['error']);
        }
    }

    /**
     * A handle that Moodle never stored for this user, course and module is refused.
     */
    public function test_conversation_of_another_user_course_or_module_is_refused(): void {
        $this->resetAfterTest();
        $owner = $this->getDataGenerator()->create_user();
        $other = $this->getDataGenerator()->create_user();
        $course = $this->getDataGenerator()->create_course();
        $othercourse = $this->getDataGenerator()->create_course();
        $this->start((int)$owner->id, (int)$course->id, null, 'owned');

        // Another user presenting the handle of the owner.
        $refusal = conversation_gate::admit((int)$other->id, (int)$course->id, null, 'owned', null);
        $this->assertSame('conversation_not_started', $refusal['body']['error']);

        // Another course, and another module of the same course.
        $refusal = conversation_gate::admit((int)$owner->id, (int)$othercourse->id, null, 'owned', null);
        $this->assertSame('conversation_not_started', $refusal['body']['error']);
        $refusal = conversation_gate::admit((int)$owner->id, (int)$course->id, 99, 'owned', null);
        $this->assertSame('conversation_not_started', $refusal['body']['error']);

        // A handle the browser made up.
        $refusal = conversation_gate::admit((int)$owner->id, (int)$course->id, null, 'invented', null);
        $this->assertSame('conversation_not_started', $refusal['body']['error']);
        $this->assertSame(0, conversation_gate::messages_taken('owned'));
    }

    /**
     * Messages are admitted up to the cap and the next one is refused before anything is requested.
     */
    public function test_message_over_the_cap_is_refused(): void {
        $this->resetAfterTest();
        set_config(conversation_gate::SETTING, '3', 'local_dttutor');
        $user = $this->getDataGenerator()->create_user();
        $course = $this->getDataGenerator()->create_course();
        $this->start((int)$user->id, (int)$course->id, null, 'conv-a');

        for ($i = 1; $i <= 3; $i++) {
            $this->assertNull(
                conversation_gate::admit((int)$user->id, (int)$course->id, null, 'conv-a', null),
                "Message $i is inside the cap."
            );
        }

        $refusal = conversation_gate::admit((int)$user->id, (int)$course->id, null, 'conv-a', null);
        $this->assertSame(429, $refusal['status']);
        $this->assertSame('conversation_message_limit', $refusal['body']['error']);
        $this->assertSame(get_string('error_conversation_message_limit', 'local_dttutor', 3), $refusal['body']['message']);
        $this->assertSame(3, conversation_gate::messages_taken('conv-a'), 'A refused message is not counted.');
    }

    /**
     * With the documented default, the 31st message of a conversation is the first one refused.
     */
    public function test_default_cap_refuses_the_thirty_first_message(): void {
        $this->resetAfterTest();
        unset_config(conversation_gate::SETTING, 'local_dttutor');
        $user = $this->getDataGenerator()->create_user();
        $course = $this->getDataGenerator()->create_course();
        $this->start((int)$user->id, (int)$course->id, null, 'conv-default');

        for ($i = 1; $i <= 30; $i++) {
            $this->assertNull(conversation_gate::admit((int)$user->id, (int)$course->id, null, 'conv-default', null));
        }
        $refusal = conversation_gate::admit((int)$user->id, (int)$course->id, null, 'conv-default', null);
        $this->assertSame('conversation_message_limit', $refusal['body']['error']);
    }

    /**
     * Each conversation has its own messages: a new one starts from zero.
     */
    public function test_a_new_conversation_has_its_own_messages(): void {
        $this->resetAfterTest();
        set_config(conversation_gate::SETTING, '1', 'local_dttutor');
        $user = $this->getDataGenerator()->create_user();
        $course = $this->getDataGenerator()->create_course();

        $this->start((int)$user->id, (int)$course->id, null, 'first');
        $this->assertNull(conversation_gate::admit((int)$user->id, (int)$course->id, null, 'first', null));
        $this->assertNotNull(conversation_gate::admit((int)$user->id, (int)$course->id, null, 'first', null));

        // Starting again replaces the handle: the new conversation is a new, counted start.
        $this->start((int)$user->id, (int)$course->id, null, 'second');
        $this->assertNull(conversation_gate::admit((int)$user->id, (int)$course->id, null, 'second', null));
        $this->assertNotNull(conversation_gate::admit((int)$user->id, (int)$course->id, null, 'second', null));
    }

    /**
     * The administrator turned the cap off: nothing is refused for it, and nothing is counted.
     */
    public function test_cap_off_never_refuses(): void {
        $this->resetAfterTest();
        set_config(conversation_gate::SETTING, '0', 'local_dttutor');
        $user = $this->getDataGenerator()->create_user();
        $course = $this->getDataGenerator()->create_course();
        $this->start((int)$user->id, (int)$course->id, null, 'free');

        for ($i = 0; $i < 60; $i++) {
            $this->assertNull(conversation_gate::admit((int)$user->id, (int)$course->id, null, 'free', null));
        }
        $this->assertSame(0, conversation_gate::messages_taken('free'));
    }

    /**
     * Deleting a conversation forgets what it had taken.
     */
    public function test_deleting_the_conversation_forgets_its_messages(): void {
        $this->resetAfterTest();
        $user = $this->getDataGenerator()->create_user();
        $course = $this->getDataGenerator()->create_course();
        $this->start((int)$user->id, (int)$course->id, null, 'gone');
        conversation_gate::admit((int)$user->id, (int)$course->id, null, 'gone', null);
        $this->assertSame(1, conversation_gate::messages_taken('gone'));

        session_store::forget('gone');

        $this->assertSame(0, conversation_gate::messages_taken('gone'));
    }

    /**
     * Purging the stored sessions, as a privacy request or the retention task does, forgets their counters.
     */
    public function test_purging_sessions_forgets_their_messages(): void {
        $this->resetAfterTest();
        $user = $this->getDataGenerator()->create_user();
        $course = $this->getDataGenerator()->create_course();
        $this->start((int)$user->id, (int)$course->id, null, 'purged');
        $this->start((int)$user->id + 1, (int)$course->id, null, 'kept');
        conversation_gate::admit((int)$user->id, (int)$course->id, null, 'purged', null);
        conversation_gate::admit((int)$user->id + 1, (int)$course->id, null, 'kept', null);

        session_store::purge('userid = :userid', ['userid' => (int)$user->id], false);

        $this->assertSame(0, conversation_gate::messages_taken('purged'));
        $this->assertSame(1, conversation_gate::messages_taken('kept'));
    }

    /**
     * Replacing the handle of a conversation forgets the counter of the one it replaced.
     */
    public function test_replacing_the_session_forgets_the_old_messages(): void {
        $this->resetAfterTest();
        $user = $this->getDataGenerator()->create_user();
        $course = $this->getDataGenerator()->create_course();
        $this->start((int)$user->id, (int)$course->id, null, 'old');
        conversation_gate::admit((int)$user->id, (int)$course->id, null, 'old', null);
        $this->assertSame(1, conversation_gate::messages_taken('old'));

        session_store::upsert((int)$user->id, (int)$course->id, null, 'new');
        $this->assertSame(0, conversation_gate::messages_taken('old'));

        session_store::upsert((int)$user->id, (int)$course->id, null, 'new');
        $this->assertSame('new', session_store::get_remote_session_id((int)$user->id, (int)$course->id, null));
    }

    /**
     * The counter lives in the database: purging every cache does not give the conversation new messages.
     */
    public function test_cap_survives_a_cache_purge(): void {
        $this->resetAfterTest();
        set_config(conversation_gate::SETTING, '2', 'local_dttutor');
        $user = $this->getDataGenerator()->create_user();
        $course = $this->getDataGenerator()->create_course();
        $this->start((int)$user->id, (int)$course->id, null, 'purged');
        conversation_gate::admit((int)$user->id, (int)$course->id, null, 'purged', null);
        conversation_gate::admit((int)$user->id, (int)$course->id, null, 'purged', null);

        purge_all_caches();

        $refusal = conversation_gate::admit((int)$user->id, (int)$course->id, null, 'purged', null);
        $this->assertSame(429, $refusal['status']);
        $this->assertSame('conversation_message_limit', $refusal['body']['error']);
        $this->assertSame(2, conversation_gate::messages_taken('purged'));
    }

    /**
     * When the counter cannot be used (no lock can be obtained) the message is refused, never admitted.
     */
    public function test_message_is_refused_when_the_counter_is_unavailable(): void {
        global $CFG;
        $this->resetAfterTest();
        $user = $this->getDataGenerator()->create_user();
        $course = $this->getDataGenerator()->create_course();
        $this->start((int)$user->id, (int)$course->id, null, 'locked');

        $CFG->lock_factory = '\\core\\lock\\does_not_exist';
        $refusal = conversation_gate::admit((int)$user->id, (int)$course->id, null, 'locked', null);
        $this->assertDebuggingCalled();
        $this->assertSame(503, $refusal['status']);
        $this->assertSame(get_string('error_conversation_counter_unavailable', 'local_dttutor'), $refusal['body']['message']);

        unset($CFG->lock_factory);
        $this->assertSame(0, conversation_gate::messages_taken('locked'));
        $this->assertNull(conversation_gate::admit((int)$user->id, (int)$course->id, null, 'locked', null));
    }

    /**
     * A start refused with a 429 that the provider raises as a plain HTTP error is told as the limit, without a time.
     */
    public function test_plain_429_is_a_limit_refusal(): void {
        $refusal = new \moodle_exception('httperror', 'aiprovider_datacurso', '', 429);
        $this->assertTrue(conversation_gate::is_limit_refusal($refusal));
        $this->assertSame(
            get_string('error_ratelimit_exceeded_later', 'local_dttutor'),
            conversation_gate::limit_message($refusal)
        );

        $this->assertFalse(conversation_gate::is_limit_refusal(
            new \moodle_exception('httperror', 'aiprovider_datacurso', '', 500)
        ));
    }
}
