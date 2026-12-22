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
 * The fields listDnsZones filters on, one field handle per field. A handle makes the conditions the listing's `filter` takes, with a method per operator its type allows; conditions on the same field may repeat.
 *
 * The filter of `listDnsZones`: each method is the field handle of one field, and the
 * conditions it makes go into that listing's `$filter` and no other's, e.g.
 * `filter: [DnsZoneFilter::id()->isNull()]`. For a name only known as text, use
 * field($name).
 */
final class DnsZoneFilter
{
    private function __construct()
    {
    }

    /**
     * `id`, an integer. The listing can also order by it.
     *
     * Values are int.
     *
     * @return NumberField<DnsZoneFilter>
     */
    public static function id(): NumberField
    {
        return new NumberField('id', self::class);
    }

    /**
     * `name`, a string. The listing can also order by it.
     *
     * @return TextField<DnsZoneFilter>
     */
    public static function name(): TextField
    {
        return new TextField('name', self::class);
    }

    /**
     * `createdDate`, a timestamp. The listing can also order by it.
     *
     * @return TimeField<DnsZoneFilter>
     */
    public static function createdDate(): TimeField
    {
        return new TimeField('createdDate', self::class);
    }

    /**
     * `updatedDate`, a timestamp. The listing can also order by it.
     *
     * @return TimeField<DnsZoneFilter>
     */
    public static function updatedDate(): TimeField
    {
        return new TimeField('updatedDate', self::class);
    }

    /**
     * `deletionDate`, a timestamp. The listing can also order by it.
     *
     * @return TimeField<DnsZoneFilter>
     */
    public static function deletionDate(): TimeField
    {
        return new TimeField('deletionDate', self::class);
    }

    /**
     * `service`, an enum value. The listing can also order by it.
     *
     * Values are \RealtimeRegister\Model\DnsService (its cases).
     *
     * @return EnumField<DnsZoneFilter>
     */
    public static function service(): EnumField
    {
        return new EnumField('service', self::class);
    }

    /**
     * `template`, a string. The listing can also order by it.
     *
     * @return TextField<DnsZoneFilter>
     */
    public static function template(): TextField
    {
        return new TextField('template', self::class);
    }

    /**
     * `master`, a string. The listing can also order by it.
     *
     * @return TextField<DnsZoneFilter>
     */
    public static function master(): TextField
    {
        return new TextField('master', self::class);
    }

    /**
     * `dnssec`, a boolean. The listing can also order by it.
     *
     * @return BooleanField<DnsZoneFilter>
     */
    public static function dnssec(): BooleanField
    {
        return new BooleanField('dnssec', self::class);
    }

    /**
     * `ns`, a list of values, each a string. A condition on a list matches an entity when any of its values matches; `ne` and `not_in` match when none does.
     *
     * @return TextField<DnsZoneFilter>
     */
    public static function ns(): TextField
    {
        return new TextField('ns', self::class);
    }

    /**
     * `managed`, a boolean. The listing can also order by it.
     *
     * @return BooleanField<DnsZoneFilter>
     */
    public static function managed(): BooleanField
    {
        return new BooleanField('managed', self::class);
    }

    /**
     * `content`, a list of values, each a string. A condition on a list matches an entity when any of its values matches; `ne` and `not_in` match when none does.
     *
     * @return TextField<DnsZoneFilter>
     */
    public static function content(): TextField
    {
        return new TextField('content', self::class);
    }

    /**
     * `publicKey`, a list of values, each a string. A condition on a list matches an entity when any of its values matches; `ne` and `not_in` match when none does.
     *
     * @return TextField<DnsZoneFilter>
     */
    public static function publicKey(): TextField
    {
        return new TextField('publicKey', self::class);
    }

    /**
     * A text handle for a field name only known as text. Next to a string its methods take an
     * int, float, bool or \DateTimeInterface, formatted the way the typed handles do.
     *
     * @return TextField<DnsZoneFilter>
     * @throws \InvalidArgumentException when $name is not ASCII letters only, which is all the
     *     filter parameter can carry
     */
    public static function field(string $name): TextField
    {
        return new TextField($name, self::class);
    }
}

