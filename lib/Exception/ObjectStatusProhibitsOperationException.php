<?php
/**
 * Realtime Register api client for php - api version 2.18.1.
 *
 * Generated from the api's OpenAPI document; a change made here is lost when it is generated again.
 */

namespace RealtimeRegister\Exception;

use RealtimeRegister\ApiException;
use RealtimeRegister\Model;

/**
 * The api answered `ObjectStatusProhibitsOperation`: getModel() is the body, a Model\ObjectStatusProhibitsOperation.
 */
class ObjectStatusProhibitsOperationException extends ApiException
{
    private Model\ObjectStatusProhibitsOperation $model;

    /**
     * @param string[][]|null       $responseHeaders
     * @param \stdClass|string|null $responseBody
     */
    public function __construct(Model\ObjectStatusProhibitsOperation $model, $message = "", $code = 0, $responseHeaders = [], $responseBody = null)
    {
        parent::__construct($message, $code, $responseHeaders, $responseBody);
        $this->model = $model;
        $this->setResponseObject($model);
    }

    public function getModel(): Model\ObjectStatusProhibitsOperation
    {
        return $this->model;
    }
}
