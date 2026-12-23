<?php
/**
 * Realtime Register api client for php - api version 2.18.1.
 *
 * Generated from the api's OpenAPI document; a change made here is lost when it is generated again.
 */

namespace RealtimeRegister;

/**
 * A listing's `$order` value only known as text: the field name, `-` before it for descending.
 * A listing's `<Thing>Order` enum holds the values it documents.
 */
final class OrderText
{
    public function __construct(public readonly string $value)
    {
    }

    /**
     * Adds $order to a request's query parameters, the values joined with commas.
     *
     * @internal the generated listings call this
     * @param array<string, mixed>  $query
     * @param iterable<\BackedEnum|OrderText>|null $order
     * @param class-string<\BackedEnum> $listing the `<Thing>Order` of the listing asking
     * @return array<string, mixed>
     * @throws \InvalidArgumentException when an element is neither that enum nor an OrderText
     */
    public static function addToQuery(array $query, ?iterable $order, string $listing): array
    {
        $values = [];
        foreach ($order ?? [] as $sort) {
            if (!$sort instanceof $listing && !$sort instanceof self) {
                throw new \InvalidArgumentException(
                    'this listing orders with ' . $listing . ' or an OrderText, not ' . get_debug_type($sort)
                );
            }
            $values[] = $sort->value;
        }
        if ($values !== []) {
            $query['order'] = implode(',', $values);
        }
        return $query;
    }
}
