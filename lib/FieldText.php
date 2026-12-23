<?php
/**
 * Realtime Register api client for php - api version 2.18.1.
 *
 * Generated from the api's OpenAPI document; a change made here is lost when it is generated again.
 */

namespace RealtimeRegister;

/**
 * A `$fields` name only known as text. An entity's `<Entity>Fields` enum holds the names it documents.
 */
final class FieldText
{
    public function __construct(public readonly string $value)
    {
    }

    /**
     * Adds $fields to a request's query parameters, the names joined with commas. No names is no
     * selection.
     *
     * @internal the generated operations call this
     * @param array<string, mixed>  $query
     * @param iterable<\BackedEnum|FieldText>|null $fields
     * @param class-string<\BackedEnum> $entity the `<Entity>Fields` of the operation asking
     * @return array<string, mixed>
     * @throws \InvalidArgumentException when an element is neither that enum nor a FieldText
     */
    public static function addToQuery(array $query, ?iterable $fields, string $entity): array
    {
        $names = [];
        foreach ($fields ?? [] as $field) {
            if (!$field instanceof $entity && !$field instanceof self) {
                throw new \InvalidArgumentException(
                    'this operation selects with ' . $entity . ' or a FieldText, not ' . get_debug_type($field)
                );
            }
            $names[] = $field->value;
        }
        if ($names !== []) {
            $query['fields'] = implode(',', $names);
        }
        return $query;
    }
}
