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
 * Stand-in for the request limit settings of the Datacurso AI provider.
 *
 * Lets the tests choose which counters are on without the provider installed. Every counter is on
 * until a test turns it off, as the provider does by default.
 *
 * @package    local_dttutor
 * @category   test
 * @copyright  2026 Datacurso
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class fake_limit_settings {
    /** @var array<string, bool> Counters a test turned on or off. */
    private static array $enabled = [];

    /**
     * Turn a counter on or off.
     *
     * @param string $counter Counter id.
     * @param bool $enabled Whether the limit is on.
     * @return void
     */
    public static function set_enabled(string $counter, bool $enabled): void {
        self::$enabled[$counter] = $enabled;
    }

    /**
     * Forget every choice, so each counter is on again.
     *
     * @return void
     */
    public static function reset(): void {
        self::$enabled = [];
    }

    /**
     * Request limit of a counter, in the shape the provider returns it.
     *
     * @param string $counter Counter id.
     * @return array{enable: int, limit: int, windowvalue: int, windowunit: string}
     */
    public static function get_request_settings(string $counter): array {
        $enabled = self::$enabled[$counter] ?? true;
        $enable = 0;
        if ($enabled) {
            $enable = 1;
        }
        return ['enable' => $enable, 'limit' => 10, 'windowvalue' => 1, 'windowunit' => 'days'];
    }
}
