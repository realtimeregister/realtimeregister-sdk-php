<?php
/**
 * Realtime Register api client for php - api version 2.18.0.
 *
 * Generated from the api's OpenAPI document; a change made here is lost when it is generated again.
 */

namespace RealtimeRegister;

/**
 * What IsProxy answers for one domain name.
 */
final class IsProxyDomain
{
    public const STATUS_ERROR = 'error';
    public const STATUS_AVAILABLE = 'available';
    public const STATUS_NOT_AVAILABLE = 'not available';
    public const STATUS_INVALID_DOMAIN = 'invalid domain';

    /**
     * @param array<string, string> $extras what a function added: `type`, `price` and `currency`
     *     with `premium`, `reason` with `reason`
     */
    public function __construct(
        private readonly string $domain,
        private readonly string $status,
        private readonly array $extras = [],
    ) {
    }

    public function getDomain(): string
    {
        return $this->domain;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    /**
     * @return array<string, string>
     */
    public function getExtras(): array
    {
        return $this->extras;
    }

    public function isAvailable(): bool
    {
        return $this->status === self::STATUS_AVAILABLE;
    }

    public function isNotAvailable(): bool
    {
        return $this->status === self::STATUS_NOT_AVAILABLE;
    }

    public function isInvalid(): bool
    {
        return $this->status === self::STATUS_INVALID_DOMAIN;
    }

    public function isError(): bool
    {
        return $this->status === self::STATUS_ERROR;
    }
}
