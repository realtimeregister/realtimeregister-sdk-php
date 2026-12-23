<?php
/**
 * Realtime Register api client for php - api version 2.18.1.
 *
 * Generated from the api's OpenAPI document; a change made here is lost when it is generated again.
 */

namespace RealtimeRegister\Model;

/**
 * A feature supported for the TLD:
* `CREATE` - Create is supported for the TLD
* `RENEW` - Explicit renew is supported by the registry. For registries that do not support explicit renewal we allow domains to be renewed up to one month in advance of expiry.
* `TRANSFER` - Transfer is supported for the TLD
* `RESTORE` - Restore is supported for the TLD
* `UPDATE` - Update is supported for the TLD
* `PRIVACY_PROTECT` - Privacy protect is supported for the TLD
* `PUSH_TRANSFER` - Push transfer is supported for the TLD
* `LOCAL_CONTACT` - A local contact is available for the TLD
* `REGISTRY_LOCK` - Registry lock is supported for the TLD
* `DELETE` - Delete is supported for the TLD
 *
 */
enum TldFeature: string
{
    case CREATE = 'CREATE';

    case RENEW = 'RENEW';

    case TRANSFER = 'TRANSFER';

    case RESTORE = 'RESTORE';

    case UPDATE = 'UPDATE';

    case PRIVACY_PROTECT = 'PRIVACY_PROTECT';

    case PUSH_TRANSFER = 'PUSH_TRANSFER';

    case LOCAL_CONTACT = 'LOCAL_CONTACT';

    case REGISTRY_LOCK = 'REGISTRY_LOCK';

    case DELETE = 'DELETE';

    /**
     * A value the api sent that this version of the client does not know: an answer holding
     * one still reads, with this case in its place. It is no value to send - a request that
     * carries it is refused before it goes out.
     */
    case UNRECOGNIZED = '(unrecognized)';
}


