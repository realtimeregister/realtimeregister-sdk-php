<?php
/**
 * Realtime Register api client for php - api version 2.18.0.
 *
 * Generated from the api's OpenAPI document; a change made here is lost when it is generated again.
 */

namespace RealtimeRegister\Model;

use \RealtimeRegister\Filter\BooleanField;
use \RealtimeRegister\Filter\EnumField;
use \RealtimeRegister\Filter\NumberField;
use \RealtimeRegister\Filter\TextField;
use \RealtimeRegister\Filter\TimeField;

/**
 * The fields listProviders filters on, one field handle per field. A handle makes the conditions the listing's `filter` takes, with a method per operator its type allows; conditions on the same field may repeat.
 *
 * The filter of `listProviders`: each method is the field handle of one field, and the
 * conditions it makes go into that listing's `$filter` and no other's, e.g.
 * `filter: [ProviderFilter::name()->isNull()]`. For a name only known as text, use
 * field($name).
 */
final class ProviderFilter
{
    private function __construct()
    {
    }

    /**
     * `name`, a string. The listing can also order by it.
     *
     * @return TextField<ProviderFilter>
     */
    public static function name(): TextField
    {
        return new TextField('name', self::class);
    }

    /**
     * `providerType`, an enum value. The listing can also order by it.
     *
     * Values are \RealtimeRegister\Model\ProviderType (its cases).
     *
     * @return EnumField<ProviderFilter>
     */
    public static function providerType(): EnumField
    {
        return new EnumField('providerType', self::class);
    }

    /**
     * `tlds`, a list of values, each a string. A condition on a list matches an entity when any of its values matches; `ne` and `not_in` match when none does.
     *
     * @return TextField<ProviderFilter>
     */
    public static function tlds(): TextField
    {
        return new TextField('tlds', self::class);
    }

    /**
     * A text handle for a field name only known as text. Next to a string its methods take an
     * int, float, bool or \DateTimeInterface, formatted the way the typed handles do.
     *
     * @return TextField<ProviderFilter>
     * @throws \InvalidArgumentException when $name is not ASCII letters only, which is all the
     *     filter parameter can carry
     */
    public static function field(string $name): TextField
    {
        return new TextField($name, self::class);
    }
}

