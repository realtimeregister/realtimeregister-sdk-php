<?php
/**
 * Realtime Register api client for php - api version 2.18.0.
 *
 * Generated from the api's OpenAPI document; a change made here is lost when it is generated again.
 */

namespace RealtimeRegister;

/**
 * What an operation's `*WithHttpInfo` variant returns: the decoded body, typed per operation
 * through the template parameter (`ApiResponse<\RealtimeRegister\Model\DomainsList>`), next to
 * the status code and the headers the api answered with. The body is null for an operation
 * without one, and for a status the spec declares without one, which T then says.
 *
 * @template T
 */
final class ApiResponse
{
    /**
     * @param T                       $data
     * @param array<string, string[]> $headers guzzle's shape: name => list of values
     */
    public function __construct(
        private readonly mixed $data,
        private readonly int $statusCode,
        private readonly array $headers,
    ) {
    }

    /**
     * The decoded response body.
     *
     * @return T
     */
    public function getData(): mixed
    {
        return $this->data;
    }

    /** The http status the api answered with. */
    public function getStatusCode(): int
    {
        return $this->statusCode;
    }

    /**
     * The response headers, each name with the list of its values.
     *
     * @return array<string, string[]>
     */
    public function getHeaders(): array
    {
        return $this->headers;
    }

    /**
     * The first value of the header $name, its name matched in any case; null when the
     * response carried none.
     */
    public function getHeader(string $name): ?string
    {
        foreach ($this->headers as $key => $values) {
            if (strcasecmp((string) $key, $name) === 0) {
                $value = is_array($values) ? reset($values) : $values;
                return $value === false ? null : (string) $value;
            }
        }
        return null;
    }
}
