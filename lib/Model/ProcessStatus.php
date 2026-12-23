<?php
/**
 * Realtime Register api client for php - api version 2.18.1.
 *
 * Generated from the api's OpenAPI document; a change made here is lost when it is generated again.
 */

namespace RealtimeRegister\Model;

/**
 * The status of the process:
* `NEW` - New
* `VALIDATED` - Validated
* `RUNNING` - Running
* `COMPLETED` - Completed
* `INVALID` - Invalid
* `CANCELLED` - Cancelled
* `FAILED` - Failed
* `IN_DOUBT` - In unresolved error state
* `SCHEDULED` - Scheduled
* `SUSPENDED` - Suspended
 *
 */
enum ProcessStatus: string
{
    case _NEW = 'NEW';

    case VALIDATED = 'VALIDATED';

    case RUNNING = 'RUNNING';

    case COMPLETED = 'COMPLETED';

    case INVALID = 'INVALID';

    case CANCELLED = 'CANCELLED';

    case FAILED = 'FAILED';

    case IN_DOUBT = 'IN_DOUBT';

    case SCHEDULED = 'SCHEDULED';

    case SUSPENDED = 'SUSPENDED';

    /**
     * A value the api sent that this version of the client does not know: an answer holding
     * one still reads, with this case in its place. It is no value to send - a request that
     * carries it is refused before it goes out.
     */
    case UNRECOGNIZED = '(unrecognized)';
}


