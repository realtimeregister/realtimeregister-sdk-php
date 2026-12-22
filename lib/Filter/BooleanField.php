<?php
/**
 * Realtime Register api client for php - api version 2.18.0.
 *
 * Generated from the api's OpenAPI document; a change made here is lost when it is generated again.
 */

namespace RealtimeRegister\Filter;

use RealtimeRegister\Filter;

/**
 * The handle of a boolean field: a value goes as `true` or `false`.
 *
 * @template L of object the listing, its generated filter
 * @extends FieldHandle<L>
 */
final class BooleanField extends FieldHandle
{
    /** @return Filter<L> */
    public function eq(bool $value): Filter
    {
        return $this->make('eq', $value);
    }

    /** @return Filter<L> */
    public function ne(bool $value): Filter
    {
        return $this->make('ne', $value);
    }

    protected function format(mixed $value): string
    {
        if (!is_bool($value)) {
            throw new \InvalidArgumentException('a boolean filter value is a bool, not ' . get_debug_type($value));
        }
        return $value ? 'true' : 'false';
    }
}
