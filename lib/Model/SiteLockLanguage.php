<?php
/**
 * Realtime Register api client for php - api version 2.18.1.
 *
 * Generated from the api's OpenAPI document; a change made here is lost when it is generated again.
 */

namespace RealtimeRegister\Model;

/**
 * Language for SiteLock content.
 */
enum SiteLockLanguage: string
{
    case EN = 'EN';

    case DE = 'DE';

    case ES = 'ES';

    case FR = 'FR';

    case NL = 'NL';

    case IT = 'IT';

    case PT = 'PT';

    case EL = 'EL';

    case JP = 'JP';

    case ZH = 'ZH';

    /**
     * A value the api sent that this version of the client does not know: an answer holding
     * one still reads, with this case in its place. It is no value to send - a request that
     * carries it is refused before it goes out.
     */
    case UNRECOGNIZED = '(unrecognized)';
}


