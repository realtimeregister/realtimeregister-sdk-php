<?php
/**
 * Realtime Register api client for php - api version 2.18.1.
 *
 * Generated from the api's OpenAPI document; a change made here is lost when it is generated again.
 */

namespace RealtimeRegister\Model;

/**
 * Categorization specific to GDPR compliance:
* `EU_BASED` - The registry is based in the EU
* `ADEQUACY` - The registry is in a country with an adequacy decision
* `DATA_EXPORT` - Data is exported outside the EU
* `UNKNOWN` - The category is not known
 *
 */
enum GdprCategory: string
{
    case EU_BASED = 'EU_BASED';

    case ADEQUACY = 'ADEQUACY';

    case DATA_EXPORT = 'DATA_EXPORT';

    case UNKNOWN = 'UNKNOWN';

    /**
     * A value the api sent that this version of the client does not know: an answer holding
     * one still reads, with this case in its place. It is no value to send - a request that
     * carries it is refused before it goes out.
     */
    case UNRECOGNIZED = '(unrecognized)';
}


