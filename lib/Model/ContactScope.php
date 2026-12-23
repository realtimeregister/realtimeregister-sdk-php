<?php
/**
 * Realtime Register api client for php - api version 2.18.1.
 *
 * Generated from the api's OpenAPI document; a change made here is lost when it is generated again.
 */

namespace RealtimeRegister\Model;

/**
 * The scope for the usage of a contact:
* `REGISTRY` - The contact is stored at the registry
* `REGISTRY_PARTIAL` - Part of the contact is stored at the registry
* `REGISTRAR` - The contact is only stored at the registrar
* `IGNORED` - The contact is not used
 *
 */
enum ContactScope: string
{
    case REGISTRY = 'REGISTRY';

    case REGISTRY_PARTIAL = 'REGISTRY_PARTIAL';

    case REGISTRAR = 'REGISTRAR';

    case IGNORED = 'IGNORED';

    /**
     * A value the api sent that this version of the client does not know: an answer holding
     * one still reads, with this case in its place. It is no value to send - a request that
     * carries it is refused before it goes out.
     */
    case UNRECOGNIZED = '(unrecognized)';
}


