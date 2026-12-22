<?php
/**
 * Realtime Register api client for php - api version 2.18.0.
 *
 * Generated from the api's OpenAPI document; a change made here is lost when it is generated again.
 */

namespace RealtimeRegister\Model;

/**
 * A feature that can be enabled for a customer
 */
enum CustomerFeature: string
{
    case DOMAIN_ADD_PERIOD = 'DOMAIN_ADD_PERIOD';

    case DOMAIN_RENEW_PERIOD = 'DOMAIN_RENEW_PERIOD';

    case DOMAIN_AUTO_RENEW_PERIOD = 'DOMAIN_AUTO_RENEW_PERIOD';

    case DOMAIN_TRANSFER_PERIOD = 'DOMAIN_TRANSFER_PERIOD';

    case DOMAIN_EXCLUDE_PARKING = 'DOMAIN_EXCLUDE_PARKING';

    case DOMAIN_EXCLUDE_AFTERMARKET = 'DOMAIN_EXCLUDE_AFTERMARKET';

    /**
     * A value the api sent that this version of the client does not know: an answer holding
     * one still reads, with this case in its place. It is no value to send - a request that
     * carries it is refused before it goes out.
     */
    case UNRECOGNIZED = '(unrecognized)';
}


