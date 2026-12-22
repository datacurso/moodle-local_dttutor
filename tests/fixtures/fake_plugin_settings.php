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

namespace local_dttutor\fixtures;

/**
 * Stand-in for the plugin state kept by the Datacurso AI provider.
 *
 * The tutor is enabled until a test disables it, as the provider does when nothing is saved.
 *
 * @package    local_dttutor
 * @category   test
 * @copyright  2026 Datacurso
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class fake_plugin_settings {
    /** @var bool Whether the tutor is enabled. */
    private static bool $enabled = true;

    /**
     * Enable or disable the tutor.
     *
     * @param bool $enabled Whether the tutor is enabled.
     * @return void
     */
    public static function set_enabled(bool $enabled): void {
        self::$enabled = $enabled;
    }

    /**
     * Enable the tutor again.
     *
     * @return void
     */
    public static function reset(): void {
        self::$enabled = true;
    }

    /**
     * Whether a suite plugin is enabled.
     *
     * @param string $component Frankenstyle component name.
     * @return bool
     */
    public static function is_enabled(string $component): bool {
        return self::$enabled;
    }
}
