<?php
/**
 * Realtime Register api client for php - api version 2.18.1.
 *
 * Generated from the api's OpenAPI document; a change made here is lost when it is generated again.
 */

namespace RealtimeRegister\Filter;

use RealtimeRegister\Filter;

/**
 * The handle of a text field, and of a generated filter's field($name): compared as a string, `like`
 * patterns use `%` as the wildcard. A value goes as given; an int, float, bool or
 * \DateTimeInterface passed to field($name) is formatted the way the typed handles
 * format it.
 *
 * @template L of object the listing, its generated filter
 * @extends FieldHandle<L>
 */
final class TextField extends FieldHandle
{
    /** @return Filter<L> */
    public function eq(string|int|float|bool|\DateTimeInterface $value): Filter
    {
        return $this->make('eq', $value);
    }

    /** @return Filter<L> */
    public function ne(string|int|float|bool|\DateTimeInterface $value): Filter
    {
        return $this->make('ne', $value);
    }

    /** @return Filter<L> */
    public function like(string $pattern): Filter
    {
        return $this->make('like', $pattern);
    }

    /** @return Filter<L> */
    public function notLike(string $pattern): Filter
    {
        return $this->make('not_like', $pattern);
    }

    /** @return Filter<L> */
    public function gt(string|int|float|bool|\DateTimeInterface $value): Filter
    {
        return $this->make('gt', $value);
    }

    /** @return Filter<L> */
    public function lt(string|int|float|bool|\DateTimeInterface $value): Filter
    {
        return $this->make('lt', $value);
    }

    /** @return Filter<L> */
    public function gte(string|int|float|bool|\DateTimeInterface $value): Filter
    {
        return $this->make('gte', $value);
    }

    /** @return Filter<L> */
    public function lte(string|int|float|bool|\DateTimeInterface $value): Filter
    {
        return $this->make('lte', $value);
    }

    /**
     * One of $values, sent as one comma-separated value.
     *
     * @param iterable<string|int|float|bool|\DateTimeInterface> $values
     * @return Filter<L>
     */
    public function isIn(iterable $values): Filter
    {
        return $this->makeAll('in', $values);
    }

    /**
     * None of $values, sent as one comma-separated value.
     *
     * @param iterable<string|int|float|bool|\DateTimeInterface> $values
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
            is_bool($value) => $value ? 'true' : 'false',
            is_int($value), is_float($value) => self::formatNumber($value),
            $value instanceof \DateTimeInterface => self::formatTime($value),
            default => throw new \InvalidArgumentException('not a filter value: ' . get_debug_type($value)),
        };
    }
}
