<?php
/**
 * Realtime Register api client for php - api version 2.18.0.
 *
 * Generated from the api's OpenAPI document; a change made here is lost when it is generated again.
 */

namespace RealtimeRegister\Exception;

use RealtimeRegister\ApiException;

/**
 * HTTP 429: the command was not run, because the customer's concurrent command limit was
 * reached - as many of its commands were already running as the limit allows, and the queue
 * that waits for one of them to finish was full too.
 *
 * Nothing was done (getProcessId() is null: no process was created), so it is safe to send
 * the same call again once a running command finishes. The api sends no body and no
 * `Retry-After` with it, and the client does not resend on its own. Raised for the status
 * alone, on any method and whatever the body; the code, headers and body are there as on
 * any ApiException.
 */
class TooManyRequestsException extends ApiException
{
}
