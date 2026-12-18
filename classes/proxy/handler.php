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
 * AI Chat Proxy — SSE streaming handler for dttutor.
 *
 * Performs a single chat completion call against the Datacurso AI proxy and
 * streams the answer to the browser. The model has no tools: it answers from
 * the pre-authorised course knowledge injected in the system message.
 *
 * @package    local_dttutor
 * @copyright  2026 Datacurso
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace local_dttutor\proxy;

use local_dttutor\httpclient\ai_client;
use local_dttutor\httpclient\client_factory;

/**
 * SSE streaming handler.
 */
class handler {
    /** @var array Refusals of the AI service, mapped to the message the user is given. */
    private const REFUSALS = [
        'license_not_allowed' => 'error_license_not_allowed',
        'tokens_not_sufficient' => 'error_insufficient_tokens',
    ];

    /**
     * Run a single streaming completion and relay it to the client.
     *
     * @param string $model    Model name.
     * @param array  $messages Conversation messages (system message first).
     * @param string $role     User role (already resolved), used for logging only.
     * @return string|null The final response text, or null on error.
     */
    public static function run(string $model, array $messages, string $role): ?string {
        \local_dttutor_log('RUN_START', ['model' => $model, 'role' => $role, 'user_message_count' => count($messages)]);

        echo ": thinking\n\n";
        self::flush();

        try {
            $response = self::call_ai_api_buffer($model, $messages);
        } catch (\Throwable $e) {
            // The provider could not even be built (no licence key, licence store unreachable).
            // The stream is already open, so the failure has to leave through it.
            \local_dttutor_log('AI_API_UNAVAILABLE', ['exception' => get_class($e)], true);
            \local_dttutor\event\service_failed::record('provider_unavailable');
            $response = self::unavailable_response($e);
        }

        if ($response['type'] === 'error') {
            // The client only dispatches frames that carry an explicit event name. The code lets it
            // title the message; the message itself is already in the language of the user.
            $data = ['error' => $response['error']];
            if (isset($response['code'])) {
                $data['code'] = $response['code'];
            }
            echo self::format_sse_event('error', $data);
            self::flush();
            return null;
        }

        // Friendly notice (e.g. rate limit reached): stream it as a normal assistant bubble.
        if ($response['type'] === 'notice') {
            self::stream_sse_content($response['message']);
            return $response['message'];
        }

        // The text already left as the model produced it; only the end of the answer is left to say.
        echo self::format_sse_event('done', []);
        self::flush();
        return $response['content'];
    }

    /**
     * The error to show when the client of the AI provider could not be built.
     *
     * A site without a licence is told so: retrying cannot help until an administrator configures
     * the provider. Any other cause stays a generic error.
     *
     * @param \Throwable $error Why the client could not be built.
     * @return array ['type' => 'error', 'error' => message, 'code' => code]
     */
    public static function unavailable_response(\Throwable $error): array {
        if (\local_dttutor\local\licence::is_missing($error)) {
            return [
                'type' => 'error',
                'error' => get_string('error_license_missing', 'local_dttutor'),
                'code' => 'license_missing',
            ];
        }
        return [
            'type' => 'error',
            'error' => get_string('error_unexpected', 'local_dttutor'),
            'code' => 'provider_unavailable',
        ];
    }

    /**
     * Describe an outgoing request for the log without any conversation content.
     *
     * Logging is metadata only (SEC-004): counts and lengths, never message text.
     *
     * @param  string $model    Model name.
     * @param  array  $messages Conversation messages.
     * @return array
     */
    public static function summarize_request_for_log(string $model, array $messages): array {
        $length = 0;
        foreach ($messages as $message) {
            if (isset($message['content']) && is_string($message['content'])) {
                $length += mb_strlen($message['content']);
            }
        }
        return [
            'model'          => $model,
            'messages_count' => count($messages),
            'content_length' => $length,
        ];
    }

    /**
     * Describe a model answer for the log without the answer itself.
     *
     * @param  string $text The answer text.
     * @return array
     */
    public static function summarize_response_for_log(string $text): array {
        $length = mb_strlen($text);
        return [
            'length'                      => $length,
            'estimated_completion_tokens' => (int)($length / 4),
        ];
    }

    /**
     * Build the chat completion payload sent to the AI proxy.
     *
     * The payload deliberately carries no tool definitions.
     *
     * @param  string $model    Model name.
     * @param  array  $messages Conversation messages.
     * @param  string $userid   Pseudonym of the requesting user, never the Moodle id.
     * @param  string $siteid   Anonymous site identifier, as reported by the AI client.
     * @return array
     */
    public static function build_payload(string $model, array $messages, string $userid, string $siteid): array {
        return [
            'model'          => $model,
            'messages'       => $messages,
            'stream'         => true,
            'max_tokens'     => 16384,
            'userid'         => $userid,
            'site_id'        => $siteid,
            'stream_options' => ['include_usage' => true],
        ];
    }

    /**
     * Call the AI API with streaming (buffered).
     *
     * Sends the request to the Datacurso AI proxy which holds the actual
     * API key server-side. The client's License-Key (configured in the AI provider)
     * is used for authentication.
     *
     * @param  string $model    Model name.
     * @param  array  $messages Conversation messages.
     * @return array            ['type'=>'text', ...], ['type'=>'notice', ...] or ['type'=>'error', ...]
     */
    private static function call_ai_api_buffer(string $model, array $messages): array {
        // The base URL, site id and rate limit come from the AI client port — no hardcoded URLs here.
        global $USER;

        $client  = client_factory::get();
        $baseurl = rtrim($client->get_base_url(), '/');
        $apiurl  = $baseurl . '/provider/chat/completions';

        // This call does not go through the AI provider's request(), so the pseudonym is set here.
        $payload = self::build_payload(
            $model,
            $messages,
            $client->pseudonymise_userid((int)$USER->id),
            $client->get_site_id()
        );

        \local_dttutor_log('AI_API_REQUEST', self::summarize_request_for_log($model, $messages));

        $body = json_encode($payload, JSON_UNESCAPED_UNICODE);
        $headers = self::build_signed_headers($client, $apiurl, $body, (string)$payload['userid']);

        $buffer = '';
        $pending = '';
        $streamed = '';

        $ch = curl_init($apiurl);
        curl_setopt_array($ch, [
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => $body,
            CURLOPT_HTTPHEADER     => $headers,
            CURLOPT_RETURNTRANSFER => false,
            CURLOPT_TIMEOUT        => 180,
            CURLOPT_CONNECTTIMEOUT => 10,
            CURLOPT_WRITEFUNCTION  => function ($ch, $data) use (&$buffer, &$pending, &$streamed) {
                $buffer .= $data;

                // Only a successful answer is forwarded as it arrives. Anything else is kept back
                // so that it can be classified once the request is over and told properly.
                if ((int)curl_getinfo($ch, CURLINFO_HTTP_CODE) === 200) {
                    $streamed .= self::stream_chunk($data, $pending);
                }

                return strlen($data);
            },
        ]);

        curl_exec($ch);
        $httpcode  = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlerrno = curl_errno($ch);
        curl_close($ch);

        if ((int)$httpcode === 200 && $streamed !== '') {
            \local_dttutor_log('AI_API_RESPONSE_TEXT', self::summarize_response_for_log($streamed));
            return ['type' => 'text', 'content' => $streamed];
        }

        return self::classify_response((int)$httpcode, $curlerrno, $buffer);
    }

    /**
     * Forward the complete lines of a fragment of the answer, and report the text they carried.
     *
     * The service writes the answer in pieces that do not respect line boundaries, so whatever is
     * left half written stays in $pending until the rest of it arrives.
     *
     * @param string $chunk Fragment just received.
     * @param string $pending Carries the half-written line between fragments.
     * @return string The text forwarded out of this fragment.
     */
    public static function stream_chunk(string $chunk, string &$pending): string {
        $pending .= $chunk;

        $text = '';
        while (($breakat = strpos($pending, "\n")) !== false) {
            $line = trim(substr($pending, 0, $breakat));
            $pending = substr($pending, $breakat + 1);

            if (!str_starts_with($line, 'data: ')) {
                continue;
            }

            $raw = trim(substr($line, 6));
            if ($raw === '[DONE]') {
                $pending = '';
                break;
            }

            $json = json_decode($raw, true);
            if (!$json) {
                continue;
            }

            $delta = $json['choices'][0]['delta']['content'] ?? null;
            if ($delta === null || $delta === '') {
                continue;
            }

            $text .= $delta;
            echo self::format_sse_event('token', ['t' => $delta]);
            self::flush();
        }

        return $text;
    }

    /**
     * Build the HTTP header lines sent with the chat completion request.
     *
     * @param  ai_client $client The AI client port providing the license key and rate limit.
     * @return string[] "Name: value" lines, in the order they are sent.
     */
    public static function build_request_headers(ai_client $client): array {
        $licensekey = $client->get_license_key();

        $headers = [
            'Content-Type: application/json',
        ];
        if ($licensekey !== '') {
            $headers[] = 'License-Key: ' . $licensekey;
        }
        // Declare the real service so the AI service applies the per-plugin rate limit for
        // dttutor (the path /provider/chat/completions would otherwise resolve to the
        // provider itself), and forward the configured limit/window for local_dttutor.
        $headers[] = 'X-Service-Id: local_dttutor';
        foreach ($client->get_rate_limit_headers() as $rlheader) {
            $headers[] = $rlheader;
        }

        return $headers;
    }

    /**
     * Headers of the streaming request, signed by the provider like any other request of its services.
     *
     * The token covers the exact bytes of the body that is sent, the path of the URL and this plugin as component; the
     * request id is always sent, and the plugin identity headers agree with the token.
     *
     * @param  ai_client $client  AI client port.
     * @param  string    $url     Full URL that is called.
     * @param  string    $body    Exact bytes of the body that is sent.
     * @param  string    $sub     The user as it travels in the body (the pseudonym).
     * @return string[]           Header lines.
     */
    public static function build_signed_headers(ai_client $client, string $url, string $body, string $sub): array {
        return array_merge(
            self::build_request_headers($client),
            \aiprovider_datacurso\local\request_signer::header_lines(
                $client->get_license_key(),
                'local_dttutor',
                'POST',
                $url,
                $body,
                $sub,
                $client->get_rate_limit_headers()
            )
        );
    }

    /**
     * Tell the user about a 429 of the request limit of the AI service.
     *
     * @param  string $buffer Raw response body.
     * @return array|null     A notice, or null when the body is not a request limit refusal.
     */
    private static function classify_request_limit(string $buffer): ?array {
        $body = json_decode($buffer, true);
        $detail = is_array($body) ? (string)($body['detail'] ?? '') : '';

        if ($detail === 'request_limit_exceeded') {
            $rawresetat = $body['reset_at'] ?? 0;
            $resetat = \aiprovider_datacurso\local\service_refusal::bounded_reset_at($rawresetat);
            $retryat = '';
            if ($resetat > 0) {
                $retryat = userdate($resetat, get_string('strftimedatetime', 'langconfig'));
            }
            \local_dttutor_log('AI_API_RATE_LIMITED', ['reset_at' => $resetat], true);
            return ['type' => 'notice', 'message' => get_string('error_ratelimit_exceeded', 'local_dttutor', $retryat)];
        }

        if ($detail === 'request_in_progress') {
            \local_dttutor_log('AI_API_REQUEST_IN_PROGRESS', [], true);
            return ['type' => 'notice', 'message' => get_string('error_request_in_progress', 'local_dttutor')];
        }

        return null;
    }

    /**
     * Tell the user about the refusals of the request limit that the AI Provider words for the user.
     *
     * They are the license over its site limit (429), the request counter that could not decide (503) and the signature
     * that was not accepted (401). The text is the one of the answer, or the string of the provider when the answer has
     * none, so it is shown in the language of the user.
     *
     * @param  int    $httpcode HTTP status code.
     * @param  string $buffer   Raw response body.
     * @return array|null       A notice, or null when the answer is not one of these refusals.
     */
    private static function classify_provider_worded_refusal(int $httpcode, string $buffer): ?array {
        $refusal = \aiprovider_datacurso\local\service_refusal::class;
        $detail = json_decode($buffer, true)['detail'] ?? null;
        $reason = null;
        if ($httpcode === 429 && $detail === $refusal::REASON_SITE_LIMIT) {
            $reason = $refusal::REASON_SITE_LIMIT;
        } else if ($httpcode === 401 && $detail === $refusal::REASON_SIGNATURE) {
            $reason = $refusal::REASON_SIGNATURE;
        } else if ($httpcode === 503 && $refusal::is_limit_unavailable($buffer)) {
            $reason = $refusal::REASON_UNAVAILABLE;
        }
        if ($reason === null) {
            return null;
        }

        \local_dttutor_log('AI_API_REQUEST_REFUSED', ['reason' => $reason], true);
        $message = $refusal::get_message($buffer, 0) ?? get_string($reason, 'aiprovider_datacurso');
        return ['type' => 'notice', 'message' => $message];
    }

    /**
     * Turn the raw outcome of the chat completion request into the handler response.
     *
     * Logs the same metadata-only events as before the extraction: AI_API_RATE_LIMITED,
     * AI_API_ERROR, AI_API_RESPONSE_EMPTY and AI_API_RESPONSE_TEXT.
     *
     * @param  int    $httpcode  HTTP status code (0 when the transport failed).
     * @param  int    $curlerrno cURL error number (0 on success).
     * @param  string $buffer    Raw response body.
     * @return array            ['type'=>'text', ...], ['type'=>'notice', ...] or ['type'=>'error', ...]
     */
    public static function classify_response(int $httpcode, int $curlerrno, string $buffer): array {
        // Rate limit reached: show the student a clear, friendly message (not a generic error).
        if ($httpcode === 403) {
            $err = json_decode($buffer, true);
            $detail = is_array($err) ? (string)($err['detail'] ?? '') : '';

            if ($detail === 'rate_limit_exceeded') {
                $rawresetat = $err['reset_at'] ?? 0;
                $resetat = \aiprovider_datacurso\local\service_refusal::bounded_reset_at($rawresetat);
                $retryat = $resetat > 0
                    ? userdate($resetat, get_string('strftimedatetime', 'langconfig'))
                    : '';
                $message = get_string('error_ratelimit_exceeded', 'local_dttutor', $retryat);
                \local_dttutor_log('AI_API_RATE_LIMITED', ['reset_at' => $resetat], true);
                return ['type' => 'notice', 'message' => $message];
            }

            // A refusal the administrator can act on: say which one it is instead of a generic error.
            if (isset(self::REFUSALS[$detail])) {
                \local_dttutor_log('AI_API_REFUSED', ['detail' => $detail], true);
                \local_dttutor\event\service_failed::record($detail);
                return [
                    'type' => 'error',
                    'error' => get_string(self::REFUSALS[$detail], 'local_dttutor'),
                    'code' => $detail,
                ];
            }
        }

        if ($httpcode === 429) {
            $refusal = self::classify_request_limit($buffer);
            if ($refusal !== null) {
                return $refusal;
            }
        }

        $refusal = self::classify_provider_worded_refusal($httpcode, $buffer);
        if ($refusal !== null) {
            return $refusal;
        }

        if ($httpcode !== 200 || empty($buffer)) {
            \local_dttutor_log('AI_API_ERROR', [
                'http_code' => $httpcode,
                'curl_errno' => $curlerrno,
                'body_length' => strlen($buffer),
            ], true);
            \local_dttutor\event\service_failed::record($curlerrno !== 0 ? 'transport' : 'http_' . $httpcode);
            return ['type' => 'error', 'error' => 'ai_api_error'];
        }

        $textbuf = self::parse_sse_buffer($buffer);

        if (empty($textbuf) && !empty($buffer)) {
            \local_dttutor_log('AI_API_RESPONSE_EMPTY', ['http_code' => $httpcode, 'body_length' => strlen($buffer)], true);
        }

        \local_dttutor_log('AI_API_RESPONSE_TEXT', self::summarize_response_for_log($textbuf));

        return ['type' => 'text', 'content' => $textbuf];
    }

    /**
     * Concatenate the content deltas of a buffered OpenAI-style SSE body.
     *
     * Only "data:" lines are read; frames that are not JSON are skipped and parsing stops
     * at the "[DONE]" sentinel.
     *
     * @param  string $buffer Raw SSE body.
     * @return string The answer text (empty when no delta carried content).
     */
    private static function parse_sse_buffer(string $buffer): string {
        $textbuf = '';
        $lines = explode("\n", $buffer);
        foreach ($lines as $line) {
            $line = trim($line);
            if (!str_starts_with($line, 'data: ')) {
                continue;
            }
            $raw = trim(substr($line, 6));
            if ($raw === '[DONE]') {
                break;
            }
            $json = json_decode($raw, true);
            if (!$json) {
                continue;
            }
            $delta = $json['choices'][0]['delta'] ?? [];
            if (isset($delta['content']) && $delta['content'] !== null) {
                $textbuf .= $delta['content'];
            }
        }

        return $textbuf;
    }

    /**
     * Build one Server-Sent Events frame.
     *
     * Every frame carries an explicit "event:" line because the browser client ignores
     * frames without one (token, done and error are dispatched).
     *
     * @param  string $event The event name.
     * @param  array  $data  The payload, serialised as a JSON object ({} when empty).
     * @return string The frame, terminated by the blank line that ends an SSE event.
     */
    public static function format_sse_event(string $event, array $data): string {
        return "event: {$event}\ndata: " . json_encode((object)$data, JSON_UNESCAPED_UNICODE) . "\n\n";
    }

    /**
     * Stream text content to the client as SSE events.
     *
     * Emits 'token' events with {"t":"..."} and a 'done' event when complete.
     * Matches the existing Python backend SSE format for backward compatibility.
     *
     * @param string $content The text to stream.
     */
    private static function stream_sse_content(string $content): void {
        if (empty($content)) {
            echo self::format_sse_event('done', []);
            self::flush();
            return;
        }

        echo self::format_sse_event('token', ['t' => $content]);
        self::flush();

        echo self::format_sse_event('done', []);
        self::flush();
    }

    /**
     * Flush output buffers so the SSE frame reaches the client immediately.
     */
    private static function flush(): void {
        if (ob_get_level()) {
            ob_flush();
        }
        flush();
    }
}
