<?php
/**
 * Realtime Register api client for php - api version 2.18.1.
 *
 * Generated from the api's OpenAPI document; a change made here is lost when it is generated again.
 */

namespace RealtimeRegister\Filter;

use RealtimeRegister\Filter;

/**
 * What every field handle shares: the field's wire name, and the two operators that take
 * no value. The subclasses add the operators their kind allows (see \RealtimeRegister\Filter).
 *
 * @template L of object the listing, its generated filter
 */
abstract class FieldHandle
{
    /**
     * @param class-string<L> $listing the generated filter whose listing its conditions fit
     * @throws \InvalidArgumentException when $field is not ASCII letters only
     */
    public function __construct(private readonly string $field, protected readonly string $listing)
    {
        if (preg_match('/^[a-zA-Z]+$/D', $field) !== 1) {
            throw new \InvalidArgumentException('a filter field name is ASCII letters only: ' . json_encode($field));
        }
    }

    /** The field's name on the wire. */
    public function getField(): string
    {
        return $this->field;
    }

    /**
     * The field has no value.
     *
     * @return Filter<L>
     */
    public function isNull(): Filter
    {
        return Filter::condition($this->listing, $this->field, 'null', 'true');
    }

    /**
     * The field has a value.
     *
     * @return Filter<L>
     */
    public function notNull(): Filter
    {
        return Filter::condition($this->listing, $this->field, 'not_null', 'true');
    }

    /** How one value of this field goes on the wire. */
    abstract protected function format(mixed $value): string;

    /** @return Filter<L> */
    protected function make(string $operator, mixed $value): Filter
    {
        return Filter::condition($this->listing, $this->field, $operator, $this->format($value));
    }

    /**
     * `in` and `not_in`: the values joined with commas into one value, which is how the api
     * splits them - so none may contain a comma, and there has to be at least one.
     *
     * @param iterable<mixed> $values
     * @return Filter<L>
     * @throws \InvalidArgumentException on an empty list or a value with a comma
     */
    protected function makeAll(string $operator, iterable $values): Filter
    {
        $formatted = [];
        foreach ($values as $value) {
            $text = $this->format($value);
            if (str_contains($text, ',')) {
                throw new \InvalidArgumentException(
                    'an in/not_in filter value cannot contain a comma, the api splits on it: ' . json_encode($text)
                );
            }
            $formatted[] = $text;
        }
        if ($formatted === []) {
            throw new \InvalidArgumentException('an in/not_in filter needs at least one value, the list is empty');
        }
        return Filter::condition($this->listing, $this->field, $operator, implode(',', $formatted));
    }

    /**
     * A timestamp as the api reads one: UTC with a `Z`, to the second, with milliseconds
     * only when there are any (`2026-01-02T03:04:05Z`, `2025-01-02T00:00:00.123Z`).
     */
    protected static function formatTime(\DateTimeInterface $value): string
    {
        $utc = \DateTimeImmutable::createFromInterface($value)->setTimezone(new \DateTimeZone('UTC'));
        $milliseconds = $utc->format('v');
        return $utc->format('Y-m-d\TH:i:s') . ($milliseconds === '000' ? '' : '.' . $milliseconds) . 'Z';
    }

    /** A number as its decimal text; NAN and INF have none. */
    protected static function formatNumber(int|float $value): string
    {
        if (is_float($value) && !is_finite($value)) {
            throw new \InvalidArgumentException('a number filter value has to be finite: ' . var_export($value, true));
        }
        return (string) $value;
    }
}
