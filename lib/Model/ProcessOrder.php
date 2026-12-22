<?php
/**
 * Realtime Register api client for php - api version 2.18.0.
 *
 * Generated from the api's OpenAPI document; a change made here is lost when it is generated again.
 */

namespace RealtimeRegister\Model;

/**
 * How `listProcesses` can be ordered. A value only known as text goes in a
 * \RealtimeRegister\OrderText.
 */
enum ProcessOrder: string
{
    /** By status, ascending. */
    case STATUS = 'status';
    /** By status, descending. */
    case STATUS_DESC = '-status';
    /** By statusDetail, ascending. */
    case STATUS_DETAIL = 'statusDetail';
    /** By statusDetail, descending. */
    case STATUS_DETAIL_DESC = '-statusDetail';
    /** By id, ascending. */
    case ID = 'id';
    /** By id, descending. */
    case ID_DESC = '-id';
    /** By createdDate, ascending. */
    case CREATED_DATE = 'createdDate';
    /** By createdDate, descending. */
    case CREATED_DATE_DESC = '-createdDate';
    /** By updatedDate, ascending. */
    case UPDATED_DATE = 'updatedDate';
    /** By updatedDate, descending. */
    case UPDATED_DATE_DESC = '-updatedDate';
    /** By startedDate, ascending. */
    case STARTED_DATE = 'startedDate';
    /** By startedDate, descending. */
    case STARTED_DATE_DESC = '-startedDate';
    /** By type, ascending. */
    case TYPE = 'type';
    /** By type, descending. */
    case TYPE_DESC = '-type';
    /** By action, ascending. */
    case ACTION = 'action';
    /** By action, descending. */
    case ACTION_DESC = '-action';
    /** By identifier, ascending. */
    case IDENTIFIER = 'identifier';
    /** By identifier, descending. */
    case IDENTIFIER_DESC = '-identifier';
    /** By userLogin, ascending. */
    case USER_LOGIN = 'userLogin';
    /** By userLogin, descending. */
    case USER_LOGIN_DESC = '-userLogin';
    /** By accountLogin, ascending. */
    case ACCOUNT_LOGIN = 'accountLogin';
    /** By accountLogin, descending. */
    case ACCOUNT_LOGIN_DESC = '-accountLogin';
    /** By refunded, ascending. */
    case REFUNDED = 'refunded';
    /** By refunded, descending. */
    case REFUNDED_DESC = '-refunded';
}

