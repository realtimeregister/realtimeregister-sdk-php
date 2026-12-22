<?php
/**
 * Realtime Register api client for php - api version 2.18.0.
 *
 * Generated from the api's OpenAPI document; a change made here is lost when it is generated again.
 */

namespace RealtimeRegister\Model;

/**
 * The status of the ACME subscription
* `ACTIVE` - ACME subscription is active
* `SUSPENDED` - ACME subscription is suspended
* `PENDING_ORGANIZATION_VALIDATION` - ACME subscription is pending completion of organization validation
* `REVOKED` - ACME subscription is revoked
 *
 */
enum AcmeSubscriptionStatus: string
{
    case ACTIVE = 'ACTIVE';

    case SUSPENDED = 'SUSPENDED';

    case PENDING_ORGANIZATION_VALIDATION = 'PENDING_ORGANIZATION_VALIDATION';

    case REVOKED = 'REVOKED';

    /**
     * A value the api sent that this version of the client does not know: an answer holding
     * one still reads, with this case in its place. It is no value to send - a request that
     * carries it is refused before it goes out.
     */
    case UNRECOGNIZED = '(unrecognized)';
}


