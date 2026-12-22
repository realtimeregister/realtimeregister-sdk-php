<?php
/**
 * Realtime Register api client for php - api version 2.18.0.
 *
 * Generated from the api's OpenAPI document; a change made here is lost when it is generated again.
 */

namespace RealtimeRegister\Filter;

use RealtimeRegister\Filter;

/**
 * The handle of a number field: a value goes as its decimal text.
 *
 * @template L of object the listing, its generated filter
 * @extends FieldHandle<L>
 */
final class NumberField extends FieldHandle
{
    /** @return Filter<L> */
    public function eq(int|float $value): Filter
    {
        return $this->make('eq', $value);
    }

    /** @return Filter<L> */
    public function ne(int|float $value): Filter
    {
        return $this->make('ne', $value);
    }

    /** @return Filter<L> */
    public function gt(int|float $value): Filter
    {
        return $this->make('gt', $value);
    }

    /** @return Filter<L> */
    public function lt(int|float $value): Filter
    {
        return $this->make('lt', $value);
    }

    /** @return Filter<L> */
    public function gte(int|float $value): Filter
    {
        return $this->make('gte', $value);
    }

    /** @return Filter<L> */
    public function lte(int|float $value): Filter
    {
        return $this->make('lte', $value);
    }

    /**
     * One of $values, sent as one comma-separated value.
     *
     * @param iterable<int|float> $values
     * @return Filter<L>
     */
    public function isIn(iterable $values): Filter
    {
        return $this->makeAll('in', $values);
    }

    /**
     * None of $values, sent as one comma-separated value.
     *
     * @param iterable<int|float> $values
     * @return Filter<L>
     */
    public function notIn(iterable $values): Filter
    {
        return $this->makeAll('not_in', $values);
    }

    protected function format(mixed $value): string
    {
        if (!is_int($value) && !is_float($value)) {
            throw new \InvalidArgumentException('a number filter value is an int or a float, not ' . get_debug_type($value));
        }
        return self::formatNumber($value);
    }
}
