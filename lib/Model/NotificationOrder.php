<?php
/**
 * Realtime Register api client for php - api version 2.18.0.
 *
 * Generated from the api's OpenAPI document; a change made here is lost when it is generated again.
 */

namespace RealtimeRegister\Model;

/**
 * How `listNotifications` can be ordered. A value only known as text goes in a
 * \RealtimeRegister\OrderText.
 */
enum NotificationOrder: string
{
    /** By eventType, ascending. */
    case EVENT_TYPE = 'eventType';
    /** By eventType, descending. */
    case EVENT_TYPE_DESC = '-eventType';
    /** By notificationType, ascending. */
    case NOTIFICATION_TYPE = 'notificationType';
    /** By notificationType, descending. */
    case NOTIFICATION_TYPE_DESC = '-notificationType';
    /** By id, ascending. */
    case ID = 'id';
    /** By id, descending. */
    case ID_DESC = '-id';
    /** By process, ascending. */
    case PROCESS = 'process';
    /** By process, descending. */
    case PROCESS_DESC = '-process';
    /** By fireDate, ascending. */
    case FIRE_DATE = 'fireDate';
    /** By fireDate, descending. */
    case FIRE_DATE_DESC = '-fireDate';
    /** By readDate, ascending. */
    case READ_DATE = 'readDate';
    /** By readDate, descending. */
    case READ_DATE_DESC = '-readDate';
    /** By acknowledgeDate, ascending. */
    case ACKNOWLEDGE_DATE = 'acknowledgeDate';
    /** By acknowledgeDate, descending. */
    case ACKNOWLEDGE_DATE_DESC = '-acknowledgeDate';
    /** By message, ascending. */
    case MESSAGE = 'message';
    /** By message, descending. */
    case MESSAGE_DESC = '-message';
    /** By reason, ascending. */
    case REASON = 'reason';
    /** By reason, descending. */
    case REASON_DESC = '-reason';
    /** By isAsync, ascending. */
    case IS_ASYNC = 'isAsync';
    /** By isAsync, descending. */
    case IS_ASYNC_DESC = '-isAsync';
}

