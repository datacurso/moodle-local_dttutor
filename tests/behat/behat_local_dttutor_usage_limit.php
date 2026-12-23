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

// NOTE: no MOODLE_INTERNAL test here, this file may be required by behat before including /config.php.

require_once(__DIR__ . '/../../../../lib/behat/behat_base.php');

use Behat\Mink\Exception\ExpectationException;
use Moodle\BehatExtension\Exception\SkippedException;
use local_dttutor\proxy\conversation_gate;
use local_dttutor\session_store;

/**
 * Steps for the usage limit of the tutor (DTT-SEC-006-R1).
 *
 * The answers of the tutor come from the Datacurso AI service, which a test site cannot reach. These steps
 * send the questions to the gate the chat proxy asks before calling the service, so they show what the proxy
 * lets through without depending on the service.
 *
 * @package    local_dttutor
 * @category   test
 * @copyright  2026 Datacurso
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class behat_local_dttutor_usage_limit extends behat_base {
    /** @var array<string, array<int, array|null>> Outcome of each question sent, by username: null when admitted. */
    private array $outcomes = [];

    /**
     * Skip the scenario when the Datacurso AI provider with the request limits is not installed.
     *
     * @Given /^the Datacurso AI provider has the request limits$/
     * @return void
     * @throws SkippedException
     */
    public function the_datacurso_ai_provider_has_the_request_limits(): void {
        if (!class_exists(\aiprovider_datacurso\local\request_limit_defaults::class)) {
            throw new SkippedException('aiprovider_datacurso with the request limit v2 is not installed.');
        }
    }

    /**
     * Set the messages one conversation of the tutor accepts.
     *
     * @Given /^the tutor accepts "(?P<count>\d+)" messages per conversation$/
     * @param int $count Messages per conversation.
     * @return void
     */
    public function the_tutor_accepts_messages_per_conversation(int $count): void {
        set_config(conversation_gate::SETTING, (string)$count, 'local_dttutor');
    }

    /**
     * Store a conversation of the user in the course, as an accepted start of the service leaves it.
     *
     * @Given /^"(?P<username>[^"]*)" has a tutor conversation in "(?P<shortname>[^"]*)"$/
     * @param string $username Username.
     * @param string $shortname Course short name.
     * @return void
     */
    public function has_a_tutor_conversation_in(string $username, string $shortname): void {
        $userid = $this->user_id($username);
        $courseid = $this->course_id($shortname);
        session_store::upsert($userid, $courseid, null, $this->conversation_id($username, $shortname));
    }

    /**
     * Send questions of the user to the tutor in the course, through the gate of the chat proxy.
     *
     * @When /^"(?P<username>[^"]*)" sends "(?P<count>\d+)" questions to the tutor in "(?P<shortname>[^"]*)"$/
     * @param string $username Username.
     * @param int $count Questions to send.
     * @param string $shortname Course short name.
     * @return void
     */
    public function sends_questions_to_the_tutor_in(string $username, int $count, string $shortname): void {
        $userid = $this->user_id($username);
        $courseid = $this->course_id($shortname);
        $conversation = $this->conversation_id($username, $shortname);
        for ($i = 0; $i < $count; $i++) {
            $this->outcomes[$username][] = conversation_gate::admit($userid, $courseid, null, $conversation, null);
        }
    }

    /**
     * Check that the first questions of the user were let through to the service.
     *
     * @Then /^the tutor should answer the first "(?P<count>\d+)" questions of "(?P<username>[^"]*)"$/
     * @param int $count Questions expected to be let through.
     * @param string $username Username.
     * @return void
     * @throws ExpectationException
     */
    public function the_tutor_should_answer_the_first_questions_of(int $count, string $username): void {
        $outcomes = $this->outcomes_of($username);
        $first = array_slice($outcomes, 0, $count);
        $this->assert_all_admitted($first, $username);
        if (count($first) !== $count) {
            throw new ExpectationException("Only " . count($first) . " questions of $username were sent.", $this->getSession());
        }
    }

    /**
     * Check that every question of the user was let through to the service.
     *
     * @Then /^the tutor should answer every question of "(?P<username>[^"]*)"$/
     * @param string $username Username.
     * @return void
     * @throws ExpectationException
     */
    public function the_tutor_should_answer_every_question_of(string $username): void {
        $outcomes = $this->outcomes_of($username);
        $this->assert_all_admitted($outcomes, $username);
    }

    /**
     * Check that a question of the user was refused because the conversation took all its messages.
     *
     * @Then /^the tutor should refuse question "(?P<number>\d+)" of "(?P<username>[^"]*)" because the conversation is full$/
     * @param int $number Position of the question, from 1.
     * @param string $username Username.
     * @return void
     * @throws ExpectationException
     */
    public function the_tutor_should_refuse_question_of_because_the_conversation_is_full(int $number, string $username): void {
        $outcomes = $this->outcomes_of($username);
        $refusal = $outcomes[$number - 1] ?? null;
        if ($refusal === null) {
            throw new ExpectationException("Question $number of $username was not refused.", $this->getSession());
        }
        if ($refusal['status'] !== 429 || $refusal['body']['error'] !== 'conversation_message_limit') {
            $got = $refusal['status'] . ' ' . $refusal['body']['error'];
            throw new ExpectationException("Question $number of $username was refused with $got.", $this->getSession());
        }
    }

    /**
     * Outcomes of the questions the user sent.
     *
     * @param string $username Username.
     * @return array<int, array|null>
     * @throws ExpectationException When the user sent no question.
     */
    private function outcomes_of(string $username): array {
        if (empty($this->outcomes[$username])) {
            throw new ExpectationException("$username sent no question to the tutor.", $this->getSession());
        }
        return $this->outcomes[$username];
    }

    /**
     * Fail unless every outcome is an admitted question.
     *
     * @param array<int, array|null> $outcomes Outcomes to check.
     * @param string $username Username, for the message.
     * @return void
     * @throws ExpectationException
     */
    private function assert_all_admitted(array $outcomes, string $username): void {
        foreach ($outcomes as $index => $outcome) {
            if ($outcome !== null) {
                $number = $index + 1;
                $error = $outcome['body']['error'];
                throw new ExpectationException("Question $number of $username was refused with $error.", $this->getSession());
            }
        }
    }

    /**
     * Id of the user with the username.
     *
     * @param string $username Username.
     * @return int
     * @throws ExpectationException When there is no such user.
     */
    private function user_id(string $username): int {
        $userid = $this->get_user_id_by_identifier($username);
        if ($userid === null) {
            throw new ExpectationException("There is no user $username.", $this->getSession());
        }
        return $userid;
    }

    /**
     * Id of the course with the short name.
     *
     * @param string $shortname Course short name.
     * @return int
     * @throws ExpectationException When there is no such course.
     */
    private function course_id(string $shortname): int {
        $courseid = $this->get_course_id($shortname);
        if ($courseid === null) {
            throw new ExpectationException("There is no course $shortname.", $this->getSession());
        }
        return $courseid;
    }

    /**
     * Conversation handle of the user in the course.
     *
     * @param string $username Username.
     * @param string $shortname Course short name.
     * @return string
     */
    private function conversation_id(string $username, string $shortname): string {
        return 'behat-' . $username . '-' . $shortname;
    }
}
