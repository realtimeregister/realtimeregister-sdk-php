<?php
/**
 * Realtime Register api client for php - api version 2.18.1.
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
 * The fields listDomains filters on, one field handle per field. A handle makes the conditions the listing's `filter` takes, with a method per operator its type allows; conditions on the same field may repeat.
 *
 * The filter of `listDomains`: each method is the field handle of one field, and the
 * conditions it makes go into that listing's `$filter` and no other's, e.g.
 * `filter: [DomainFilter::domainName()->isNull()]`. For a name only known as text, use
 * field($name).
 */
final class DomainFilter
{
    private function __construct()
    {
    }

    /**
     * `domainName`, a string. The listing can also order by it.
     *
     * @return TextField<DomainFilter>
     */
    public static function domainName(): TextField
    {
        return new TextField('domainName', self::class);
    }

    /**
     * `createdDate`, a timestamp. The listing can also order by it.
     *
     * @return TimeField<DomainFilter>
     */
    public static function createdDate(): TimeField
    {
        return new TimeField('createdDate', self::class);
    }

    /**
     * `updatedDate`, a timestamp. The listing can also order by it.
     *
     * @return TimeField<DomainFilter>
     */
    public static function updatedDate(): TimeField
    {
        return new TimeField('updatedDate', self::class);
    }

    /**
     * `expiryDate`, a timestamp. The listing can also order by it.
     *
     * @return TimeField<DomainFilter>
     */
    public static function expiryDate(): TimeField
    {
        return new TimeField('expiryDate', self::class);
    }

    /**
     * `registrant`, a string. The listing can also order by it.
     *
     * @return TextField<DomainFilter>
     */
    public static function registrant(): TextField
    {
        return new TextField('registrant', self::class);
    }

    /**
     * `brand`, a string. The listing can also order by it.
     *
     * @return TextField<DomainFilter>
     */
    public static function brand(): TextField
    {
        return new TextField('brand', self::class);
    }

    /**
     * `autoRenew`, a boolean. The listing can also order by it.
     *
     * @return BooleanField<DomainFilter>
     */
    public static function autoRenew(): BooleanField
    {
        return new BooleanField('autoRenew', self::class);
    }

    /**
     * `childHosts`, a list of values, each a string. A condition on a list matches an entity when any of its values matches; `ne` and `not_in` match when none does.
     *
     * @return TextField<DomainFilter>
     */
    public static function childHosts(): TextField
    {
        return new TextField('childHosts', self::class);
    }

    /**
     * `languageCode`, a string. The listing can also order by it.
     *
     * @return TextField<DomainFilter>
     */
    public static function languageCode(): TextField
    {
        return new TextField('languageCode', self::class);
    }

    /**
     * `ns`, a list of values, each a string. A condition on a list matches an entity when any of its values matches; `ne` and `not_in` match when none does.
     *
     * @return TextField<DomainFilter>
     */
    public static function ns(): TextField
    {
        return new TextField('ns', self::class);
    }

    /**
     * `publicKey`, a list of values, each a string. A condition on a list matches an entity when any of its values matches; `ne` and `not_in` match when none does.
     *
     * @return TextField<DomainFilter>
     */
    public static function publicKey(): TextField
    {
        return new TextField('publicKey', self::class);
    }

    /**
     * `status`, a list of values, each an enum value. A condition on a list matches an entity when any of its values matches; `ne` and `not_in` match when none does.
     *
     * Values are \RealtimeRegister\Model\DomainStatus (its cases).
     *
     * @return EnumField<DomainFilter>
     */
    public static function status(): EnumField
    {
        return new EnumField('status', self::class);
    }

    /**
     * `admin`, a string.
     *
     * @return TextField<DomainFilter>
     */
    public static function admin(): TextField
    {
        return new TextField('admin', self::class);
    }

    /**
     * `billing`, a string.
     *
     * @return TextField<DomainFilter>
     */
    public static function billing(): TextField
    {
        return new TextField('billing', self::class);
    }

    /**
     * `tech`, a string.
     *
     * @return TextField<DomainFilter>
     */
    public static function tech(): TextField
    {
        return new TextField('tech', self::class);
    }

    /**
     * `dnsSec`, a boolean.
     *
     * @return BooleanField<DomainFilter>
     */
    public static function dnsSec(): BooleanField
    {
        return new BooleanField('dnsSec', self::class);
    }

    /**
     * `privacyProtect`, a boolean.
     *
     * @return BooleanField<DomainFilter>
     */
    public static function privacyProtect(): BooleanField
    {
        return new BooleanField('privacyProtect', self::class);
    }

    /**
     * `premium`, a boolean.
     *
     * @return BooleanField<DomainFilter>
     */
    public static function premium(): BooleanField
    {
        return new BooleanField('premium', self::class);
    }

    /**
     * `gateway`, a boolean.
     *
     * @return BooleanField<DomainFilter>
     */
    public static function gateway(): BooleanField
    {
        return new BooleanField('gateway', self::class);
    }

    /**
     * `tld`, a string. The listing can also order by it.
     *
     * @return TextField<DomainFilter>
     */
    public static function tld(): TextField
    {
        return new TextField('tld', self::class);
    }

    /**
     * `sld`, a string. The listing can also order by it.
     *
     * @return TextField<DomainFilter>
     */
    public static function sld(): TextField
    {
        return new TextField('sld', self::class);
    }

    /**
     * `autoRenewPeriod`, an integer.
     *
     * Values are int.
     *
     * @return NumberField<DomainFilter>
     */
    public static function autoRenewPeriod(): NumberField
    {
        return new NumberField('autoRenewPeriod', self::class);
    }

    /**
     * `registryAccount`, a string. The listing can also order by it.
     *
     * @return TextField<DomainFilter>
     */
    public static function registryAccount(): TextField
    {
        return new TextField('registryAccount', self::class);
    }

    /**
     * `registry`, a string. The listing can also order by it.
     *
     * @return TextField<DomainFilter>
     */
    public static function registry(): TextField
    {
        return new TextField('registry', self::class);
    }

    /**
     * `zone`, an enum value. The listing can also order by it.
     *
     * Values are \RealtimeRegister\Model\DnsService (its cases).
     *
     * @return EnumField<DomainFilter>
     */
    public static function zone(): EnumField
    {
        return new EnumField('zone', self::class);
    }

    /**
     * `template`, a string. The listing can also order by it.
     *
     * @return TextField<DomainFilter>
     */
    public static function template(): TextField
    {
        return new TextField('template', self::class);
    }

    /**
     * A text handle for a field name only known as text. Next to a string its methods take an
     * int, float, bool or \DateTimeInterface, formatted the way the typed handles do.
     *
     * @return TextField<DomainFilter>
     * @throws \InvalidArgumentException when $name is not ASCII letters only, which is all the
     *     filter parameter can carry
     */
    public static function field(string $name): TextField
    {
        return new TextField($name, self::class);
    }
}

