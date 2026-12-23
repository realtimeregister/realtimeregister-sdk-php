<?php
/**
 * Realtime Register api client for php - api version 2.18.1.
 *
 * Generated from the api's OpenAPI document; a change made here is lost when it is generated again.
 */

namespace RealtimeRegister\Model;

/**
 * What a `$fields` selection of Process can name. A name only known as text goes in a
 * \RealtimeRegister\FieldText.
 */
enum ProcessFields: string
{
    /** `reservation`. */
    case RESERVATION = 'reservation';
    /** `transaction`. */
    case TRANSACTION = 'transaction';
    /** `refund`. */
    case REFUND = 'refund';
    /** `command`. */
    case COMMAND = 'command';
    /** `id`. */
    case ID = 'id';
    /** `user`. */
    case USER = 'user';
    /** `customer`. */
    case CUSTOMER = 'customer';
    /** `status`. */
    case STATUS = 'status';
    /** `createdDate`. */
    case CREATED_DATE = 'createdDate';
    /** `updatedDate`. */
    case UPDATED_DATE = 'updatedDate';
    /** `startedDate`. */
    case STARTED_DATE = 'startedDate';
    /** `type`. */
    case TYPE = 'type';
    /** `identifier`. */
    case IDENTIFIER = 'identifier';
    /** `action`. */
    case ACTION = 'action';
    /** `resumeTypes`. */
    case RESUME_TYPES = 'resumeTypes';
    /** `billables`. */
    case BILLABLES = 'billables';
    /** `error`. */
    case ERROR = 'error';
    /** `statusDetail`. */
    case STATUS_DETAIL = 'statusDetail';
    /** `commandType`. */
    case COMMAND_TYPE = 'commandType';
}

