<?php
/**
 * Realtime Register api client for php - api version 2.18.1.
 *
 * Generated from the api's OpenAPI document; a change made here is lost when it is generated again.
 */

namespace RealtimeRegister\Model;

/**
 * Indicates for whom you are acting as a designated agent:
* `NONE` - Not acting as designated agent
* `OLD` - Designated agent for the old registrant
* `NEW` - Designated agent for the new registrant
* `BOTH` - Designated agent for both the old and the new registrant
 *
 */
enum ApprovalType: string
{
    case NONE = 'NONE';

    case OLD = 'OLD';

    case _NEW = 'NEW';

    case BOTH = 'BOTH';

    /**
     * A value the api sent that this version of the client does not know: an answer holding
     * one still reads, with this case in its place. It is no value to send - a request that
     * carries it is refused before it goes out.
     */
    case UNRECOGNIZED = '(unrecognized)';
}


