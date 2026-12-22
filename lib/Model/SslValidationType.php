<?php
/**
 * Realtime Register api client for php - api version 2.18.0.
 *
 * Generated from the api's OpenAPI document; a change made here is lost when it is generated again.
 */

namespace RealtimeRegister\Model;

/**
 * Validation level of an SSL certificate.
 */
enum SslValidationType: string
{
    case DOMAIN_VALIDATION = 'DOMAIN_VALIDATION';

    case ORGANIZATION_VALIDATION = 'ORGANIZATION_VALIDATION';

    case EXTENDED_VALIDATION = 'EXTENDED_VALIDATION';

    /**
     * A value the api sent that this version of the client does not know: an answer holding
     * one still reads, with this case in its place. It is no value to send - a request that
     * carries it is refused before it goes out.
     */
    case UNRECOGNIZED = '(unrecognized)';
}


