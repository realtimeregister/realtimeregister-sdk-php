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
 * The fields listSslProducts filters on, one field handle per field. A handle makes the conditions the listing's `filter` takes, with a method per operator its type allows; conditions on the same field may repeat.
 *
 * The filter of `listSslProducts`: each method is the field handle of one field, and the
 * conditions it makes go into that listing's `$filter` and no other's, e.g.
 * `filter: [SslProductFilter::product()->isNull()]`. For a name only known as text, use
 * field($name).
 */
final class SslProductFilter
{
    private function __construct()
    {
    }

    /**
     * `product`, a string. The listing can also order by it.
     *
     * @return TextField<SslProductFilter>
     */
    public static function product(): TextField
    {
        return new TextField('product', self::class);
    }

    /**
     * `brand`, a string. The listing can also order by it.
     *
     * @return TextField<SslProductFilter>
     */
    public static function brand(): TextField
    {
        return new TextField('brand', self::class);
    }

    /**
     * `name`, a string. The listing can also order by it.
     *
     * @return TextField<SslProductFilter>
     */
    public static function name(): TextField
    {
        return new TextField('name', self::class);
    }

    /**
     * `validationType`, an enum value. The listing can also order by it.
     *
     * Values are \RealtimeRegister\Model\SslValidationType (its cases).
     *
     * @return EnumField<SslProductFilter>
     */
    public static function validationType(): EnumField
    {
        return new EnumField('validationType', self::class);
    }

    /**
     * `certificateType`, an enum value. The listing can also order by it.
     *
     * Values are \RealtimeRegister\Model\CertificateType (its cases).
     *
     * @return EnumField<SslProductFilter>
     */
    public static function certificateType(): EnumField
    {
        return new EnumField('certificateType', self::class);
    }

    /**
     * `features`, a list of values, each an enum value. A condition on a list matches an entity when any of its values matches; `ne` and `not_in` match when none does.
     *
     * Values are \RealtimeRegister\Model\SslProductFeature (its cases).
     *
     * @return EnumField<SslProductFilter>
     */
    public static function features(): EnumField
    {
        return new EnumField('features', self::class);
    }

    /**
     * `periods`, a list of values, each an integer. A condition on a list matches an entity when any of its values matches; `ne` and `not_in` match when none does.
     *
     * Values are int.
     *
     * @return NumberField<SslProductFilter>
     */
    public static function periods(): NumberField
    {
        return new NumberField('periods', self::class);
    }

    /**
     * `renewFrom`, a list of values, each a string. A condition on a list matches an entity when any of its values matches; `ne` and `not_in` match when none does.
     *
     * @return TextField<SslProductFilter>
     */
    public static function renewFrom(): TextField
    {
        return new TextField('renewFrom', self::class);
    }

    /**
     * `warranty`, an integer. The listing can also order by it.
     *
     * Values are int.
     *
     * @return NumberField<SslProductFilter>
     */
    public static function warranty(): NumberField
    {
        return new NumberField('warranty', self::class);
    }

    /**
     * `issueTime`, a string. The listing can also order by it.
     *
     * @return TextField<SslProductFilter>
     */
    public static function issueTime(): TextField
    {
        return new TextField('issueTime', self::class);
    }

    /**
     * `includedDomains`, an integer. The listing can also order by it.
     *
     * Values are int.
     *
     * @return NumberField<SslProductFilter>
     */
    public static function includedDomains(): NumberField
    {
        return new NumberField('includedDomains', self::class);
    }

    /**
     * `maxDomains`, an integer. The listing can also order by it.
     *
     * Values are int.
     *
     * @return NumberField<SslProductFilter>
     */
    public static function maxDomains(): NumberField
    {
        return new NumberField('maxDomains', self::class);
    }

    /**
     * A text handle for a field name only known as text. Next to a string its methods take an
     * int, float, bool or \DateTimeInterface, formatted the way the typed handles do.
     *
     * @return TextField<SslProductFilter>
     * @throws \InvalidArgumentException when $name is not ASCII letters only, which is all the
     *     filter parameter can carry
     */
    public static function field(string $name): TextField
    {
        return new TextField($name, self::class);
    }
}

