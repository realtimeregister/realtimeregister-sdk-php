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
 * The fields listSiteLockSites filters on, one field handle per field. A handle makes the conditions the listing's `filter` takes, with a method per operator its type allows; conditions on the same field may repeat.
 *
 * The filter of `listSiteLockSites`: each method is the field handle of one field, and the
 * conditions it makes go into that listing's `$filter` and no other's, e.g.
 * `filter: [SiteLockSiteFilter::domainName()->isNull()]`. For a name only known as text, use
 * field($name).
 */
final class SiteLockSiteFilter
{
    private function __construct()
    {
    }

    /**
     * `domainName`, a string. The listing can also order by it.
     *
     * @return TextField<SiteLockSiteFilter>
     */
    public static function domainName(): TextField
    {
        return new TextField('domainName', self::class);
    }

    /**
     * `createdDate`, a timestamp. The listing can also order by it.
     *
     * @return TimeField<SiteLockSiteFilter>
     */
    public static function createdDate(): TimeField
    {
        return new TimeField('createdDate', self::class);
    }

    /**
     * `updatedDate`, a timestamp. The listing can also order by it.
     *
     * @return TimeField<SiteLockSiteFilter>
     */
    public static function updatedDate(): TimeField
    {
        return new TimeField('updatedDate', self::class);
    }

    /**
     * `renewalDate`, a timestamp. The listing can also order by it.
     *
     * @return TimeField<SiteLockSiteFilter>
     */
    public static function renewalDate(): TimeField
    {
        return new TimeField('renewalDate', self::class);
    }

    /**
     * `account`, a string. The listing can also order by it.
     *
     * @return TextField<SiteLockSiteFilter>
     */
    public static function account(): TextField
    {
        return new TextField('account', self::class);
    }

    /**
     * `plan`, a string. The listing can also order by it.
     *
     * @return TextField<SiteLockSiteFilter>
     */
    public static function plan(): TextField
    {
        return new TextField('plan', self::class);
    }

    /**
     * `addOnId`, a list of values, each an integer. A condition on a list matches an entity when any of its values matches; `ne` and `not_in` match when none does.
     *
     * Values are int.
     *
     * @return NumberField<SiteLockSiteFilter>
     */
    public static function addOnId(): NumberField
    {
        return new NumberField('addOnId', self::class);
    }

    /**
     * `addOnRenewalDate`, a list of values, each a timestamp. A condition on a list matches an entity when any of its values matches; `ne` and `not_in` match when none does.
     *
     * @return TimeField<SiteLockSiteFilter>
     */
    public static function addOnRenewalDate(): TimeField
    {
        return new TimeField('addOnRenewalDate', self::class);
    }

    /**
     * `addOnProduct`, a string.
     *
     * @return TextField<SiteLockSiteFilter>
     */
    public static function addOnProduct(): TextField
    {
        return new TextField('addOnProduct', self::class);
    }

    /**
     * A text handle for a field name only known as text. Next to a string its methods take an
     * int, float, bool or \DateTimeInterface, formatted the way the typed handles do.
     *
     * @return TextField<SiteLockSiteFilter>
     * @throws \InvalidArgumentException when $name is not ASCII letters only, which is all the
     *     filter parameter can carry
     */
    public static function field(string $name): TextField
    {
        return new TextField($name, self::class);
    }
}

