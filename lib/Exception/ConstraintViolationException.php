<?php
/**
 * Realtime Register api client for php - api version 2.18.0.
 *
 * Generated from the api's OpenAPI document; a change made here is lost when it is generated again.
 */

namespace RealtimeRegister\Exception;

use RealtimeRegister\ApiException;
use RealtimeRegister\Model;

/**
 * The api answered `ConstraintViolationException`: getModel() is the body, a Model\ConstraintViolationDetails.
 */
class ConstraintViolationException extends ApiException
{
    private Model\ConstraintViolationDetails $model;

    /**
     * @param string[][]|null       $responseHeaders
     * @param \stdClass|string|null $responseBody
     */
    public function __construct(Model\ConstraintViolationDetails $model, $message = "", $code = 0, $responseHeaders = [], $responseBody = null)
    {
        parent::__construct($message, $code, $responseHeaders, $responseBody);
        $this->model = $model;
        $this->setResponseObject($model);
    }

    public function getModel(): Model\ConstraintViolationDetails
    {
        return $this->model;
    }
}
