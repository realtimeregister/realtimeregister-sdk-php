<?php
/**
 * Realtime Register api client for php - api version 2.18.1.
 *
 * Generated from the api's OpenAPI document; a change made here is lost when it is generated again.
 */

namespace RealtimeRegister\Model;

/**
 * Type of external provider.
 */
enum ProviderType: string
{
    case REGISTRY = 'REGISTRY';

    case SSL_PROVIDER = 'SSL_PROVIDER';

    case DNS_PROVIDER = 'DNS_PROVIDER';

    case SITELOCK = 'SITELOCK';

    /**
     * A value the api sent that this version of the client does not know: an answer holding
     * one still reads, with this case in its place. It is no value to send - a request that
     * carries it is refused before it goes out.
     */
    case UNRECOGNIZED = '(unrecognized)';
}


