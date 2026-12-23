<?php
/**
 * Realtime Register api client for php - api version 2.18.1.
 *
 * Generated from the api's OpenAPI document; a change made here is lost when it is generated again.
 */

namespace RealtimeRegister\Model;

/**
 * An optional feature of an SSL product.
 */
enum SslProductFeature: string
{
    case REISSUE = 'REISSUE';

    case WILDCARD = 'WILDCARD';

    case WWW_INCLUDED = 'WWW_INCLUDED';

    case NON_WWW_INCLUDED = 'NON_WWW_INCLUDED';

    case OCSP_MUST_STAPLE = 'OCSP_MUST_STAPLE';

    /**
     * A value the api sent that this version of the client does not know: an answer holding
     * one still reads, with this case in its place. It is no value to send - a request that
     * carries it is refused before it goes out.
     */
    case UNRECOGNIZED = '(unrecognized)';
}


