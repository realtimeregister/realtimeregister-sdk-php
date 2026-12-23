<?php
/**
 * Realtime Register api client for php - api version 2.18.1.
 *
 * Generated from the api's OpenAPI document; a change made here is lost when it is generated again.
 */

namespace RealtimeRegister\Model;

/**
 * Indication of the data publicly exposed over whois, port 43 and web:
* `NONE` - No registrant data is exposed
* `LIMITED` - Part of the registrant data is exposed
* `FULL` - All registrant data is exposed
* `UNKNOWN` - The exposure is not known
 *
 */
enum WhoisExposure: string
{
    case NONE = 'NONE';

    case LIMITED = 'LIMITED';

    case FULL = 'FULL';

    case UNKNOWN = 'UNKNOWN';

    /**
     * A value the api sent that this version of the client does not know: an answer holding
     * one still reads, with this case in its place. It is no value to send - a request that
     * carries it is refused before it goes out.
     */
    case UNRECOGNIZED = '(unrecognized)';
}


