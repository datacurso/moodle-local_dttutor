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
use local_dttutor\fixtures\provider_exception;

defined('MOODLE_INTERNAL') || die();

require_once(__DIR__ . '/../fixtures/fake_ai_client.php');
require_once(__DIR__ . '/../fixtures/provider_exception.php');
require_once(__DIR__ . '/../fixtures/provider_dependency_trait.php');

/**
 * Tests for the chat proxy streaming handler.
 *
 * @package    local_dttutor
 * @copyright  2026 Datacurso
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \local_dttutor\proxy\handler
 */
final class handler_test extends \advanced_testcase {
    use \local_dttutor\fixtures\provider_dependency_trait;

    /**
     * MDL-CTR-003: contract of the request sent to the AI service.
     */
    public function test_payload_has_no_tool_definitions(): void {
        $this->resetAfterTest();
        $pseudonym = (new fake_ai_client())->pseudonymise_userid(42);
        $messages = [
            ['role' => 'system', 'content' => 'You are a tutor.'],
            ['role' => 'user', 'content' => 'Hello'],
        ];

        $payload = handler::build_payload('gemini-2.5-flash', $messages, $pseudonym, 'fake-site');

        $this->assertArrayNotHasKey('tools', $payload);
        $this->assertArrayNotHasKey('tool_choice', $payload);
        $this->assertSame('gemini-2.5-flash', $payload['model']);
        $this->assertSame($messages, $payload['messages']);
        $this->assertTrue($payload['stream']);
        $this->assertSame($pseudonym, $payload['userid']);
        $this->assertSame(32, strlen($payload['userid']));
        $this->assertNotSame('42', $payload['userid']);
        $this->assertSame('fake-site', $payload['site_id']);
        // The service hands the payload on to the model, which rejects any field it does not know.
        $this->assertArrayNotHasKey('tenant_id', $payload);
    }

    /**
     * MDL-CTR-003: contract of the request sent to the AI service.
     */
    public function test_payload_is_serialisable_without_tool_keys_anywhere(): void {
        $this->resetAfterTest();

        $payload = handler::build_payload('gemini-2.5-flash', [['role' => 'user', 'content' => 'Hi']], 'abc', 'fake-site');
        $json = json_encode($payload);

        $this->assertIsString($json);
        $this->assertStringNotContainsString('"tools"', $json);
        $this->assertStringNotContainsString('tool_choice', $json);
    }

    /**
     * MDL-CTR-002: contract of the stream sent to the browser.
     */
    public function test_error_frame_carries_an_explicit_error_event_and_json_data(): void {
        $frame = handler::format_sse_event('error', ['error' => 'ai_api_error']);

        $this->assertStringStartsWith("event: error\n", $frame);
        $this->assertStringEndsWith("\n\n", $frame);
        $this->assertSame(1, preg_match('/^data: (.*)$/m', $frame, $matches));
        $this->assertSame(['error' => 'ai_api_error'], json_decode($matches[1], true));
    }

    /**
     * MDL-CTR-002: contract of the stream sent to the browser.
     */
    public function test_token_frame_keeps_the_token_event(): void {
        $frame = handler::format_sse_event('token', ['t' => 'Hola ñ']);

        $this->assertSame("event: token\ndata: {\"t\":\"Hola ñ\"}\n\n", $frame);
    }

    /**
     * MDL-CTR-002: contract of the stream sent to the browser.
     */
    public function test_done_frame_has_an_empty_json_object(): void {
        $this->assertSame("event: done\ndata: {}\n\n", handler::format_sse_event('done', []));
    }

    /**
     * MDL-UNIT-007: headers and payload of the request to the AI service.
     */
    public function test_request_headers_carry_the_license_key_and_the_service_id_in_order(): void {
        $headers = handler::build_request_headers(new fake_ai_client());

        $this->assertSame([
            'Content-Type: application/json',
            'License-Key: fake-license',
            'X-Service-Id: local_dttutor',
        ], $headers);
    }

    /**
     * MDL-UNIT-007: headers and payload of the request to the AI service.
     */
    public function test_request_headers_append_every_rate_limit_header_after_the_service_id(): void {
        $client = new fake_ai_client();
        $client->set_rate_limit_headers(['X-Rate-Limit: 20', 'X-Rate-Window: 3600']);

        $headers = handler::build_request_headers($client);

        $this->assertSame([
            'Content-Type: application/json',
            'License-Key: fake-license',
            'X-Service-Id: local_dttutor',
            'X-Rate-Limit: 20',
            'X-Rate-Window: 3600',
        ], $headers);
    }

    /**
     * MDL-UNIT-007: headers and payload of the request to the AI service.
     */
    public function test_request_headers_omit_the_license_key_when_none_is_configured(): void {
        $client = new fake_ai_client();
        $client->set_license_key('');

        $headers = handler::build_request_headers($client);

        $this->assertSame(['Content-Type: application/json', 'X-Service-Id: local_dttutor'], $headers);
    }

    /**
     * The streaming request is signed like any other request of the provider: token over the exact bytes of the body,
     * request id, and the identity of this plugin.
     */
    public function test_the_streaming_request_is_signed_over_its_exact_body(): void {
        $this->require_request_limit();
        $this->resetAfterTest();
        $secret = 'a3f1c0de5b7a49e8b2d64f10c9e87a5d3b6c1f204e8d97ab5c3e1f0a2d4b6c8e';
        set_config('config_signing_secret', $secret, 'aiprovider_datacurso');
        $client = new fake_ai_client();
        $client->set_rate_limit_headers(['X-RateLimit-Enable: 1', 'X-RateLimit-Limit: 20', 'X-RateLimit-WindowSeconds: 3600']);
        $payload = handler::build_payload('m', [['role' => 'user', 'content' => 'héllo']], 42, 'fake-site');
        $body = json_encode($payload, JSON_UNESCAPED_UNICODE);

        $url = 'https://ai.example.test/api/provider/chat/completions';
        $headers = handler::build_signed_headers($client, $url, $body, $payload['userid']);

        $byname = [];
        foreach ($headers as $line) {
            [$name, $value] = explode(': ', $line, 2);
            $byname[$name] = $value;
        }
        $claims = (array) \Firebase\JWT\JWT::decode($byname['X-Datacurso-Token'], new \Firebase\JWT\Key($secret, 'HS256'));
        $this->assertSame('local_dttutor', $claims['cmp']);
        $this->assertSame('local_dttutor', $byname['X-Plugin-Name']);
        $this->assertSame('local_dttutor', $byname['X-Service-Id']);
        $this->assertSame('/api/provider/chat/completions', $claims['p']);
        $this->assertSame(hash('sha256', $body), $claims['bh']);
        $this->assertSame($payload['userid'], $claims['sub']);
        $this->assertSame(hash('sha256', '1|20|3600|'), $claims['rl']);
        $this->assertSame($claims['jti'], $byname['X-Request-Id']);
        $this->assertSame('fake-license', $byname['License-Key']);
    }

    /**
     * With a provider that does not sign, the streaming request keeps its usual headers and nothing fails.
     */
    public function test_the_streaming_request_travels_without_signature_when_the_provider_does_not_sign(): void {
        if (class_exists(\aiprovider_datacurso\local\request_signer::class)) {
            $this->markTestSkipped('The installed provider signs the requests.');
        }
        $client = new fake_ai_client();

        $headers = handler::build_signed_headers($client, 'https://ai.example.test/x', '{}', 'pseudonym');

        $this->assertSame(handler::build_request_headers($client), $headers);
        $this->assertContains('License-Key: fake-license', $headers);
    }

    /**
     * Without a signing secret the request id is still sent.
     */
    public function test_the_streaming_request_always_sends_a_request_id(): void {
        $this->require_request_limit();
        $this->resetAfterTest();
        unset_config('config_signing_secret', 'aiprovider_datacurso');

        $headers = handler::build_signed_headers(new fake_ai_client(), 'https://ai.example.test/x', '{}', '');

        $this->assertNotEmpty(preg_grep('/^X-Request-Id: [0-9a-f]{32}$/', $headers));
        $this->assertEmpty(preg_grep('/^X-Datacurso-Token:/', $headers));
    }

    /**
     * MDL-UNIT-006: classifying the answer of the AI service.
     */
    public function test_rate_limited_response_becomes_a_notice_with_the_retry_time(): void {
        $resetat = time() + 120;
        $body = json_encode(['detail' => 'rate_limit_exceeded', 'reset_at' => $resetat]);

        $response = handler::classify_response(403, 0, $body);

        $retryat = \local_dttutor\local\provider_support::format_reset_time($resetat);
        $this->assertSame([
            'type' => 'notice',
            'message' => get_string('error_ratelimit_exceeded', 'local_dttutor', $retryat),
        ], $response);
        $this->assertDebuggingCalled('[local_dttutor] AI_API_RATE_LIMITED {"reset_at":' . $resetat . '}');
    }

    /**
     * MDL-UNIT-006: classifying the answer of the AI service.
     */
    public function test_rate_limited_response_without_reset_time_is_a_notice_that_says_later(): void {
        $response = handler::classify_response(403, 0, json_encode(['detail' => 'rate_limit_exceeded']));

        $this->assertSame([
            'type' => 'notice',
            'message' => get_string('error_ratelimit_exceeded_later', 'local_dttutor'),
        ], $response);
        $this->assertDebuggingCalled('[local_dttutor] AI_API_RATE_LIMITED {"reset_at":0}');
    }

    /**
     * MDL-E2E-018: a refused licence reaches the user as such, with a code to title it.
     */
    public function test_refused_licence_is_an_error_with_its_message_and_code(): void {
        $this->resetAfterTest();
        $body = json_encode(['detail' => 'license_not_allowed']);

        $response = handler::classify_response(403, 0, $body);

        $this->assertSame([
            'type' => 'error',
            'error' => get_string('error_license_not_allowed', 'local_dttutor'),
            'code' => 'license_not_allowed',
        ], $response);
        $this->assertDebuggingCalled('[local_dttutor] AI_API_REFUSED {"detail":"license_not_allowed"}');
    }

    /**
     * MDL-E2E-018: credits run out reach the user as such, with a code to title them.
     */
    public function test_credits_run_out_are_an_error_with_their_message_and_code(): void {
        $this->resetAfterTest();

        $response = handler::classify_response(403, 0, json_encode(['detail' => 'tokens_not_sufficient']));

        $this->assertSame('tokens_not_sufficient', $response['code']);
        $this->assertSame(get_string('error_insufficient_tokens', 'local_dttutor'), $response['error']);
        $this->assertDebuggingCalled('[local_dttutor] AI_API_REFUSED {"detail":"tokens_not_sufficient"}');
    }

    /**
     * MDL-E2E-018: a site without a licence is told so instead of getting a generic error.
     */
    public function test_a_site_without_a_licence_is_told_so(): void {
        foreach (['invalidlicensekey', 'instance_disabled', 'licensekey_missing'] as $errorcode) {
            $response = handler::unavailable_response(new provider_exception($errorcode));

            $this->assertSame([
                'type' => 'error',
                'error' => get_string('error_license_missing', 'local_dttutor'),
                'code' => 'license_missing',
            ], $response, $errorcode);
        }
    }

    /**
     * MDL-E2E-017: a provider that cannot be built for another reason stays a generic error.
     */
    public function test_a_provider_unavailable_for_another_reason_is_a_generic_error(): void {
        $response = handler::unavailable_response(new \RuntimeException('connection refused'));

        $this->assertSame([
            'type' => 'error',
            'error' => get_string('error_unexpected', 'local_dttutor'),
            'code' => 'provider_unavailable',
        ], $response);
    }

    /**
     * MDL-UNIT-006: classifying the answer of the AI service.
     */
    public function test_forbidden_response_with_another_detail_is_a_generic_error(): void {
        $body = json_encode(['detail' => 'license_invalid']);

        $response = handler::classify_response(403, 0, $body);

        $this->assertSame(['type' => 'error', 'error' => 'ai_api_error'], $response);
        $this->assertDebuggingCalled(
            '[local_dttutor] AI_API_ERROR {"http_code":403,"curl_errno":0,"body_length":' . strlen($body) . '}'
        );
    }

    /**
     * MDL-UNIT-006: classifying the answer of the AI service.
     */
    public function test_forbidden_response_with_malformed_json_is_a_generic_error(): void {
        $response = handler::classify_response(403, 0, '{"detail": "rate_limit_exceeded"');

        $this->assertSame(['type' => 'error', 'error' => 'ai_api_error'], $response);
        $this->assertDebuggingCalled('[local_dttutor] AI_API_ERROR {"http_code":403,"curl_errno":0,"body_length":32}');
    }

    /**
     * MDL-UNIT-006: classifying the answer of the AI service.
     */
    public function test_server_error_is_a_generic_error(): void {
        $response = handler::classify_response(500, 0, 'Internal Server Error');

        $this->assertSame(['type' => 'error', 'error' => 'ai_api_error'], $response);
        $this->assertDebuggingCalled('[local_dttutor] AI_API_ERROR {"http_code":500,"curl_errno":0,"body_length":21}');
    }

    /**
     * MDL-UNIT-006: classifying the answer of the AI service.
     */
    public function test_ok_status_with_an_empty_body_is_a_generic_error(): void {
        $response = handler::classify_response(200, 0, '');

        $this->assertSame(['type' => 'error', 'error' => 'ai_api_error'], $response);
        $this->assertDebuggingCalled('[local_dttutor] AI_API_ERROR {"http_code":200,"curl_errno":0,"body_length":0}');
    }

    /**
     * MDL-UNIT-006: classifying the answer of the AI service.
     */
    public function test_transport_failure_is_a_generic_error(): void {
        $response = handler::classify_response(0, CURLE_OPERATION_TIMEDOUT, '');

        $this->assertSame(['type' => 'error', 'error' => 'ai_api_error'], $response);
        $this->assertDebuggingCalled('[local_dttutor] AI_API_ERROR {"http_code":0,"curl_errno":28,"body_length":0}');
    }

    /**
     * MDL-UNIT-008: extracting the text of the answer of the model.
     */
    public function test_sse_body_is_concatenated_into_text(): void {
        $body = "data: {\"choices\":[{\"delta\":{\"content\":\"Hel\"}}]}\n\n"
            . "data: {\"choices\":[{\"delta\":{\"content\":\"lo\"}}]}\n\n"
            . "data: [DONE]\n\n";

        $response = handler::classify_response(200, 0, $body);

        $this->assertSame(['type' => 'text', 'content' => 'Hello'], $response);
        $this->assertDebuggingCalled('[local_dttutor] AI_API_RESPONSE_TEXT {"length":5,"estimated_completion_tokens":1}');
    }

    /**
     * MDL-UNIT-008: extracting the text of the answer of the model.
     */
    public function test_sse_frames_after_done_and_non_json_frames_are_ignored(): void {
        $body = "data: {\"choices\":[{\"delta\":{\"role\":\"assistant\"}}]}\n\n"
            . "data: not json\n\n"
            . ": keep-alive\n\n"
            . "data: {\"choices\":[{\"delta\":{\"content\":\"Hi\"}}]}\n\n"
            . "data: [DONE]\n\n"
            . "data: {\"choices\":[{\"delta\":{\"content\":\"late\"}}]}\n\n";

        $response = handler::classify_response(200, 0, $body);

        $this->assertSame(['type' => 'text', 'content' => 'Hi'], $response);
        $this->assertDebuggingCalled('[local_dttutor] AI_API_RESPONSE_TEXT {"length":2,"estimated_completion_tokens":0}');
    }

    /**
     * MDL-UNIT-008: extracting the text of the answer of the model.
     */
    public function test_ok_body_without_content_deltas_is_empty_text_and_logs_response_empty(): void {
        $body = "data: {\"choices\":[{\"delta\":{}}]}\n\ndata: [DONE]\n\n";

        $response = handler::classify_response(200, 0, $body);

        $this->assertSame(['type' => 'text', 'content' => ''], $response);
        $this->assertDebuggingCalledCount(2, [
            '[local_dttutor] AI_API_RESPONSE_EMPTY {"http_code":200,"body_length":' . strlen($body) . '}',
            '[local_dttutor] AI_API_RESPONSE_TEXT {"length":0,"estimated_completion_tokens":0}',
        ]);
    }

    /**
     * Forward one fragment of the answer and report what left and what it carried.
     *
     * @param string $chunk
     * @param string $pending
     * @return array{0: string, 1: string} The text carried and what was written out.
     */
    private function forward(string $chunk, string &$pending): array {
        // The handler flushes as it writes, which would empty a single buffer: the inner one is
        // the one it flushes, and the outer one is what this test ends up reading.
        ob_start();
        ob_start();
        $text = handler::stream_chunk($chunk, $pending);
        ob_end_flush();

        return [$text, (string)ob_get_clean()];
    }

    /**
     * MDL-E2E-021: each fragment of the answer leaves as it arrives.
     */
    public function test_each_fragment_leaves_as_it_arrives(): void {
        $pending = '';

        [$text, $written] = $this->forward('data: {"choices":[{"delta":{"content":"Hel"}}]}' . "\n", $pending);

        $this->assertSame('Hel', $text);
        $this->assertStringContainsString('event: token', $written);
        $this->assertStringContainsString('Hel', $written);
    }

    /**
     * MDL-E2E-021: a line cut in two waits for the rest before anything leaves.
     */
    public function test_a_line_cut_in_two_waits_for_the_rest(): void {
        $pending = '';

        [$text, $written] = $this->forward('data: {"choices":[{"delta":{"content":"lo wo', $pending);
        $this->assertSame('', $text);
        $this->assertSame('', $written);

        [$text, $written] = $this->forward('rld"}}]}' . "\n", $pending);
        $this->assertSame('lo world', $text);
        $this->assertStringContainsString('event: token', $written);
    }

    /**
     * MDL-E2E-021: the end of the answer stops the forwarding.
     */
    public function test_the_end_of_the_answer_stops_the_forwarding(): void {
        $pending = '';

        [$text, $written] = $this->forward(
            'data: {"choices":[{"delta":{"content":"done"}}]}' . "\n" . 'data: [DONE]' . "\n",
            $pending
        );

        $this->assertSame('done', $text);
        $this->assertSame(1, substr_count($written, 'event: token'));
        $this->assertSame('', $pending);
    }

    /**
     * MDL-E2E-021: fragments that carry no text of the answer write nothing out.
     */
    public function test_fragments_without_text_write_nothing(): void {
        $pending = '';

        [$text, $written] = $this->forward(": keep-alive\n" . 'data: {"choices":[{"delta":{}}]}' . "\n", $pending);

        $this->assertSame('', $text);
        $this->assertSame('', $written);
    }
}
