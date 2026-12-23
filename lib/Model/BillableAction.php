<?php
/**
 * Realtime Register api client for php - api version 2.18.1.
 *
 * Generated from the api's OpenAPI document; a change made here is lost when it is generated again.
 */

namespace RealtimeRegister\Model;

enum BillableAction: string
{
    case CREATE = 'CREATE';

    case TRANSFER = 'TRANSFER';

    case RENEW = 'RENEW';

    case RESTORE = 'RESTORE';

    case TRANSFER_RESTORE = 'TRANSFER_RESTORE';

    case UPDATE = 'UPDATE';

    case REGISTRANT_CHANGE = 'REGISTRANT_CHANGE';

    case PRIVACY_PROTECT = 'PRIVACY_PROTECT';

    case LOCAL_CONTACT = 'LOCAL_CONTACT';

    case NEGATIVE_MARKUP = 'NEGATIVE_MARKUP';

    case REQUEST = 'REQUEST';

    case EXTRA_WILDCARD = 'EXTRA_WILDCARD';

    case EXTRA_DOMAIN = 'EXTRA_DOMAIN';

    case REGISTRY_LOCK = 'REGISTRY_LOCK';

    case EXTRA_USER = 'EXTRA_USER';

    case EXTRA_BRAND = 'EXTRA_BRAND';

    case EXTRA_RECORDS = 'EXTRA_RECORDS';

    case ROUNDING_REMAINDER = 'ROUNDING_REMAINDER';

    case DOMAIN = 'DOMAIN';

    case WILDCARD = 'WILDCARD';

    /**
     * A value the api sent that this version of the client does not know: an answer holding
     * one still reads, with this case in its place. It is no value to send - a request that
     * carries it is refused before it goes out.
     */
    case UNRECOGNIZED = '(unrecognized)';
}


