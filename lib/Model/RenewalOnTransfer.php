<?php
/**
 * Realtime Register api client for php - api version 2.18.0.
 *
 * Generated from the api's OpenAPI document; a change made here is lost when it is generated again.
 */

namespace RealtimeRegister\Model;

/**
 * Indicates if a renewal is charged when a transfer is initiated:
* `RENEW_UNLESS_GRACE` - A renewal is charged unless the domain is in a grace period
* `NEW_PERIOD` - A new period is added and charged
* `NO_CHANGE` - The expiry date does not change and nothing is charged
* `RENEWAL` - A renewal is always charged
 *
 */
enum RenewalOnTransfer: string
{
    case RENEW_UNLESS_GRACE = 'RENEW_UNLESS_GRACE';

    case NEW_PERIOD = 'NEW_PERIOD';

    case NO_CHANGE = 'NO_CHANGE';

    case RENEWAL = 'RENEWAL';

    /**
     * A value the api sent that this version of the client does not know: an answer holding
     * one still reads, with this case in its place. It is no value to send - a request that
     * carries it is refused before it goes out.
     */
    case UNRECOGNIZED = '(unrecognized)';
}


