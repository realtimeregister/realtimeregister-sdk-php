<?php
/**
 * Realtime Register api client for php - api version 2.18.1.
 *
 * Generated from the api's OpenAPI document; a change made here is lost when it is generated again.
 */

namespace RealtimeRegister\Model;

/**
 * The SSL certificate provider.
 */
enum SslProvider: string
{
    case XOLPHIN = 'XOLPHIN';

    case SECTIGO = 'SECTIGO';

    case DIGICERT = 'DIGICERT';

    case DIGICERT_2 = 'DIGICERT_2';

    case DIGICERT_3 = 'DIGICERT_3';

    case DIGICERT_4 = 'DIGICERT_4';

    case DIGICERT_5 = 'DIGICERT_5';

    case MOCKUP = 'MOCKUP';

    case EXTERNAL = 'EXTERNAL';

    /**
     * A value the api sent that this version of the client does not know: an answer holding
     * one still reads, with this case in its place. It is no value to send - a request that
     * carries it is refused before it goes out.
     */
    case UNRECOGNIZED = '(unrecognized)';
}


