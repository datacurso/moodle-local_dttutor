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

/**
 * Local stand-in for the AI service, so that a Behat run can have a question accepted and answered.
 *
 * It answers only on the Behat test site and calls nothing.
 *
 * @package    local_dttutor
 * @category   test
 * @copyright  2026 Datacurso
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

// The callers are the server's own cURL requests: no Moodle session, no login.
define('NO_MOODLE_COOKIES', true);

require(__DIR__ . '/../../../../../config.php'); // phpcs:ignore moodle.Files.RequireLogin.Missing

defined('BEHAT_SITE_RUNNING') || die('Only available on Behat test server');

$path = $_SERVER['PATH_INFO'] ?? '';

if ($path === '/provider/chat/completions') {
    header('Content-Type: text/event-stream');
    echo 'data: ' . json_encode(['choices' => [['delta' => ['content' => 'Answer from the test service.']]]]) . "\n\n";
    echo "data: [DONE]\n\n";
    die;
}

$answers = [
    '/chat/start/v2' => ['session_id' => 'behat-' . random_string(20), 'session_ttl_seconds' => HOURSECS],
    '/chat/messages/append/v2' => ['success' => true],
    '/chat/history' => ['success' => true, 'session_id' => '', 'total_messages' => 0, 'messages' => [],
        'pagination' => ['limit' => 20, 'offset' => 0, 'has_more' => false]],
];
if (str_starts_with($path, '/chat/session/')) {
    // Deletion of one conversation, asked for when a new one is started.
    $answers[$path] = ['deleted' => true];
}
if (!isset($answers[$path])) {
    http_response_code(404);
}
header('Content-Type: application/json');
echo json_encode($answers[$path] ?? ['detail' => 'Not found']);
