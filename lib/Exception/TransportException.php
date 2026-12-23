<?php
/**
 * Realtime Register api client for php - api version 2.18.1.
 *
 * Generated from the api's OpenAPI document; a change made here is lost when it is generated again.
 */

namespace RealtimeRegister\Exception;

use RealtimeRegister\ApiException;

/**
 * No answer came back: a refused connection, a failed DNS lookup or TLS handshake, a
 * deadline that ran out, a stream that dropped or stalled. There is no status (getCode() is
 * 0) and no body; getPrevious() is guzzle's exception, with the details of what failed.
 *
 * Whether a command was carried out is unknown when its answer was lost on the way back:
 * look before sending it again.
 */
class TransportException extends ApiException
{
    public function __construct(string $message, \Throwable $previous)
    {
        parent::__construct($message, 0, null, null, $previous);
    }
}
