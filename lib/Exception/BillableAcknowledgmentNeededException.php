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
 * The api answered `BillableAcknowledgmentNeededException`: getModel() is the body, a Model\BillableAcknowledgmentNeededDetails.
 */
class BillableAcknowledgmentNeededException extends ApiException
{
    private Model\BillableAcknowledgmentNeededDetails $model;

    /**
     * @param string[][]|null       $responseHeaders
     * @param \stdClass|string|null $responseBody
     */
    public function __construct(Model\BillableAcknowledgmentNeededDetails $model, $message = "", $code = 0, $responseHeaders = [], $responseBody = null)
    {
        parent::__construct($message, $code, $responseHeaders, $responseBody);
        $this->model = $model;
        $this->setResponseObject($model);
    }

    public function getModel(): Model\BillableAcknowledgmentNeededDetails
    {
        return $this->model;
    }
}
