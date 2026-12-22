<?php
/**
 * Realtime Register api client for php - api version 2.18.0.
 *
 * Generated from the api's OpenAPI document; a change made here is lost when it is generated again.
 */

namespace RealtimeRegister;

/**
 * What the plain method of a command that starts a process returns:
 * the decoded body, together with the two things the api says about the process next to
 * it, which a bare model would drop.
 *
 * - getProcessId(): the `X-Process-Id` header. It ties the notifications the api sends
 *   later, and GET /processes/{id}, to this call. Null when the response carried none or
 *   an unreadable one. The rule: the header
 *   name in any case, its first value, cut at the first comma, ASCII whitespace trimmed;
 *   then one or more ASCII digits and nothing else, within a signed 64-bit integer.
 *   Anything else is null - never an exception.
 * - isAsync(): true when the API answered 202: it accepted the command and a notification
 *   follows. False on 200/201, which does not promise that the process has completed:
 *   some commands answer 200 while their process still runs.
 * - getResult(): the decoded body, typed per operation through the template parameter
 *   (`ProcessResponse<\RealtimeRegister\Model\CreateDomainResponse>`). Null for a command
 *   without a body, and for a status the spec declares without one when another has one,
 *   which T then says.
 *
 * The `*WithHttpInfo` variants hand back the ApiResponse it is built from.
 *
 * @template T
 */
final class ProcessResponse
{
    /**
     * @param T $result
     */
    public function __construct(
        private readonly ?int $processId,
        private readonly bool $async,
        private readonly mixed $result,
    ) {
    }

    /**
     * Builds the holder from what a `*WithHttpInfo` variant returns.
     *
     * @internal the generated plain methods call this; consumers receive the result
     *
     * @template R
     * @param ApiResponse<R> $response
     * @return ProcessResponse<R>
     */
    public static function fromResponse(ApiResponse $response): self
    {
        return new self(self::processIdFrom($response->getHeaders()), $response->getStatusCode() === 202, $response->getData());
    }

    /**
     * The `X-Process-Id` header, parsed by the rule in the class comment; null when the
     * response carried none or an unreadable one. Shared with ApiException, which reads
     * the same header off a failure.
     *
     * @internal
     *
     * @param array<string, mixed>|null $headers guzzle's shape: name => list of values
     */
    public static function processIdFrom(?array $headers): ?int
    {
        foreach ($headers ?? [] as $name => $values) {
            if (strcasecmp((string) $name, 'X-Process-Id') !== 0) {
                continue;
            }
            $value = is_array($values) ? reset($values) : $values;
            if (is_int($value)) {
                $value = (string) $value;
            }
            if (!is_string($value)) {
                return null;
            }
            $value = trim(explode(',', $value, 2)[0], " \t\n\r\x0B\x0C");
            if (preg_match('/\A[0-9]+\z/', $value) !== 1) {
                return null;
            }
            // leading zeros are fine; beyond PHP_INT_MAX (int64) it is no id
            $digits = ltrim($value, '0');
            if (strlen($digits) > 19 || (strlen($digits) === 19 && strcmp($digits, (string) PHP_INT_MAX) > 0)) {
                return null;
            }
            return (int) $digits;
        }
        return null;
    }

    /**
     * The id of the process this call started, from the `X-Process-Id` header: what the
     * later notifications and GET /processes/{id} refer to. Null when the api sent none.
     */
    public function getProcessId(): ?int
    {
        return $this->processId;
    }

    /**
     * True when the API answered 202: it accepted the command and a notification follows.
     * False on 200/201 - not a promise that the process has completed, some commands
     * answer 200 while their process still runs.
     */
    public function isAsync(): bool
    {
        return $this->async;
    }

    /**
     * The decoded response body; null for a command without one, and for a status the spec
     * declares without one.
     *
     * @return T
     */
    public function getResult(): mixed
    {
        return $this->result;
    }
}
