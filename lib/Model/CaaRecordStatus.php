<?php
/**
 * Realtime Register api client for php - api version 2.18.1.
 *
 * Generated from the api's OpenAPI document; a change made here is lost when it is generated again.
 */

namespace RealtimeRegister\Model;

enum CaaRecordStatus: string
{
    case UNKNOWN = 'UNKNOWN';

    case VALID = 'VALID';

    case INVALID = 'INVALID';

    case WAITING = 'WAITING';

    case _EMPTY = 'EMPTY';

    case TIMEOUT = 'TIMEOUT';

    case UNRECOGNIZED_CRITICAL_TAG = 'UNRECOGNIZED_CRITICAL_TAG';

    case MALFORMED_RESPONSE = 'MALFORMED_RESPONSE';

    /**
     * A value the api sent that this version of the client does not know: an answer holding
     * one still reads, with this case in its place. It is no value to send - a request that
     * carries it is refused before it goes out.
     */
    case UNRECOGNIZED = '(unrecognized)';
}


