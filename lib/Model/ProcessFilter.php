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
 * The fields listProcesses filters on, one field handle per field. A handle makes the conditions the listing's `filter` takes, with a method per operator its type allows; conditions on the same field may repeat.
 *
 * The filter of `listProcesses`: each method is the field handle of one field, and the
 * conditions it makes go into that listing's `$filter` and no other's, e.g.
 * `filter: [ProcessFilter::status()->isNull()]`. For a name only known as text, use
 * field($name).
 */
final class ProcessFilter
{
    private function __construct()
    {
    }

    /**
     * `status`, an enum value. The listing can also order by it.
     *
     * Values are \RealtimeRegister\Model\ProcessStatus (its cases).
     *
     * @return EnumField<ProcessFilter>
     */
    public static function status(): EnumField
    {
        return new EnumField('status', self::class);
    }

    /**
     * `statusDetail`, a string. The listing can also order by it.
     *
     * @return TextField<ProcessFilter>
     */
    public static function statusDetail(): TextField
    {
        return new TextField('statusDetail', self::class);
    }

    /**
     * `id`, an integer. The listing can also order by it.
     *
     * Values are int.
     *
     * @return NumberField<ProcessFilter>
     */
    public static function id(): NumberField
    {
        return new NumberField('id', self::class);
    }

    /**
     * `createdDate`, a timestamp. The listing can also order by it.
     *
     * @return TimeField<ProcessFilter>
     */
    public static function createdDate(): TimeField
    {
        return new TimeField('createdDate', self::class);
    }

    /**
     * `updatedDate`, a timestamp. The listing can also order by it.
     *
     * @return TimeField<ProcessFilter>
     */
    public static function updatedDate(): TimeField
    {
        return new TimeField('updatedDate', self::class);
    }

    /**
     * `startedDate`, a timestamp. The listing can also order by it.
     *
     * @return TimeField<ProcessFilter>
     */
    public static function startedDate(): TimeField
    {
        return new TimeField('startedDate', self::class);
    }

    /**
     * `error`, a string.
     *
     * @return TextField<ProcessFilter>
     */
    public static function error(): TextField
    {
        return new TextField('error', self::class);
    }

    /**
     * `type`, a string. The listing can also order by it.
     *
     * @return TextField<ProcessFilter>
     */
    public static function type(): TextField
    {
        return new TextField('type', self::class);
    }

    /**
     * `action`, a string. The listing can also order by it.
     *
     * @return TextField<ProcessFilter>
     */
    public static function action(): TextField
    {
        return new TextField('action', self::class);
    }

    /**
     * `identifier`, a string. The listing can also order by it.
     *
     * @return TextField<ProcessFilter>
     */
    public static function identifier(): TextField
    {
        return new TextField('identifier', self::class);
    }

    /**
     * `userLogin`, a string. The listing can also order by it.
     *
     * @return TextField<ProcessFilter>
     */
    public static function userLogin(): TextField
    {
        return new TextField('userLogin', self::class);
    }

    /**
     * `accountLogin`, a string. The listing can also order by it.
     *
     * @return TextField<ProcessFilter>
     */
    public static function accountLogin(): TextField
    {
        return new TextField('accountLogin', self::class);
    }

    /**
     * `billableAction`, a string.
     *
     * @return TextField<ProcessFilter>
     */
    public static function billableAction(): TextField
    {
        return new TextField('billableAction', self::class);
    }

    /**
     * `billableProduct`, a string.
     *
     * @return TextField<ProcessFilter>
     */
    public static function billableProduct(): TextField
    {
        return new TextField('billableProduct', self::class);
    }

    /**
     * `billableProvider`, a string.
     *
     * @return TextField<ProcessFilter>
     */
    public static function billableProvider(): TextField
    {
        return new TextField('billableProvider', self::class);
    }

    /**
     * `billableQuantity`, an integer.
     *
     * Values are int.
     *
     * @return NumberField<ProcessFilter>
     */
    public static function billableQuantity(): NumberField
    {
        return new NumberField('billableQuantity', self::class);
    }

    /**
     * `refunded`, a boolean. The listing can also order by it.
     *
     * @return BooleanField<ProcessFilter>
     */
    public static function refunded(): BooleanField
    {
        return new BooleanField('refunded', self::class);
    }

    /**
     * `detailStatus`, an enum value. One of `SSL_REQUIRES_ATTENTION`.
     *
     * Values are string.
     *
     * @return EnumField<ProcessFilter>
     */
    public static function detailStatus(): EnumField
    {
        return new EnumField('detailStatus', self::class);
    }

    /**
     * A text handle for a field name only known as text. Next to a string its methods take an
     * int, float, bool or \DateTimeInterface, formatted the way the typed handles do.
     *
     * @return TextField<ProcessFilter>
     * @throws \InvalidArgumentException when $name is not ASCII letters only, which is all the
     *     filter parameter can carry
     */
    public static function field(string $name): TextField
    {
        return new TextField($name, self::class);
    }
}

