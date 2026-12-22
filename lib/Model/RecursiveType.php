<?php
/**
 * Realtime Register api client for php - api version 2.18.0.
 *
 * Generated from the api's OpenAPI document; a change made here is lost when it is generated again.
 */

namespace RealtimeRegister\Model;

/**
 * The recursion type for recursive registry calls:
* `NONE` - No recursion
* `AUTHCODE` - No recursion, also no partial info when auth code is invalid
* `ALL` - All (Hosts & Contacts)
* `CONTACTS` - Contacts used on the domain are queried
* `HOSTS` - Child hosts of the domain are queried
 *
 */
enum RecursiveType: string
{
    case AUTHCODE = 'AUTHCODE';

    case NONE = 'NONE';

    case ALL = 'ALL';

    case CONTACTS = 'CONTACTS';

    case HOSTS = 'HOSTS';

    /**
     * A value the api sent that this version of the client does not know: an answer holding
     * one still reads, with this case in its place. It is no value to send - a request that
     * carries it is refused before it goes out.
     */
    case UNRECOGNIZED = '(unrecognized)';
}


