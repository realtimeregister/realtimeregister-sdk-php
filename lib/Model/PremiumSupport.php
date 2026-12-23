<?php
/**
 * Realtime Register api client for php - api version 2.18.1.
 *
 * Generated from the api's OpenAPI document; a change made here is lost when it is generated again.
 */

namespace RealtimeRegister\Model;

/**
 * Type of premium support the TLD offers:
* `NO` - Premium domains are not supported
* `REGULAR` - Premium domains are supported
* `CREATE_ONLY` - Premium pricing only applies on create
* `TRANSFER_FROM_REGISTRY` - Premium pricing is retrieved from the registry on transfer
 *
 */
enum PremiumSupport: string
{
    case NO = 'NO';

    case REGULAR = 'REGULAR';

    case CREATE_ONLY = 'CREATE_ONLY';

    case TRANSFER_FROM_REGISTRY = 'TRANSFER_FROM_REGISTRY';

    /**
     * A value the api sent that this version of the client does not know: an answer holding
     * one still reads, with this case in its place. It is no value to send - a request that
     * carries it is refused before it goes out.
     */
    case UNRECOGNIZED = '(unrecognized)';
}


