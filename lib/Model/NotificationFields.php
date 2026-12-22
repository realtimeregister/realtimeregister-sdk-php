<?php
/**
 * Realtime Register api client for php - api version 2.18.0.
 *
 * Generated from the api's OpenAPI document; a change made here is lost when it is generated again.
 */

namespace RealtimeRegister\Model;

/**
 * What a `$fields` selection of Notification can name. A name only known as text goes in a
 * \RealtimeRegister\FieldText.
 */
enum NotificationFields: string
{
    /** `id`. */
    case ID = 'id';
    /** `fireDate`. */
    case FIRE_DATE = 'fireDate';
    /** `readDate`. */
    case READ_DATE = 'readDate';
    /** `acknowledgeDate`. */
    case ACKNOWLEDGE_DATE = 'acknowledgeDate';
    /** `deliveryDate`. */
    case DELIVERY_DATE = 'deliveryDate';
    /** `message`. */
    case MESSAGE = 'message';
    /** `reason`. */
    case REASON = 'reason';
    /** `customer`. */
    case CUSTOMER = 'customer';
    /** `process`. */
    case PROCESS = 'process';
    /** `payload`. */
    case PAYLOAD = 'payload';
    /** `eventType`. */
    case EVENT_TYPE = 'eventType';
    /** `statusDetail`. */
    case STATUS_DETAIL = 'statusDetail';
    /** `notificationType`. */
    case NOTIFICATION_TYPE = 'notificationType';
    /** `isAsync`. */
    case IS_ASYNC = 'isAsync';
    /** `processIdentifier`. */
    case PROCESS_IDENTIFIER = 'processIdentifier';
    /** `processType`. */
    case PROCESS_TYPE = 'processType';
}

