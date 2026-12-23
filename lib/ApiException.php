<?php
/**
 * Realtime Register api client for php - api version 2.18.1.
 *
 * Generated from the api's OpenAPI document; a change made here is lost when it is generated again.
 */

namespace RealtimeRegister;

use Exception;
use stdClass;

/**
 * A call that failed: the api answered an error status (getCode() is the status), or - a
 * TransportException - no answer came back at all (getCode() is 0). An error the api names
 * in its body is raised as the class of its type in \RealtimeRegister\Exception, an
 * ApiException too: ObjectExistsException, ValidationException and so on.
 */
class ApiException extends Exception
{
    /**
     * The HTTP body of the server response either as Json or string.
     *
     * @var stdClass|string|null
     */
    protected stdClass|string|null $responseBody;

    /**
     * The HTTP header of the server response.
     *
     * @var string[][]|null
     */
    protected ?array $responseHeaders;

    /**
     * The deserialized response object
     *
     * @var mixed
     */
    protected mixed $responseObject = null;

    /**
     * Constructor
     *
     * @param string                $message         Error message
     * @param int                   $code            HTTP status code
     * @param string[][]|null       $responseHeaders HTTP response header
     * @param stdClass|string|null  $responseBody    HTTP decoded body of the server response either as stdClass or string
     * @param \Throwable|null       $previous        what caused it, when it is not the api's answer
     */
    public function __construct(string $message = "", int $code = 0, ?array $responseHeaders = [], stdClass|string|null $responseBody = null, ?\Throwable $previous = null)
    {
        parent::__construct($message, $code, $previous);
        $this->responseHeaders = $responseHeaders;
        $this->responseBody = $responseBody;
    }

    /**
     * Gets the HTTP response header
     *
     * @return string[][]|null HTTP response header
     */
    public function getResponseHeaders(): ?array
    {
        return $this->responseHeaders;
    }

    /**
     * The id of the process the failed call belongs to, from the response's `X-Process-Id`
     * header - the reference support needs. Read off every error response, whatever the
     * status and operation: whether the api sends it depends on how far the request got
     * before it failed, not on the status code. Null when the response carried none (the
     * call was refused before a process existed) or no response came back at all.
     */
    public function getProcessId(): ?int
    {
        return ProcessResponse::processIdFrom($this->responseHeaders);
    }

    /**
     * The error the api sent, its body read as an SrsError: `type` and `message`. The class
     * of each error type in \RealtimeRegister\Exception (ObjectExistsException, ...) types
     * it as the model of that type. Null when the body was empty, not json or not an api error.
     */
    public function getModel(): ?Model\SrsError
    {
        return $this->responseObject instanceof Model\SrsError ? $this->responseObject : null;
    }

    /**
     * Gets the HTTP body of the server response either as Json or string
     *
     * @return stdClass|string|null HTTP body of the server response either as \stdClass or string
     */
    public function getResponseBody(): stdClass|string|null
    {
        return $this->responseBody;
    }

    /**
     * Sets the deserialized response object (during deserialization)
     *
     * @internal the client sets it when it raises the exception
     *
     * @param mixed $obj Deserialized response object
     *
     * @return void
     */
    public function setResponseObject(mixed $obj): void
    {
        $this->responseObject = $obj;
    }

    /**
     * Gets the deserialized response object (during deserialization)
     *
     * @return mixed the deserialized response object
     */
    public function getResponseObject(): mixed
    {
        return $this->responseObject;
    }
}
