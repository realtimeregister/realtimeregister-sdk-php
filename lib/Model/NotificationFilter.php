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
 * The fields listNotifications filters on, one field handle per field. A handle makes the conditions the listing's `filter` takes, with a method per operator its type allows; conditions on the same field may repeat.
 *
 * The filter of `listNotifications`: each method is the field handle of one field, and the
 * conditions it makes go into that listing's `$filter` and no other's, e.g.
 * `filter: [NotificationFilter::eventType()->isNull()]`. For a name only known as text, use
 * field($name).
 */
final class NotificationFilter
{
    private function __construct()
    {
    }

    /**
     * `eventType`, a string. The listing can also order by it.
     *
     * @return TextField<NotificationFilter>
     */
    public static function eventType(): TextField
    {
        return new TextField('eventType', self::class);
    }

    /**
     * `notificationType`, a string. The listing can also order by it.
     *
     * @return TextField<NotificationFilter>
     */
    public static function notificationType(): TextField
    {
        return new TextField('notificationType', self::class);
    }

    /**
     * `id`, an integer. The listing can also order by it.
     *
     * Values are int.
     *
     * @return NumberField<NotificationFilter>
     */
    public static function id(): NumberField
    {
        return new NumberField('id', self::class);
    }

    /**
     * `process`, an integer. The listing can also order by it.
     *
     * Values are int.
     *
     * @return NumberField<NotificationFilter>
     */
    public static function process(): NumberField
    {
        return new NumberField('process', self::class);
    }

    /**
     * `fireDate`, a timestamp. The listing can also order by it.
     *
     * @return TimeField<NotificationFilter>
     */
    public static function fireDate(): TimeField
    {
        return new TimeField('fireDate', self::class);
    }

    /**
     * `readDate`, a timestamp. The listing can also order by it.
     *
     * @return TimeField<NotificationFilter>
     */
    public static function readDate(): TimeField
    {
        return new TimeField('readDate', self::class);
    }

    /**
     * `acknowledgeDate`, a timestamp. The listing can also order by it.
     *
     * @return TimeField<NotificationFilter>
     */
    public static function acknowledgeDate(): TimeField
    {
        return new TimeField('acknowledgeDate', self::class);
    }

    /**
     * `message`, a string. The listing can also order by it.
     *
     * @return TextField<NotificationFilter>
     */
    public static function message(): TextField
    {
        return new TextField('message', self::class);
    }

    /**
     * `reason`, a string. The listing can also order by it.
     *
     * @return TextField<NotificationFilter>
     */
    public static function reason(): TextField
    {
        return new TextField('reason', self::class);
    }

    /**
     * `isAsync`, a boolean. The listing can also order by it.
     *
     * @return BooleanField<NotificationFilter>
     */
    public static function isAsync(): BooleanField
    {
        return new BooleanField('isAsync', self::class);
    }

    /**
     * A text handle for a field name only known as text. Next to a string its methods take an
     * int, float, bool or \DateTimeInterface, formatted the way the typed handles do.
     *
     * @return TextField<NotificationFilter>
     * @throws \InvalidArgumentException when $name is not ASCII letters only, which is all the
     *     filter parameter can carry
     */
    public static function field(string $name): TextField
    {
        return new TextField($name, self::class);
    }
}

