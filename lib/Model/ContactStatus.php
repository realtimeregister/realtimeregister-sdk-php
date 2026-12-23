<?php
/**
 * Realtime Register api client for php - api version 2.18.1.
 *
 * Generated from the api's OpenAPI document; a change made here is lost when it is generated again.
 */

namespace RealtimeRegister\Model;

/**
 * Status of a contact.
 */
enum ContactStatus: string
{
    case OK = 'OK';

    case PENDING_TRANSFER = 'PENDING_TRANSFER';

    case CLIENT_TRANSFER_PROHIBITED = 'CLIENT_TRANSFER_PROHIBITED';

    case SERVER_TRANSFER_PROHIBITED = 'SERVER_TRANSFER_PROHIBITED';

    case PENDING_UPDATE = 'PENDING_UPDATE';

    case CLIENT_UPDATE_PROHIBITED = 'CLIENT_UPDATE_PROHIBITED';

    case SERVER_UPDATE_PROHIBITED = 'SERVER_UPDATE_PROHIBITED';

    case PENDING_DELETE = 'PENDING_DELETE';

    case CLIENT_DELETE_PROHIBITED = 'CLIENT_DELETE_PROHIBITED';

    case SERVER_DELETE_PROHIBITED = 'SERVER_DELETE_PROHIBITED';

    case PENDING_CREATE = 'PENDING_CREATE';

    case LINKED = 'LINKED';

    /**
     * A value the api sent that this version of the client does not know: an answer holding
     * one still reads, with this case in its place. It is no value to send - a request that
     * carries it is refused before it goes out.
     */
    case UNRECOGNIZED = '(unrecognized)';
}


