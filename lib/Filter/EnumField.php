<?php
/**
 * Realtime Register api client for php - api version 2.18.1.
 *
 * Generated from the api's OpenAPI document; a change made here is lost when it is generated again.
 */

namespace RealtimeRegister\Filter;

use RealtimeRegister\Filter;

/**
 * The handle of an enum field: a value goes as its wire value - a case of the generated
 * enum (`\RealtimeRegister\Model\DomainStatus::OK`), or the value as text. `like` and
 * `notLike` take a pattern string rather than a member, the way the api compares an enum
 * as text there.
 *
 * @template L of object the listing, its generated filter
 * @extends FieldHandle<L>
 */
final class EnumField extends FieldHandle
{
    /** @return Filter<L> */
    public function eq(string|\BackedEnum $value): Filter
    {
        return $this->make('eq', $value);
    }

    /** @return Filter<L> */
    public function ne(string|\BackedEnum $value): Filter
    {
        return $this->make('ne', $value);
    }

    /** @return Filter<L> */
    public function like(string $pattern): Filter
    {
        return Filter::condition($this->listing, $this->getField(), 'like', $pattern);
    }

    /** @return Filter<L> */
    public function notLike(string $pattern): Filter
    {
        return Filter::condition($this->listing, $this->getField(), 'not_like', $pattern);
    }

    /**
     * One of $values, sent as one comma-separated value.
     *
     * @param iterable<string|\BackedEnum> $values
     * @return Filter<L>
     */
    public function isIn(iterable $values): Filter
    {
        return $this->makeAll('in', $values);
    }

    /**
     * None of $values, sent as one comma-separated value.
     *
     * @param iterable<string|\BackedEnum> $values
     * @return Filter<L>
     */
    public function notIn(iterable $values): Filter
    {
        return $this->makeAll('not_in', $values);
    }

    protected function format(mixed $value): string
    {
        return match (true) {
            is_string($value) => $value,
            $value instanceof \BackedEnum && $value->name === 'UNRECOGNIZED' => throw new \InvalidArgumentException(
                $value::class . '::UNRECOGNIZED is the case an enum value this client does not know is read as, no value to filter on'
            ),
            $value instanceof \BackedEnum => (string) $value->value,
            default => throw new \InvalidArgumentException('an enum filter value is a string, not ' . get_debug_type($value)),
        };
    }
}
