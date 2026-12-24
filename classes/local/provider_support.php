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

namespace local_dttutor\local;

use aiprovider_datacurso\local\request_signer;
use aiprovider_datacurso\local\reset_time;
use aiprovider_datacurso\local\service_refusal;

/**
 * What the chat proxy takes from the AI provider and not every release for Moodle Workplace has.
 *
 * The signature of the requests, the words of the refusals and the wording of the moment to try again belong to the
 * provider. A release without them still answers the chat: the request travels unsigned, which the services accept from
 * a site that never registered a signing secret, and the refusals are told with the strings of this plugin.
 *
 * @package    local_dttutor
 * @copyright  2026 Datacurso
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class provider_support {
    /** @var int Furthest ahead, in seconds, that a reset time of the service is believed. */
    private const MAX_RESET_AHEAD = DAYSECS;

    /**
     * Header lines that sign a request, none when the installed provider does not sign.
     *
     * @param string $licensekey License key.
     * @param string $url Full URL that is called.
     * @param string $body Exact bytes of the body that is sent.
     * @param string $sub The user as it travels in the body (the pseudonym).
     * @param array $ratelimit Credit limit headers sent with the request.
     * @return string[]
     */
    public static function signature_headers(
        string $licensekey,
        string $url,
        string $body,
        string $sub,
        array $ratelimit
    ): array {
        if (!class_exists(request_signer::class)) {
            return [];
        }
        return request_signer::header_lines($licensekey, 'local_dttutor', 'POST', $url, $body, $sub, $ratelimit);
    }

    /**
     * A reset time of the service that can be trusted: a number between now and 24 hours ahead.
     *
     * @param mixed $value The `reset_at` value of the answer, as decoded.
     * @return int Unix time, or 0 when the value is missing or out of range.
     */
    public static function bounded_reset_at(mixed $value): int {
        if (class_exists(service_refusal::class)) {
            return service_refusal::bounded_reset_at($value);
        }
        if (!is_int($value) && !is_float($value)) {
            return 0;
        }
        $now = time();
        return ($value > $now && $value <= $now + self::MAX_RESET_AHEAD) ? (int) $value : 0;
    }

    /**
     * The moment to try again, as the user reads it.
     *
     * @param int $resetat Unix time of the moment.
     * @return string
     */
    public static function format_reset_time(int $resetat): string {
        if (class_exists(reset_time::class)) {
            return reset_time::format($resetat);
        }
        return userdate($resetat, get_string('strftimedatetime', 'langconfig'));
    }

    /**
     * The refusal the provider words for the user, or null when the answer is not one of them.
     *
     * They are the license over its site limit (429), the request counter that could not decide (503) and the signature
     * that was not accepted (401). Without the words of the provider only the counter has a message of its own here; the
     * other two are for the administrator and end as the generic error.
     *
     * @param int $httpcode HTTP status code.
     * @param string $buffer Raw response body.
     * @return array{reason: string, message: string}|null
     */
    public static function worded_refusal(int $httpcode, string $buffer): ?array {
        $detail = json_decode($buffer, true)['detail'] ?? null;
        if (!class_exists(service_refusal::class)) {
            if ($httpcode !== 503 || $detail !== 'request_limit_unavailable') {
                return null;
            }
            return ['reason' => $detail, 'message' => get_string('error_conversation_counter_unavailable', 'local_dttutor')];
        }

        $reason = null;
        if ($httpcode === 429 && $detail === service_refusal::REASON_SITE_LIMIT) {
            $reason = service_refusal::REASON_SITE_LIMIT;
        } else if ($httpcode === 401 && $detail === service_refusal::REASON_SIGNATURE) {
            $reason = service_refusal::REASON_SIGNATURE;
        } else if ($httpcode === 503 && service_refusal::is_limit_unavailable($buffer)) {
            $reason = service_refusal::REASON_UNAVAILABLE;
        }
        if ($reason === null) {
            return null;
        }
        return [
            'reason' => $reason,
            'message' => service_refusal::get_message($buffer, 0) ?? get_string($reason, 'aiprovider_datacurso'),
        ];
    }
}
