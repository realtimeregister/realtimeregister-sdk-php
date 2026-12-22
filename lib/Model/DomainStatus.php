<?php
/**
 * Realtime Register api client for php - api version 2.18.0.
 *
 * Generated from the api's OpenAPI document; a change made here is lost when it is generated again.
 */

namespace RealtimeRegister\Model;

/**
 * The domain status:
* `OK` - Ok
* `INACTIVE` - Inactive
* `PENDING_TRANSFER` - Pending transfer
* `PENDING_RENEW` - Pending renew
* `PENDING_UPDATE` - Pending update
* `DELETE_REQUESTED` - Delete requested
* `PENDING_DELETE` - Pending delete
* `ADD_PERIOD` - Add period
* `RENEW_PERIOD` - Renew period
* `AUTO_RENEW_PERIOD` - Auto renew period
* `TRANSFER_PERIOD` - Transfer period
* `REDEMPTION_PERIOD` - Redemption period
* `PENDING_RESTORE` - Pending restore
* `CLIENT_HOLD` - Client hold
* `CLIENT_DELETE_PROHIBITED` - Client delete prohibited
* `CLIENT_UPDATE_PROHIBITED` - Client update prohibited
* `CLIENT_RENEW_PROHIBITED` - Client renew prohibited
* `CLIENT_TRANSFER_PROHIBITED` - Client transfer prohibited
* `REGISTRAR_HOLD` - Registrar hold
* `REGISTRAR_DELETE_PROHIBITED` - Registrar delete prohibited
* `REGISTRAR_UPDATE_PROHIBITED` - Registrar update prohibited
* `REGISTRAR_RENEW_PROHIBITED` - Registrar renew prohibited
* `REGISTRAR_TRANSFER_PROHIBITED` - Registrar transfer prohibited
* `SERVER_HOLD` - Server hold
* `SERVER_DELETE_PROHIBITED` - Server delete prohibited
* `SERVER_UPDATE_PROHIBITED` - Server update prohibited
* `SERVER_RENEW_PROHIBITED` - Server renew prohibited
* `SERVER_TRANSFER_PROHIBITED` - Server transfer prohibited
* `PENDING_VALIDATION` - Domain pending registrant validation
* `PRIVACY_PROTECT_PROHIBITED` - Privacy protect prohibited
* `EXPIRED` - Domain has expired
* `IRTPC_TRANSFER_PROHIBITED` - Transfer prohibited due to IRTP-C
 *
 */
enum DomainStatus: string
{
    case OK = 'OK';

    case INACTIVE = 'INACTIVE';

    case PENDING_TRANSFER = 'PENDING_TRANSFER';

    case CLIENT_TRANSFER_PROHIBITED = 'CLIENT_TRANSFER_PROHIBITED';

    case SERVER_TRANSFER_PROHIBITED = 'SERVER_TRANSFER_PROHIBITED';

    case REGISTRAR_TRANSFER_PROHIBITED = 'REGISTRAR_TRANSFER_PROHIBITED';

    case PENDING_RENEW = 'PENDING_RENEW';

    case CLIENT_RENEW_PROHIBITED = 'CLIENT_RENEW_PROHIBITED';

    case SERVER_RENEW_PROHIBITED = 'SERVER_RENEW_PROHIBITED';

    case REGISTRAR_RENEW_PROHIBITED = 'REGISTRAR_RENEW_PROHIBITED';

    case PENDING_UPDATE = 'PENDING_UPDATE';

    case CLIENT_UPDATE_PROHIBITED = 'CLIENT_UPDATE_PROHIBITED';

    case SERVER_UPDATE_PROHIBITED = 'SERVER_UPDATE_PROHIBITED';

    case REGISTRAR_UPDATE_PROHIBITED = 'REGISTRAR_UPDATE_PROHIBITED';

    case CLIENT_HOLD = 'CLIENT_HOLD';

    case SERVER_HOLD = 'SERVER_HOLD';

    case REGISTRAR_HOLD = 'REGISTRAR_HOLD';

    case DELETE_REQUESTED = 'DELETE_REQUESTED';

    case ADD_PERIOD = 'ADD_PERIOD';

    case AUTO_RENEW_PERIOD = 'AUTO_RENEW_PERIOD';

    case RENEW_PERIOD = 'RENEW_PERIOD';

    case TRANSFER_PERIOD = 'TRANSFER_PERIOD';

    case REDEMPTION_PERIOD = 'REDEMPTION_PERIOD';

    case PENDING_RESTORE = 'PENDING_RESTORE';

    case PENDING_DELETE = 'PENDING_DELETE';

    case CLIENT_DELETE_PROHIBITED = 'CLIENT_DELETE_PROHIBITED';

    case SERVER_DELETE_PROHIBITED = 'SERVER_DELETE_PROHIBITED';

    case REGISTRAR_DELETE_PROHIBITED = 'REGISTRAR_DELETE_PROHIBITED';

    case PENDING_VALIDATION = 'PENDING_VALIDATION';

    case PRIVACY_PROTECT_PROHIBITED = 'PRIVACY_PROTECT_PROHIBITED';

    case EXPIRED = 'EXPIRED';

    case IRTPC_TRANSFER_PROHIBITED = 'IRTPC_TRANSFER_PROHIBITED';

    /**
     * A value the api sent that this version of the client does not know: an answer holding
     * one still reads, with this case in its place. It is no value to send - a request that
     * carries it is refused before it goes out.
     */
    case UNRECOGNIZED = '(unrecognized)';
}


