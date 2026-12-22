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
 * The fields listAcmeSubscriptions filters on, one field handle per field. A handle makes the conditions the listing's `filter` takes, with a method per operator its type allows; conditions on the same field may repeat.
 *
 * The filter of `listAcmeSubscriptions`: each method is the field handle of one field, and the
 * conditions it makes go into that listing's `$filter` and no other's, e.g.
 * `filter: [AcmeSubscriptionFilter::id()->isNull()]`. For a name only known as text, use
 * field($name).
 */
final class AcmeSubscriptionFilter
{
    private function __construct()
    {
    }

    /**
     * `id`, an integer. The listing can also order by it.
     *
     * Values are int.
     *
     * @return NumberField<AcmeSubscriptionFilter>
     */
    public static function id(): NumberField
    {
        return new NumberField('id', self::class);
    }

    /**
     * `domainNames`, a list of values, each a string. A condition on a list matches an entity when any of its values matches; `ne` and `not_in` match when none does.
     *
     * @return TextField<AcmeSubscriptionFilter>
     */
    public static function domainNames(): TextField
    {
        return new TextField('domainNames', self::class);
    }

    /**
     * `product`, a string. The listing can also order by it.
     *
     * @return TextField<AcmeSubscriptionFilter>
     */
    public static function product(): TextField
    {
        return new TextField('product', self::class);
    }

    /**
     * `organization`, a string. The listing can also order by it.
     *
     * @return TextField<AcmeSubscriptionFilter>
     */
    public static function organization(): TextField
    {
        return new TextField('organization', self::class);
    }

    /**
     * `postalCode`, a string. The listing can also order by it.
     *
     * @return TextField<AcmeSubscriptionFilter>
     */
    public static function postalCode(): TextField
    {
        return new TextField('postalCode', self::class);
    }

    /**
     * `city`, a string. The listing can also order by it.
     *
     * @return TextField<AcmeSubscriptionFilter>
     */
    public static function city(): TextField
    {
        return new TextField('city', self::class);
    }

    /**
     * `state`, a string. The listing can also order by it.
     *
     * @return TextField<AcmeSubscriptionFilter>
     */
    public static function state(): TextField
    {
        return new TextField('state', self::class);
    }

    /**
     * `address`, a string. The listing can also order by it.
     *
     * @return TextField<AcmeSubscriptionFilter>
     */
    public static function address(): TextField
    {
        return new TextField('address', self::class);
    }

    /**
     * `status`, an enum value. The listing can also order by it.
     *
     * Values are \RealtimeRegister\Model\AcmeSubscriptionStatus (its cases).
     *
     * @return EnumField<AcmeSubscriptionFilter>
     */
    public static function status(): EnumField
    {
        return new EnumField('status', self::class);
    }

    /**
     * `country`, a string. The listing can also order by it.
     *
     * @return TextField<AcmeSubscriptionFilter>
     */
    public static function country(): TextField
    {
        return new TextField('country', self::class);
    }

    /**
     * `expiryDate`, a timestamp. The listing can also order by it.
     *
     * @return TimeField<AcmeSubscriptionFilter>
     */
    public static function expiryDate(): TimeField
    {
        return new TimeField('expiryDate', self::class);
    }

    /**
     * `createdDate`, a timestamp. The listing can also order by it.
     *
     * @return TimeField<AcmeSubscriptionFilter>
     */
    public static function createdDate(): TimeField
    {
        return new TimeField('createdDate', self::class);
    }

    /**
     * `updatedDate`, a timestamp. The listing can also order by it.
     *
     * @return TimeField<AcmeSubscriptionFilter>
     */
    public static function updatedDate(): TimeField
    {
        return new TimeField('updatedDate', self::class);
    }

    /**
     * `period`, an integer. The listing can also order by it.
     *
     * Values are int.
     *
     * @return NumberField<AcmeSubscriptionFilter>
     */
    public static function period(): NumberField
    {
        return new NumberField('period', self::class);
    }

    /**
     * `directoryUrl`, a string. The listing can also order by it.
     *
     * @return TextField<AcmeSubscriptionFilter>
     */
    public static function directoryUrl(): TextField
    {
        return new TextField('directoryUrl', self::class);
    }

    /**
     * `autoRenew`, a boolean. The listing can also order by it.
     *
     * @return BooleanField<AcmeSubscriptionFilter>
     */
    public static function autoRenew(): BooleanField
    {
        return new BooleanField('autoRenew', self::class);
    }

    /**
     * `orgValidUntil`, a timestamp. The listing can also order by it.
     *
     * @return TimeField<AcmeSubscriptionFilter>
     */
    public static function orgValidUntil(): TimeField
    {
        return new TimeField('orgValidUntil', self::class);
    }

    /**
     * A text handle for a field name only known as text. Next to a string its methods take an
     * int, float, bool or \DateTimeInterface, formatted the way the typed handles do.
     *
     * @return TextField<AcmeSubscriptionFilter>
     * @throws \InvalidArgumentException when $name is not ASCII letters only, which is all the
     *     filter parameter can carry
     */
    public static function field(string $name): TextField
    {
        return new TextField($name, self::class);
    }
}

