<?php
/**
 * Realtime Register api client for php - api version 2.18.0.
 *
 * Generated from the api's OpenAPI document; a change made here is lost when it is generated again.
 */

namespace RealtimeRegister;

/**
 * One condition of a listing's `filter`.
 *
 * A listing filters with query parameters of its own: `field=value` for equality and
 * `field:operator=value` for the other operators, as many as the caller likes, the same key
 * repeated included - the api ANDs them. The listing's `$filter` is a list of these
 * conditions. Each is made by a field handle: every listing with documented fields has a
 * generated `<Thing>Filter` (`\RealtimeRegister\Model\DomainFilter` for listDomains) with one typed
 * handle per field, and its field($name) is a text handle for a name only known as text.
 *
 * A condition fits the one listing whose filter made it: phpstan reads that off `Filter<L>`,
 * and the listing refuses another listing's condition with an \InvalidArgumentException.
 *
 *     $client->domains->listDomains(filter: [
 *         DomainFilter::domainName()->notLike('a%'),
 *         DomainFilter::domainName()->notLike('b%'),
 *         DomainFilter::expiryDate()->lt(new \DateTimeImmutable('2027-01-01T00:00:00Z')),
 *     ]);
 *
 * A handle has one method per operator its type allows:
 *
 * | handle       | operators                                                             |
 * | ------------ | --------------------------------------------------------------------- |
 * | TextField    | eq ne like notLike gt lt gte lte isIn notIn isNull notNull              |
 * | NumberField  | eq ne gt lt gte lte isIn notIn isNull notNull                           |
 * | TimeField    | eq gt lt gte lte isNull notNull                                         |
 * | BooleanField | eq ne isNull notNull                                                    |
 * | EnumField    | eq ne like notLike isIn notIn isNull notNull (like/notLike: a pattern)  |
 *
 * A condition the api could not read as asked is refused when it is built, with an
 * \InvalidArgumentException: a field name that is not ASCII letters, an empty isIn/notIn,
 * or a value of one that contains a comma (the api splits the joined value on commas).
 *
 * Immutable. The listing reads getKey() and getValue(); a caller needs nothing else.
 *
 * @template L of object the listing, its generated filter
 */
final class Filter implements \JsonSerializable, \Stringable
{
    /** The operators the api reads after the colon of a filter key; `eq` is sent without one. */
    private const OPERATORS = ['eq', 'ne', 'like', 'not_like', 'gt', 'lt', 'gte', 'lte', 'in', 'not_in', 'null', 'not_null'];

    private function __construct(
        private readonly string $key,
        private readonly string $value,
        private readonly string $listing,
    ) {
    }

    /**
     * A condition on $field. The field handles call this; prefer them.
     *
     * @internal
     * @template T of object
     * @param class-string<T> $listing
     * @return self<T>
     * @throws \InvalidArgumentException on a field name or operator the api cannot read
     */
    public static function condition(string $listing, string $field, string $operator, string $value): self
    {
        if (preg_match('/^[a-zA-Z]+$/D', $field) !== 1) {
            throw new \InvalidArgumentException('a filter field name is ASCII letters only: ' . json_encode($field));
        }
        if (!in_array($operator, self::OPERATORS, true)) {
            throw new \InvalidArgumentException('not a filter operator: ' . json_encode($operator));
        }
        return new self($operator === 'eq' ? $field : $field . ':' . $operator, $value, $listing);
    }

    /** The query parameter name: `field` for `eq`, `field:operator` otherwise. */
    public function getKey(): string
    {
        return $this->key;
    }

    /** The value, formatted for the wire. */
    public function getValue(): string
    {
        return $this->value;
    }

    public function __toString(): string
    {
        return $this->key . '=' . $this->value;
    }

    /** @return array{key: string, value: string} */
    public function jsonSerialize(): array
    {
        return ['key' => $this->key, 'value' => $this->value];
    }

    /**
     * Adds $conditions to a request's query parameters, one pair each in the order given:
     * a key that repeats becomes a list, which the query builder sends as a repeated
     * parameter.
     *
     * @internal the generated listings call this
     * @param array<string, mixed>  $query
     * @param iterable<Filter<object>>|null $conditions
     * @param class-string $listing the generated filter of the listing asking
     * @return array<string, mixed>
     * @throws \InvalidArgumentException when an element is not a condition of that listing
     */
    public static function addToQuery(array $query, ?iterable $conditions, string $listing): array
    {
        foreach ($conditions ?? [] as $condition) {
            if (!$condition instanceof self || $condition->listing !== $listing) {
                throw new \InvalidArgumentException(
                    'this listing filters with the conditions of ' . $listing . ', not '
                    . ($condition instanceof self ? $condition->listing : get_debug_type($condition))
                );
            }
            if (!array_key_exists($condition->key, $query)) {
                $query[$condition->key] = [$condition->value];
            } else {
                $present = $query[$condition->key];
                $query[$condition->key] = array_merge(is_array($present) ? $present : [$present], [$condition->value]);
            }
        }
        return $query;
    }
}
