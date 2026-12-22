<?php
/**
 * Realtime Register api client for php - api version 2.18.0.
 *
 * Generated from the api's OpenAPI document; a change made here is lost when it is generated again.
 */

namespace RealtimeRegister;

use Psr\SimpleCache\CacheInterface;

/**
 * The cache a client keeps its `*Cached` answers in when it is given none: a map in the
 * client's memory, an entry dropped when it is read after its ttl. Unbounded on purpose: the
 * cached operations read reference data, a handful of keys per client. A PSR-16 cache of your
 * own goes to the client as `cache:`.
 */
final class InMemoryCache implements CacheInterface
{
    /** @var array<string, array{0: float|null, 1: mixed}> */
    private array $entries = [];

    public function get(string $key, mixed $default = null): mixed
    {
        if (!$this->has($key)) {
            return $default;
        }
        return $this->entries[$key][1];
    }

    public function set(string $key, mixed $value, null|int|\DateInterval $ttl = null): bool
    {
        if ($ttl instanceof \DateInterval) {
            $ttl = (new \DateTimeImmutable())->add($ttl)->getTimestamp() - time();
        }
        if ($ttl !== null && $ttl <= 0) {
            return $this->delete($key);
        }
        $this->entries[$key] = [$ttl === null ? null : microtime(true) + $ttl, $value];
        return true;
    }

    public function delete(string $key): bool
    {
        unset($this->entries[$key]);
        return true;
    }

    public function clear(): bool
    {
        $this->entries = [];
        return true;
    }

    /**
     * @param iterable<string> $keys
     * @return iterable<string, mixed>
     */
    public function getMultiple(iterable $keys, mixed $default = null): iterable
    {
        $values = [];
        foreach ($keys as $key) {
            $values[$key] = $this->get($key, $default);
        }
        return $values;
    }

    /**
     * @param iterable<string, mixed> $values
     */
    public function setMultiple(iterable $values, null|int|\DateInterval $ttl = null): bool
    {
        foreach ($values as $key => $value) {
            $this->set((string) $key, $value, $ttl);
        }
        return true;
    }

    /**
     * @param iterable<string> $keys
     */
    public function deleteMultiple(iterable $keys): bool
    {
        foreach ($keys as $key) {
            $this->delete($key);
        }
        return true;
    }

    public function has(string $key): bool
    {
        if (!isset($this->entries[$key])) {
            return false;
        }
        $expiresAt = $this->entries[$key][0];
        if ($expiresAt !== null && microtime(true) >= $expiresAt) {
            unset($this->entries[$key]);
            return false;
        }
        return true;
    }
}
