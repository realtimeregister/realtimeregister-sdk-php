<?php
/**
 * Realtime Register api client for php - api version 2.18.0.
 *
 * Generated from the api's OpenAPI document; a change made here is lost when it is generated again.
 */

namespace RealtimeRegister\Exception;

use RealtimeRegister\ApiException;
use RealtimeRegister\Model;
use RealtimeRegister\ObjectSerializer;

/**
 * Raises a failed call as the exception class of its error type.
 *
 * The api's error body is an `SrsError` discriminated by its `type`. Whatever the status -
 * declared by the operation or not, 4xx or 5xx - a body that reads as one is raised as the
 * class of its type, an ApiException, with getModel() typed as the model of that type:
 * ObjectExists is ObjectExistsException, getModel() an ObjectExists. A class is named after
 * the api type without a trailing `Error` or `Exception` of its own, plus `Exception`; the body it carries
 * is a model in RealtimeRegister\Model.
 *
 * A type this client does not know yet is a plain ApiException with the base SrsError model.
 *
 * @internal
 */
final class ExceptionFactory
{
    /** The exception class of each api error type, by the value of its `type`. */
    private const CLASSES = [
        'AuthcodeInvalidError' => AuthcodeInvalidException::class,
        'BillableAcknowledgmentNeededException' => BillableAcknowledgmentNeededException::class,
        'ConstraintViolationException' => ConstraintViolationException::class,
        'ContactUpdateValidationError' => ContactUpdateValidationException::class,
        'DepositTooSmallException' => DepositTooSmallException::class,
        'DnsConfigurationException' => DnsConfigurationException::class,
        'InsufficientCreditException' => InsufficientCreditException::class,
        'InternalSRSError' => InternalSRSException::class,
        'InvalidCSRException' => InvalidCSRException::class,
        'InvalidMessage' => InvalidMessageException::class,
        'NoContractException' => NoContractException::class,
        'ObjectDoesNotExist' => ObjectDoesNotExistException::class,
        'ObjectExists' => ObjectExistsException::class,
        'ObjectStatusProhibitsOperation' => ObjectStatusProhibitsOperationException::class,
        'ProcessError' => ProcessException::class,
        'ProcessStatusProhibitsResume' => ProcessStatusProhibitsResumeException::class,
        'ProviderConnectionError' => ProviderConnectionException::class,
        'ProviderUnavailable' => ProviderUnavailableException::class,
        'UnrecognizedPropertyException' => UnrecognizedPropertyException::class,
        'UnsupportedTld' => UnsupportedTldException::class,
        'ValidationError' => ValidationException::class,
    ];

    /**
     * The exception for a failed response whose body reads as an SrsError: the class of its
     * type, or a plain ApiException carrying the base SrsError for a type this client does not
     * know. Null when the body is empty, not json or not an SrsError.
     *
     * A 429 is a TooManyRequestsException whatever its body, the SrsError on it if it has one.
     *
     * @param string[][]|null $headers
     */
    public static function fromBody(string $message, int $code, ?array $headers, ?string $body): ?ApiException
    {
        $model = self::srsError($headers, $body);
        if ($code === 429) {
            // the concurrency limit, by the status alone: whatever a proxy put in the body
            $exception = new TooManyRequestsException($message, $code, $headers, $body);
            if ($model !== null) {
                $exception->setResponseObject($model);
            }
            return $exception;
        }
        if ($model === null) {
            return null;
        }
        $class = self::CLASSES[$model->getType()] ?? null;
        if ($class !== null) {
            try {
                return new $class($model, $message, $code, $headers, $body);
            } catch (\TypeError $e) {
                // the body named a type its model could not be read as: the base, as below
            }
        }
        $exception = new ApiException($message, $code, $headers, $body);
        $exception->setResponseObject($model);
        return $exception;
    }

    /**
     * The body read as an SrsError, null when it is empty, not json or not an SrsError.
     *
     * @param string[][]|null $headers
     */
    private static function srsError(?array $headers, ?string $body): ?Model\SrsError
    {
        if ($body === null || $body === '') {
            return null;
        }
        try {
            $data = json_decode($body, false, 512, JSON_THROW_ON_ERROR);
            if (!$data instanceof \stdClass || !isset($data->type) || !is_string($data->type)) {
                return null;
            }
        } catch (\JsonException $e) {
            return null;
        }
        try {
            return ObjectSerializer::deserializeLeniently($data, '\RealtimeRegister\Model\SrsError', $headers);
        } catch (\InvalidArgumentException | \TypeError $e) {
            // a known type whose own fields do not read still has the base's type and message
            return new Model\SrsError(
                $data->type,
                isset($data->message) && is_string($data->message) ? $data->message : null,
            );
        }
    }
}
