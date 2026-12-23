<?php
/**
 * Realtime Register api client for php - api version 2.18.1.
 *
 * Generated from the api's OpenAPI document; a change made here is lost when it is generated again.
 */

namespace RealtimeRegister\Model;

/**
 * Language of a certificate request.
 */
enum CertificateRequestLanguage: string
{
    case EN = 'EN';

    case NL = 'NL';

    case FR = 'FR';

    case CN = 'CN';

    case DE = 'DE';

    case IT = 'IT';

    case JP = 'JP';

    case KR = 'KR';

    case PT = 'PT';

    case RU = 'RU';

    case ES = 'ES';

    case DK = 'DK';

    case SV = 'SV';

    case TR = 'TR';

    /**
     * A value the api sent that this version of the client does not know: an answer holding
     * one still reads, with this case in its place. It is no value to send - a request that
     * carries it is refused before it goes out.
     */
    case UNRECOGNIZED = '(unrecognized)';
}


