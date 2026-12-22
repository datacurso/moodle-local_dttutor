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

namespace local_dttutor\event;

/**
 * The AI service confirmed the deletion of the conversations of a user or a course.
 *
 * It is the receipt of the deletion: when it was confirmed, how wide the scope was and how many
 * conversations and messages the service said it removed. It never names the person, so the
 * receipt does not become personal data that outlives the deletion it proves.
 *
 * @package    local_dttutor
 * @copyright  2026 Datacurso
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class conversations_purged extends \core\event\base {
    /**
     * Set the basic properties of the event.
     */
    protected function init() {
        $this->data['crud'] = 'd';
        $this->data['edulevel'] = self::LEVEL_OTHER;
    }

    /**
     * Name of the event, as the log report shows it.
     *
     * @return string
     */
    public static function get_name() {
        return get_string('event_conversations_purged', 'local_dttutor');
    }

    /**
     * Description of what happened, for the log report.
     *
     * @return string
     */
    public function get_description() {
        $scope = (string)($this->other['scope'] ?? 'unknown');
        $sessions = (int)($this->other['deleted_sessions'] ?? 0);
        $messages = (int)($this->other['deleted_messages'] ?? 0);
        return "The AI tutor service confirmed the deletion of conversations (scope '{$scope}'): "
            . "{$sessions} conversations and {$messages} messages.";
    }

    /**
     * Record the receipt of a confirmed deletion, without ever getting in the way of the deletion.
     *
     * Recorded against the course when it still exists, and against the site otherwise.
     *
     * @param string $scope Width of the deletion: user, user_in_course or course.
     * @param int $courseid Course the deletion was limited to, or 0 when it was not.
     * @param int $sessions Conversations the service reported as deleted.
     * @param int $messages Messages the service reported as deleted.
     */
    public static function record(string $scope, int $courseid, int $sessions, int $messages): void {
        try {
            $context = $courseid > 0 ? \context_course::instance($courseid, IGNORE_MISSING) : false;
            $event = self::create([
                'context' => $context ?: \context_system::instance(),
                'other' => [
                    'scope' => $scope,
                    'deleted_sessions' => $sessions,
                    'deleted_messages' => $messages,
                ],
            ]);
            $event->trigger();
        } catch (\Throwable $e) {
            // A receipt that cannot be written must not turn a confirmed deletion into a failure.
            unset($e);
        }
    }

    /**
     * Other data is plain values, so it can be restored from the log without a mapping.
     *
     * @return false
     */
    public static function get_other_mapping() {
        return false;
    }
}
