<?php
/**
 * Realtime Register api client for php - api version 2.18.1.
 *
 * Generated from the api's OpenAPI document; a change made here is lost when it is generated again.
 */

namespace RealtimeRegister\Model;

enum RegistryStatus: string
{
    case CLIENT_APPROVED = 'CLIENT_APPROVED';

    case CLIENT_CANCELLED = 'CLIENT_CANCELLED';

    case CLIENT_REJECTED = 'CLIENT_REJECTED';

    case SERVER_REJECTED = 'SERVER_REJECTED';

    case PENDING = 'PENDING';

    case SERVER_APPROVED = 'SERVER_APPROVED';

    case SERVER_CANCELLED = 'SERVER_CANCELLED';

    case APPROVAL_REQUIRED = 'APPROVAL_REQUIRED';

    case APPROVAL_REQUESTED = 'APPROVAL_REQUESTED';

    case COMPLETED = 'COMPLETED';

    case FAILED = 'FAILED';

    case CANCELLED = 'CANCELLED';

    case RESTORE_REPORT_REQUIRED = 'RESTORE_REPORT_REQUIRED';

    /**
     * A value the api sent that this version of the client does not know: an answer holding
     * one still reads, with this case in its place. It is no value to send - a request that
     * carries it is refused before it goes out.
     */
    case UNRECOGNIZED = '(unrecognized)';
}


