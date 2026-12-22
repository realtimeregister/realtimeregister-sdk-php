<?php
/**
 * Realtime Register api client for php - api version 2.18.0.
 *
 * Generated from the api's OpenAPI document; a change made here is lost when it is generated again.
 */

namespace RealtimeRegister\Model;

/**
 * The way a process can be resumed:
* `PROVIDER` - Provider
* `TIMER` - Timer
* `MANUAL` - Manual
* `INTERNAL` - Internal
* `RESEND` - Resend is allowed
* `CANCEL` - Cancel is allowed
 *
 */
enum ResumeType: string
{
    case PROVIDER = 'PROVIDER';

    case TIMER = 'TIMER';

    case MANUAL = 'MANUAL';

    case INTERNAL = 'INTERNAL';

    case RESEND = 'RESEND';

    case CANCEL = 'CANCEL';

    /**
     * A value the api sent that this version of the client does not know: an answer holding
     * one still reads, with this case in its place. It is no value to send - a request that
     * carries it is refused before it goes out.
     */
    case UNRECOGNIZED = '(unrecognized)';
}


