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

namespace local_dttutor\local;

use local_dttutor\fixtures\fake_limit_settings;
use local_dttutor\fixtures\provider_dependency_trait;
use local_dttutor\proxy\conversation_gate;

defined('MOODLE_INTERNAL') || die();

require_once(__DIR__ . '/../fixtures/provider_dependency_trait.php');
require_once(__DIR__ . '/../fixtures/fake_limit_settings.php');

/**
 * Tests for the status of the usage limit of the tutor (DTT-SEC-006-R1).
 *
 * @package    local_dttutor
 * @category   test
 * @copyright  2026 Datacurso
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \local_dttutor\local\usage_limit_status
 */
final class usage_limit_status_test extends \advanced_testcase {
    use provider_dependency_trait;

    /** @var string Fake request limit settings of the provider. */
    private const FAKE = fake_limit_settings::class;

    /**
     * Every counter starts on, as the provider leaves them by default.
     *
     * @return void
     */
    protected function setUp(): void {
        parent::setUp();
        fake_limit_settings::reset();
    }

    /**
     * Forget the counters a test turned off.
     *
     * @return void
     */
    protected function tearDown(): void {
        fake_limit_settings::reset();
        parent::tearDown();
    }

    /**
     * Every combination of the two counters of the provider and the cap per conversation.
     *
     * @return array<string, array{bool, bool, string, string}>
     */
    public static function combinations_provider(): array {
        return [
            'both limits on' => [true, true, '30', usage_limit_status::BOUNDED],
            'message limit on, conversation limit off, no cap' => [true, false, '0', usage_limit_status::BOUNDED],
            'message limit off, conversation limit on, default cap' => [false, true, '30', usage_limit_status::BOUNDED],
            'message limit off, conversation limit on, cap of one' => [false, true, '1', usage_limit_status::BOUNDED],
            'message limit off, conversation limit on, no cap' => [false, true, '0', usage_limit_status::UNBOUNDED_CAP_OFF],
            'both limits off, with a cap' => [false, false, '30', usage_limit_status::UNBOUNDED_STARTS_OFF],
            'both limits off, no cap' => [false, false, '0', usage_limit_status::UNBOUNDED_STARTS_OFF],
        ];
    }

    /**
     * The questions are bounded by the message limit, or by the conversation limit with a cap per conversation.
     *
     * @dataProvider combinations_provider
     * @param bool $messages Whether the message limit of the provider is on.
     * @param bool $starts Whether the conversation limit of the provider is on.
     * @param string $cap Messages per conversation.
     * @param string $expected Expected state.
     * @return void
     */
    public function test_state_follows_the_limits_and_the_cap(bool $messages, bool $starts, string $cap, string $expected): void {
        $this->resetAfterTest();
        fake_limit_settings::set_enabled(usage_limit_status::MESSAGE_COUNTER, $messages);
        fake_limit_settings::set_enabled(usage_limit_status::START_COUNTER, $starts);
        set_config(conversation_gate::SETTING, $cap, 'local_dttutor');

        $this->assertSame($expected, usage_limit_status::state(self::FAKE));
        $this->assertSame($expected === usage_limit_status::BOUNDED, usage_limit_status::is_bounded(self::FAKE));
    }

    /**
     * Nothing configured in the tutor: the default cap applies and the questions are bounded.
     *
     * @return void
     */
    public function test_nothing_configured_is_bounded_and_has_no_warning(): void {
        $this->resetAfterTest();
        unset_config(conversation_gate::SETTING, 'local_dttutor');

        $this->assertSame(usage_limit_status::BOUNDED, usage_limit_status::state(self::FAKE));
        $this->assertNull(usage_limit_status::warning(self::FAKE));
    }

    /**
     * A provider without the request limits cannot tell, and that is not taken as bounded.
     *
     * @return void
     */
    public function test_missing_provider_is_unknown_and_warned(): void {
        $missing = '\\aiprovider_datacurso\\local\\missing_limit_settings';

        $this->assertSame(usage_limit_status::UNKNOWN, usage_limit_status::state($missing));
        $this->assertFalse(usage_limit_status::is_bounded($missing));
        $this->assertSame(get_string('usage_limit_unknown', 'local_dttutor'), usage_limit_status::warning($missing));
    }

    /**
     * Both limits off: the warning says so and links to the settings of the tutor in the provider.
     *
     * @return void
     */
    public function test_warning_with_both_limits_off_links_to_the_provider(): void {
        $this->resetAfterTest();
        fake_limit_settings::set_enabled(usage_limit_status::MESSAGE_COUNTER, false);
        fake_limit_settings::set_enabled(usage_limit_status::START_COUNTER, false);
        $url = new \moodle_url('/ai/provider/datacurso/admin/plugin_settings.php', ['component' => 'local_dttutor']);

        $warning = usage_limit_status::warning(self::FAKE);

        $this->assertSame(get_string('usage_limit_unbounded_starts_off', 'local_dttutor', $url->out(false)), $warning);
        $this->assertStringContainsString('component=local_dttutor', $warning);
    }

    /**
     * Message limit off and no cap: the warning names the setting of the tutor too.
     *
     * @return void
     */
    public function test_warning_with_no_cap_names_the_setting(): void {
        $this->resetAfterTest();
        fake_limit_settings::set_enabled(usage_limit_status::MESSAGE_COUNTER, false);
        set_config(conversation_gate::SETTING, '0', 'local_dttutor');
        $url = new \moodle_url('/ai/provider/datacurso/admin/plugin_settings.php', ['component' => 'local_dttutor']);

        $warning = usage_limit_status::warning(self::FAKE);

        $this->assertSame(get_string('usage_limit_unbounded_cap_off', 'local_dttutor', $url->out(false)), $warning);
        $this->assertStringContainsString('Messages per conversation', $warning);
    }

    /**
     * With the real provider, its defaults bound the questions.
     *
     * @return void
     */
    public function test_provider_defaults_are_bounded(): void {
        $this->require_request_limit();
        $this->resetAfterTest();

        $this->assertSame(usage_limit_status::BOUNDED, usage_limit_status::state());
    }

    /**
     * With the real provider, an administrator who turns both limits off is warned.
     *
     * @return void
     */
    public function test_provider_with_both_limits_off_is_unbounded(): void {
        $this->require_request_limit();
        $this->resetAfterTest();
        set_config('ratelimit_local_dttutor_requests_enable', 0, 'aiprovider_datacurso');
        set_config('ratelimit_local_dttutor_messages_requests_enable', 0, 'aiprovider_datacurso');

        $this->assertSame(usage_limit_status::UNBOUNDED_STARTS_OFF, usage_limit_status::state());
        $this->assertNotNull(usage_limit_status::warning());
    }
}
