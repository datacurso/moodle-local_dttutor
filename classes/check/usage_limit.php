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

use core\check\check;
use core\check\result;
use local_dttutor\local\provider_state;
use local_dttutor\local\usage_limit_status;

/**
 * Security check: whether a limit bounds the questions one user can send to the tutor (DTT-SEC-006-R1).
 *
 * @package    local_dttutor
 * @copyright  2026 Datacurso
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class usage_limit extends check {
    /** @var string Class that reads the request limits of the provider. */
    private string $limitsettingsclass;

    /** @var string Class that tells whether the tutor is enabled in the provider. */
    private string $pluginsettingsclass;

    /**
     * Constructor.
     *
     * @param string $limitsettingsclass Class that reads the request limits of the provider.
     * @param string $pluginsettingsclass Class that tells whether the tutor is enabled in the provider.
     */
    public function __construct(
        string $limitsettingsclass = usage_limit_status::LIMIT_SETTINGS_CLASS,
        string $pluginsettingsclass = provider_state::SETTINGS_CLASS
    ) {
        $this->limitsettingsclass = $limitsettingsclass;
        $this->pluginsettingsclass = $pluginsettingsclass;
    }

    /**
     * Name of the check.
     *
     * @return string
     */
    public function get_name(): string {
        return get_string('check_usage_limit', 'local_dttutor');
    }

    /**
     * Link to the settings of the tutor.
     *
     * @return \action_link|null
     */
    public function get_action_link(): ?\action_link {
        $url = new \moodle_url('/admin/settings.php', ['section' => 'local_dttutor']);
        $label = get_string('pluginname', 'local_dttutor');
        return new \action_link($url, $label);
    }

    /**
     * Result of the check.
     *
     * @return result
     */
    public function get_result(): result {
        $enabled = provider_state::is_enabled($this->pluginsettingsclass);
        if (!$enabled) {
            $summary = get_string('check_usage_limit_disabled', 'local_dttutor');
            return new result(result::NA, $summary);
        }

        $state = usage_limit_status::state($this->limitsettingsclass);
        if ($state === usage_limit_status::BOUNDED) {
            $summary = get_string('check_usage_limit_ok', 'local_dttutor');
            return new result(result::OK, $summary);
        }

        $details = usage_limit_status::warning($this->limitsettingsclass);
        if ($state === usage_limit_status::UNKNOWN) {
            $summary = get_string('check_usage_limit_unknown', 'local_dttutor');
            return new result(result::UNKNOWN, $summary, $details);
        }
        $summary = get_string('check_usage_limit_unbounded', 'local_dttutor');
        return new result(result::WARNING, $summary, $details);
    }
}
