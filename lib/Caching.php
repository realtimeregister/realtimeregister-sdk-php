<?php
/**
 * Realtime Register api client for php - api version 2.18.1.
 *
 * Generated from the api's OpenAPI document; a change made here is lost when it is generated again.
 */

namespace RealtimeRegister;

/**
 * The cache keys of the `*Cached` methods.
 *
 * A key names the base url, the client's customer handle, the operation and its arguments, so
 * one cache shared by several clients keeps one environment's and one customer's answers apart
 * from another's. Note what that is and is not: the customer handle is an identifier, not a
 * secret, so the key is derivable by anyone who knows it, and every api key of one customer
 * shares its entries. It separates tenants in a store you control; it is not a boundary against
 * a party who can already read that store.
 *
 * @internal
 */
final class Caching
{
    /**
     * `realtimeregister.` and a digest of the base url, the customer, the operation and its
     * arguments, serialized as one list: the characters and the length every PSR-16 cache
     * accepts. Each argument keeps its own place in that list, so `|` or any other text inside
     * one never runs into the next, and an absent argument is not an empty one.
     */
    public static function cacheKey(string $server, ?string $customer, string $operation, mixed ...$arguments): string
    {
        return 'realtimeregister.' . sha1(serialize([$server, $customer, $operation, $arguments]));
    }
}
