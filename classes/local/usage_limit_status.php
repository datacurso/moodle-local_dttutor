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

use local_dttutor\proxy\conversation_gate;

/**
 * Whether anything bounds how many questions one user can send to the tutor (DTT-SEC-006-R1).
 *
 * The tutor has no daily quota of its own: the Datacurso AI provider registers the request limits and the
 * service enforces them. The questions of a user are bounded when the message limit of the tutor is on, or
 * when the conversation limit is on and each conversation accepts a bounded number of messages. When the
 * administrator turns those off, or the provider cannot tell, nothing bounds them, and the site is told so
 * in the settings of the tutor and in the security report.
 *
 * @package    local_dttutor
 * @copyright  2026 Datacurso
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class usage_limit_status {
    /** @var string Request limit settings of the provider. */
    public const LIMIT_SETTINGS_CLASS = '\\aiprovider_datacurso\\local\\limit_settings';

    /** @var string Provider counter of the conversations started with the tutor. */
    public const START_COUNTER = 'local_dttutor';

    /** @var string Provider counter of the messages sent to the tutor. */
    public const MESSAGE_COUNTER = 'local_dttutor_messages';

    /** @var string A limit bounds the questions of a user. */
    public const BOUNDED = 'bounded';

    /** @var string Both limits are off, or the conversation limit is on with no cap per conversation. */
    public const UNBOUNDED_STARTS_OFF = 'unbounded_starts_off';

    /** @var string The message limit is off and the conversations accept any number of messages. */
    public const UNBOUNDED_CAP_OFF = 'unbounded_cap_off';

    /** @var string The provider is missing or predates the request limits, so the limits cannot be read. */
    public const UNKNOWN = 'unknown';

    /**
     * What bounds the questions one user can send to the tutor.
     *
     * @param string $limitsettingsclass Class that reads the request limits of the provider.
     * @return string One of the constants BOUNDED, UNBOUNDED_STARTS_OFF, UNBOUNDED_CAP_OFF or UNKNOWN.
     */
    public static function state(string $limitsettingsclass = self::LIMIT_SETTINGS_CLASS): string {
        if (!class_exists($limitsettingsclass)) {
            return self::UNKNOWN;
        }
        if (self::is_counter_on($limitsettingsclass, self::MESSAGE_COUNTER)) {
            return self::BOUNDED;
        }
        if (!self::is_counter_on($limitsettingsclass, self::START_COUNTER)) {
            return self::UNBOUNDED_STARTS_OFF;
        }
        if (conversation_gate::max_messages() === 0) {
            return self::UNBOUNDED_CAP_OFF;
        }
        return self::BOUNDED;
    }

    /**
     * Whether a limit bounds the questions one user can send to the tutor.
     *
     * @param string $limitsettingsclass Class that reads the request limits of the provider.
     * @return bool
     */
    public static function is_bounded(string $limitsettingsclass = self::LIMIT_SETTINGS_CLASS): bool {
        $state = self::state($limitsettingsclass);
        return $state === self::BOUNDED;
    }

    /**
     * The warning for the administrator, or null when a limit bounds the questions.
     *
     * @param string $limitsettingsclass Class that reads the request limits of the provider.
     * @return string|null HTML with the reason and where to turn a limit on.
     */
    public static function warning(string $limitsettingsclass = self::LIMIT_SETTINGS_CLASS): ?string {
        $state = self::state($limitsettingsclass);
        if ($state === self::BOUNDED) {
            return null;
        }
        if ($state === self::UNKNOWN) {
            return get_string('usage_limit_unknown', 'local_dttutor');
        }
        $url = new \moodle_url('/ai/provider/datacurso/admin/plugin_settings.php', ['component' => 'local_dttutor']);
        return get_string('usage_limit_' . $state, 'local_dttutor', $url->out(false));
    }

    /**
     * Whether a request limit of the provider is on.
     *
     * @param string $limitsettingsclass Class that reads the request limits of the provider.
     * @param string $counter Counter id.
     * @return bool
     */
    private static function is_counter_on(string $limitsettingsclass, string $counter): bool {
        $settings = $limitsettingsclass::get_request_settings($counter);
        return (int)$settings['enable'] === 1;
    }
}
