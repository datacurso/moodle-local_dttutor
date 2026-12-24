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

use local_dttutor\fixtures\fake_ai_client;

defined('MOODLE_INTERNAL') || die();

require_once(__DIR__ . '/../fixtures/fake_ai_client.php');
require_once(__DIR__ . '/../fixtures/provider_dependency_trait.php');

/**
 * What the user is told when the AI service refuses or cannot be reached.
 *
 * See MDL-E2E-017 and MDL-E2E-018 of cases_data/dttutor/dttutor-2.0.9.md.
 *
 * @package    local_dttutor
 * @category   test
 * @copyright  2026 Datacurso
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \local_dttutor\proxy\handler
 */
final class handler_failures_test extends \advanced_testcase {
    use \local_dttutor\fixtures\provider_dependency_trait;

    protected function setUp(): void {
        parent::setUp();
        $this->resetAfterTest();
    }

    /**
     * The text the user would end up seeing for a classified response.
     *
     * @param array $classified Result of the response classification.
     * @return string
     */
    private function user_facing_text(array $classified): string {
        return (string)($classified['message'] ?? $classified['error'] ?? '');
    }

    /**
     * MDL-E2E-018: a refusal because the licence is not authorised reaches the user as such.
     */
    public function test_a_licence_refusal_is_told_to_the_user_as_a_licence_problem(): void {
        $body = json_encode(['detail' => 'license_not_allowed']);

        $classified = handler::classify_response(403, 0, $body);
        $this->resetDebugging();

        $this->assertStringContainsString(
            get_string('error_license_not_allowed', 'local_dttutor'),
            $this->user_facing_text($classified),
            'A licence refusal must carry its own message instead of a generic error.'
        );
    }

    /**
     * MDL-E2E-018: a refusal because there are no credits left reaches the user as such.
     */
    public function test_a_credit_refusal_is_told_to_the_user_as_a_credit_problem(): void {
        $body = json_encode(['detail' => 'tokens_not_sufficient']);

        $classified = handler::classify_response(403, 0, $body);
        $this->resetDebugging();

        $this->assertStringContainsString(
            get_string('error_insufficient_tokens', 'local_dttutor'),
            $this->user_facing_text($classified),
            'A refusal for lack of credits must carry its own message instead of a generic error.'
        );
    }

    /**
     * MDL-E2E-017: a provider that cannot be initialised still ends in a visible error.
     */
    public function test_a_provider_that_cannot_be_initialised_still_reaches_the_browser(): void {
        fake_ai_client::bind_unavailable();
        $messages = [['role' => 'user', 'content' => 'Hello']];

        // Two buffers: the handler flushes the inner one as it writes, the outer one is read here.
        ob_start();
        ob_start();
        handler::run('any-model', $messages, 'student');
        ob_end_flush();
        $output = (string)ob_get_clean();
        $this->resetDebugging();

        $this->assertStringContainsString(
            'event: error',
            $output,
            'Every failure of the service must end in an error event the user can see.'
        );
        $this->assertStringNotContainsString('event: token', $output);
    }

    /**
     * MDL-E2E-018: a refusal the administrator cannot act on stays generic.
     */
    public function test_an_unknown_refusal_stays_generic(): void {
        $classified = handler::classify_response(403, 0, json_encode(['detail' => 'something_else']));
        $this->resetDebugging();

        $this->assertSame('ai_api_error', $this->user_facing_text($classified));
    }

    /**
     * A 429 from the request limit of the service is told to the user with the time to try again.
     */
    public function test_a_request_limit_refusal_is_told_with_the_retry_time(): void {
        $resetat = time() + 3600;
        $body = json_encode(['detail' => 'request_limit_exceeded', 'reset_at' => $resetat]);

        $classified = handler::classify_response(429, 0, $body);

        $retryat = \local_dttutor\local\provider_support::format_reset_time($resetat);
        $this->assertSame([
            'type' => 'notice',
            'message' => get_string('error_ratelimit_exceeded', 'local_dttutor', $retryat),
        ], $classified);
        $this->assertDebuggingCalled('[local_dttutor] AI_API_RATE_LIMITED {"reset_at":' . $resetat . '}');
    }

    /**
     * A 429 without a reset time still tells the user it is a limit, without a time.
     */
    public function test_a_request_limit_refusal_without_reset_time_is_still_a_notice(): void {
        $classified = handler::classify_response(429, 0, json_encode(['detail' => 'request_limit_exceeded']));

        $this->assertSame('notice', $classified['type']);
        $this->assertSame(get_string('error_ratelimit_exceeded_later', 'local_dttutor'), $classified['message']);
        $this->assertDebuggingCalled('[local_dttutor] AI_API_RATE_LIMITED {"reset_at":0}');
    }

    /**
     * A 429 because a question is already in flight asks the user to wait for its answer.
     */
    public function test_a_request_in_progress_refusal_asks_the_user_to_wait(): void {
        $body = json_encode(['detail' => 'request_in_progress', 'reset_at' => time() + 5]);

        $classified = handler::classify_response(429, 0, $body);

        $this->assertSame([
            'type' => 'notice',
            'message' => get_string('error_request_in_progress', 'local_dttutor'),
        ], $classified);
        $this->assertDebuggingCalled('[local_dttutor] AI_API_REQUEST_IN_PROGRESS []');
    }

    /**
     * Answers of the request limit of the service that the Provider words for the user.
     *
     * @return array<string, array{0: int, 1: string, 2: string}>
     */
    public static function provider_worded_refusals(): array {
        return [
            'license over its site limit' => [429, 'request_site_limit_reached', 'request_site_limit_reached'],
            'request counter unavailable' => [503, 'request_limit_unavailable', 'request_limit_unavailable'],
            'counter unavailable of the course service' => [503, 'Request limit unavailable', 'request_limit_unavailable'],
            'signature not accepted' => [401, 'request_signature_invalid', 'request_signature_invalid'],
        ];
    }

    /**
     * These refusals are told to the user with the message of the Provider, not as a generic service error.
     *
     * @dataProvider provider_worded_refusals
     * @param int $httpcode HTTP status.
     * @param string $detail Detail the service sends.
     * @param string $providerstring String of the Provider with the message.
     */
    public function test_a_provider_worded_refusal_is_told_with_the_provider_message(
        int $httpcode,
        string $detail,
        string $providerstring
    ): void {
        $this->require_request_limit();
        $classified = handler::classify_response($httpcode, 0, json_encode(['detail' => $detail]));

        $this->assertSame([
            'type' => 'notice',
            'message' => get_string($providerstring, 'aiprovider_datacurso'),
        ], $classified);
        $this->assertDebuggingCalled();
    }

    /**
     * The text the service sends in its answer is shown when it is the one the Provider words.
     */
    public function test_a_provider_worded_refusal_shows_the_message_of_the_answer(): void {
        $this->require_request_limit();
        $body = json_encode([
            'detail' => 'request_site_limit_reached',
            'message' => ['string_id' => 'request_site_limit_reached', 'string' => 'Site limit'],
        ]);

        $classified = handler::classify_response(429, 0, $body);
        $this->resetDebugging();

        $this->assertSame(get_string('request_site_limit_reached', 'aiprovider_datacurso'), $classified['message']);
    }

    /**
     * A 429 with another body, a body that is not JSON and a 503 stay a generic service error.
     *
     * @dataProvider unrecognised_refusals
     * @param int $httpcode HTTP status.
     * @param string $body Response body.
     */
    public function test_other_refusals_stay_a_generic_error(int $httpcode, string $body): void {
        $classified = handler::classify_response($httpcode, 0, $body);

        $this->assertSame(['type' => 'error', 'error' => 'ai_api_error'], $classified);
        $this->assertDebuggingCalled();
    }

    /**
     * Responses that are not a request limit refusal.
     *
     * @return array
     */
    public static function unrecognised_refusals(): array {
        return [
            '429 with another detail' => [429, '{"detail":"something_else"}'],
            '429 with a body that is not JSON' => [429, 'Too Many Requests'],
            '429 with an empty body' => [429, ''],
            '503 of a gateway' => [503, '{"detail":"upstream_failed"}'],
            '401 with another detail' => [401, '{"detail":"invalid_token"}'],
        ];
    }

    /**
     * A reset time that is not within the next 24 hours is not shown to the user.
     *
     * @dataProvider hostile_reset_times_provider
     * @param string $resetatjson JSON text of the reset_at value.
     */
    public function test_an_out_of_range_reset_time_is_not_shown(string $resetatjson): void {
        $limit = '{"detail":"request_limit_exceeded","reset_at":' . $resetatjson . '}';
        $old = '{"detail":"rate_limit_exceeded","reset_at":' . $resetatjson . '}';
        $expected = get_string('error_ratelimit_exceeded_later', 'local_dttutor');

        $fromlimit = handler::classify_response(429, 0, $limit);
        $fromold = handler::classify_response(403, 0, $old);
        $this->resetDebugging();

        $this->assertSame($expected, $this->user_facing_text($fromlimit));
        $this->assertSame($expected, $this->user_facing_text($fromold));
    }

    /**
     * Reset times that must be discarded.
     *
     * @return array
     */
    public static function hostile_reset_times_provider(): array {
        return [
            'PHP_INT_MAX' => ['9223372036854775807'],
            'float 1e30' => ['1e30'],
            'eleven digits' => ['99999999999'],
            'past' => ['1000000000'],
            'text' => ['"tomorrow"'],
        ];
    }

    /**
     * A reset time within the next 24 hours is shown.
     */
    public function test_a_reset_time_inside_one_day_is_shown(): void {
        $resetat = time() + 3600;
        $body = json_encode(['detail' => 'request_limit_exceeded', 'reset_at' => $resetat]);

        $classified = handler::classify_response(429, 0, $body);
        $this->resetDebugging();

        $this->assertStringContainsString(
            \local_dttutor\local\provider_support::format_reset_time($resetat),
            $this->user_facing_text($classified)
        );
    }

    /**
     * Without the words of the provider, a counter that could not decide is still told with a message of this plugin.
     */
    public function test_an_unavailable_counter_is_told_without_the_words_of_the_provider(): void {
        if (class_exists(\aiprovider_datacurso\local\service_refusal::class)) {
            $this->markTestSkipped('The installed provider words this refusal.');
        }
        $body = json_encode(['detail' => 'request_limit_unavailable', 'reset_at' => null]);

        $classified = handler::classify_response(503, 0, $body);
        $this->resetDebugging();

        $this->assertSame([
            'type' => 'notice',
            'message' => get_string('error_conversation_counter_unavailable', 'local_dttutor'),
        ], $classified);
    }
}
