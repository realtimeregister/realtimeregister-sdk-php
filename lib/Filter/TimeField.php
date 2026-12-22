<?php
/**
 * Realtime Register api client for php - api version 2.18.0.
 *
 * Generated from the api's OpenAPI document; a change made here is lost when it is generated again.
 */

namespace RealtimeRegister\Filter;

use RealtimeRegister\Filter;

/**
 * The handle of a timestamp field: a value goes in UTC with a `Z`, to the second, with
 * milliseconds only when there are any (`2026-01-02T03:04:05Z`,
 * `2025-01-02T00:00:00.123Z`). A value in another zone is converted.
 *
 * @template L of object the listing, its generated filter
 * @extends FieldHandle<L>
 */
final class TimeField extends FieldHandle
{
    /** @return Filter<L> */
    public function eq(\DateTimeInterface $value): Filter
    {
        return $this->make('eq', $value);
    }

    /** @return Filter<L> */
    public function gt(\DateTimeInterface $value): Filter
    {
        return $this->make('gt', $value);
    }

    /** @return Filter<L> */
    public function lt(\DateTimeInterface $value): Filter
    {
        return $this->make('lt', $value);
    }

    /** @return Filter<L> */
    public function gte(\DateTimeInterface $value): Filter
    {
        return $this->make('gte', $value);
    }

    /** @return Filter<L> */
    public function lte(\DateTimeInterface $value): Filter
    {
        return $this->make('lte', $value);
    }

    protected function format(mixed $value): string
    {
        if (!$value instanceof \DateTimeInterface) {
            throw new \InvalidArgumentException('a time filter value is a \DateTimeInterface, not ' . get_debug_type($value));
        }
        return self::formatTime($value);
    }
}
