<?php
// This file is part of Moodle - https://moodle.org/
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
// along with Moodle.  If not, see <https://www.gnu.org/licenses/>.

namespace local_dttutor\check;

use core\check\result;
use local_dttutor\fixtures\fake_limit_settings;
use local_dttutor\fixtures\fake_plugin_settings;
use local_dttutor\local\usage_limit_status;

defined('MOODLE_INTERNAL') || die();

require_once(__DIR__ . '/../fixtures/fake_limit_settings.php');
require_once(__DIR__ . '/../fixtures/fake_plugin_settings.php');

/**
 * Tests for the security check of the usage limit of the tutor (DTT-SEC-006-R1).
 *
 * @package    local_dttutor
 * @category   test
 * @copyright  2026 Datacurso
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \local_dttutor\check\usage_limit
 */
final class usage_limit_test extends \advanced_testcase {
    /**
     * The tutor enabled and every counter on, as the provider leaves them by default.
     *
     * @return void
     */
    protected function setUp(): void {
        parent::setUp();
        fake_limit_settings::reset();
        fake_plugin_settings::reset();
    }

    /**
     * Forget what a test changed in the fakes.
     *
     * @return void
     */
    protected function tearDown(): void {
        fake_limit_settings::reset();
        fake_plugin_settings::reset();
        parent::tearDown();
    }

    /**
     * The check with the fakes of the provider.
     *
     * @return usage_limit
     */
    private function check(): usage_limit {
        return new usage_limit(fake_limit_settings::class, fake_plugin_settings::class);
    }

    /**
     * A disabled tutor answers nothing, so the check does not apply.
     *
     * @return void
     */
    public function test_disabled_tutor_is_not_applicable(): void {
        fake_plugin_settings::set_enabled(false);
        fake_limit_settings::set_enabled(usage_limit_status::MESSAGE_COUNTER, false);
        fake_limit_settings::set_enabled(usage_limit_status::START_COUNTER, false);

        $result = $this->check()->get_result();

        $this->assertSame(result::NA, $result->get_status());
        $this->assertSame(get_string('check_usage_limit_disabled', 'local_dttutor'), $result->get_summary());
    }

    /**
     * Limits on: the check passes.
     *
     * @return void
     */
    public function test_bounded_questions_pass(): void {
        $this->resetAfterTest();

        $result = $this->check()->get_result();

        $this->assertSame(result::OK, $result->get_status());
        $this->assertSame(get_string('check_usage_limit_ok', 'local_dttutor'), $result->get_summary());
        $this->assertSame('', $result->get_details());
    }

    /**
     * Both limits off: the check warns, with the reason and the link in the details.
     *
     * @return void
     */
    public function test_unbounded_questions_warn(): void {
        $this->resetAfterTest();
        fake_limit_settings::set_enabled(usage_limit_status::MESSAGE_COUNTER, false);
        fake_limit_settings::set_enabled(usage_limit_status::START_COUNTER, false);

        $result = $this->check()->get_result();

        $this->assertSame(result::WARNING, $result->get_status());
        $this->assertSame(get_string('check_usage_limit_unbounded', 'local_dttutor'), $result->get_summary());
        $this->assertStringContainsString('component=local_dttutor', $result->get_details());
    }

    /**
     * Message limit off and no cap per conversation: the check warns too.
     *
     * @return void
     */
    public function test_no_cap_warns(): void {
        $this->resetAfterTest();
        fake_limit_settings::set_enabled(usage_limit_status::MESSAGE_COUNTER, false);
        set_config('maxconversationmessages', '0', 'local_dttutor');

        $result = $this->check()->get_result();

        $this->assertSame(result::WARNING, $result->get_status());
        $this->assertStringContainsString('Messages per conversation', $result->get_details());
    }

    /**
     * A provider without the request limits: the check cannot tell and says so.
     *
     * @return void
     */
    public function test_missing_provider_limits_are_unknown(): void {
        $check = new usage_limit('\\aiprovider_datacurso\\local\\missing_limit_settings', fake_plugin_settings::class);

        $result = $check->get_result();

        $this->assertSame(result::UNKNOWN, $result->get_status());
        $this->assertSame(get_string('check_usage_limit_unknown', 'local_dttutor'), $result->get_summary());
        $this->assertSame(get_string('usage_limit_unknown', 'local_dttutor'), $result->get_details());
    }

    /**
     * A provider without the plugin state reports the tutor disabled, so the check does not apply.
     *
     * @return void
     */
    public function test_missing_provider_state_is_not_applicable(): void {
        $check = new usage_limit(fake_limit_settings::class, '\\aiprovider_datacurso\\local\\missing_plugin_settings');

        $this->assertSame(result::NA, $check->get_result()->get_status());
    }

    /**
     * The check has a name and links to the settings of the tutor.
     *
     * @return void
     */
    public function test_name_and_action_link(): void {
        $check = $this->check();

        $this->assertSame(get_string('check_usage_limit', 'local_dttutor'), $check->get_name());
        $link = $check->get_action_link();
        $this->assertInstanceOf(\action_link::class, $link);
        $this->assertStringContainsString('section=local_dttutor', $link->url->out(false));
    }

    /**
     * The check is listed in the security report of the site.
     *
     * @return void
     */
    public function test_check_is_listed_in_the_security_report(): void {
        $checks = \core\check\manager::get_security_checks();
        $found = [];
        foreach ($checks as $check) {
            if ($check instanceof usage_limit) {
                $found[] = $check;
            }
        }

        $this->assertCount(1, $found);
        $this->assertSame('local_dttutor', $found[0]->get_component());
    }
}
