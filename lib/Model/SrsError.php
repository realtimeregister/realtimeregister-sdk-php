<?php
/**
 * Realtime Register api client for php - api version 2.18.1.
 *
 * Generated from the api's OpenAPI document; a change made here is lost when it is generated again.
 */

namespace RealtimeRegister\Model;

use JsonSerializable;
use InvalidArgumentException;
use ReturnTypeWillChange;
use RealtimeRegister\ObjectSerializer;

/**
 * Base type for all API error responses, discriminated by the 'type' field
 */
class SrsError implements ModelInterface, JsonSerializable
{
    /** @internal the property whose value names the subtype, read by the deserializer */
    public const DISCRIMINATOR = 'type';

    /** @internal the model each value of DISCRIMINATOR maps to, read by the deserializer */
    public const DISCRIMINATOR_MAPPING = [
        'AuthcodeInvalidError' => 'AuthcodeInvalidDetails',
        'BillableAcknowledgmentNeededException' => 'BillableAcknowledgmentNeededDetails',
        'ConstraintViolationException' => 'ConstraintViolationDetails',
        'ContactUpdateValidationError' => 'ContactUpdateValidationDetails',
        'DepositTooSmallException' => 'DepositTooSmallDetails',
        'DnsConfigurationException' => 'DnsConfigurationDetails',
        'InsufficientCreditException' => 'InsufficientCreditDetails',
        'InternalSRSError' => 'InternalSRSDetails',
        'InvalidCSRException' => 'InvalidCSRDetails',
        'InvalidMessage' => 'InvalidMessage',
        'NoContractException' => 'NoContractDetails',
        'ObjectDoesNotExist' => 'ObjectDoesNotExist',
        'ObjectExists' => 'ObjectExists',
        'ObjectStatusProhibitsOperation' => 'ObjectStatusProhibitsOperation',
        'ProcessError' => 'ProcessDetails',
        'ProcessStatusProhibitsResume' => 'ProcessStatusProhibitsResume',
        'ProviderConnectionError' => 'ProviderConnectionDetails',
        'ProviderUnavailable' => 'ProviderUnavailable',
        'UnrecognizedPropertyException' => 'UnrecognizedPropertyDetails',
        'UnsupportedTld' => 'UnsupportedTld',
        'ValidationError' => 'ValidationDetails',
    ];

    /**
     * The original name of the model.
     *
     * @var string
     */
    protected static string $openAPIModelName = 'SrsError';

    /**
     * Array of property to type mappings. Used for (de)serialization
     *
     * @var array<string, string>
     */
    protected static array $openAPITypes = [
        'type' => 'string',
        'message' => 'string'
    ];

    /**
     * Array of property to format mappings. Used for (de)serialization
     *
     * @var array<string, string|null>
     */
    protected static array $openAPIFormats = [
        'type' => null,
        'message' => null
    ];

    /**
     * Array of nullable properties. Used for (de)serialization
     *
     * @var array<string, bool>
     */
    protected static array $openAPINullables = [
        'type' => false,
        'message' => false
    ];

    /**
     * If a nullable field gets set to null, insert it here
     *
     * @var array<string, bool>
     */
    protected array $openAPINullablesSetToNull = [];

    /**
     * {@inheritdoc}
     *
     * @internal
     */
    public static function openAPITypes(): array
    {
        return self::$openAPITypes;
    }

    /**
     * {@inheritdoc}
     *
     * @internal
     */
    public static function openAPIFormats(): array
    {
        return self::$openAPIFormats;
    }

    /**
     * Array of nullable properties
     *
     * @return array<string, bool>
     */
    protected static function openAPINullables(): array
    {
        return self::$openAPINullables;
    }

    /**
     * Array of nullable field names deliberately set to null
     *
     * @return array<string, bool>
     */
    private function getOpenAPINullablesSetToNull(): array
    {
        return $this->openAPINullablesSetToNull;
    }

    /**
     * Setter - Array of nullable field names deliberately set to null
     *
     * @param array<string, bool> $openAPINullablesSetToNull
     */
    private function setOpenAPINullablesSetToNull(array $openAPINullablesSetToNull): void
    {
        $this->openAPINullablesSetToNull = $openAPINullablesSetToNull;
    }

    /**
     * The properties the api always sends: required, and not nullable.
     *
     * @var string[]
     */
    protected static array $openAPIRequired = [
        'type',
        'message',
    ];

    /**
     * The properties the api always sends, the inherited ones included.
     *
     * @return string[]
     */
    protected static function openAPIRequired(): array
    {
        return self::$openAPIRequired;
    }

    /**
     * The properties the api always sends that this model holds no value for, by wire name:
     * what a read refuses (ObjectSerializer::deserialize).
     *
     * @internal
     *
     * @return string[]
     */
    public function listMissingRequired(): array
    {
        $missing = [];
        foreach (static::openAPIRequired() as $property) {
            if (($this->container[$property] ?? null) === null) {
                $missing[] = static::attributeMap()[$property];
            }
        }
        return $missing;
    }

    /**
     * {@inheritdoc}
     *
     * @internal
     */
    public static function isNullable(string $property): bool
    {
        return self::openAPINullables()[$property] ?? false;
    }

    /**
     * {@inheritdoc}
     *
     * @internal
     */
    public function isNullableSetToNull(string $property): bool
    {
        return in_array($property, $this->getOpenAPINullablesSetToNull(), true);
    }

    /**
     * Array of attributes where the key is the local name,
     * and the value is the original name
     *
     * @var array<string, string>
     */
    protected static array $attributeMap = [
        'type' => 'type',
        'message' => 'message'
    ];

    /**
     * Array of attributes to setter functions (for deserialization of responses)
     *
     * @var array<string, string>
     */
    protected static array $setters = [
        'type' => 'setType',
        'message' => 'setMessage'
    ];

    /**
     * Array of attributes to getter functions (for serialization of requests)
     *
     * @var array<string, string>
     */
    protected static array $getters = [
        'type' => 'getType',
        'message' => 'getMessage'
    ];

    /**
     * {@inheritdoc}
     *
     * @internal
     */
    public static function attributeMap(): array
    {
        return self::$attributeMap;
    }

    /**
     * {@inheritdoc}
     *
     * @internal
     */
    public static function setters(): array
    {
        return self::$setters;
    }

    /**
     * {@inheritdoc}
     *
     * @internal
     */
    public static function getters(): array
    {
        return self::$getters;
    }

    /**
     * {@inheritdoc}
     *
     * @internal
     */
    public function getModelName(): string
    {
        return self::$openAPIModelName;
    }

    public const TYPE_AUTHCODE_INVALID_ERROR = 'AuthcodeInvalidError';
    public const TYPE_BILLABLE_ACKNOWLEDGMENT_NEEDED_EXCEPTION = 'BillableAcknowledgmentNeededException';
    public const TYPE_CONSTRAINT_VIOLATION_EXCEPTION = 'ConstraintViolationException';
    public const TYPE_CONTACT_UPDATE_VALIDATION_ERROR = 'ContactUpdateValidationError';
    public const TYPE_DEPOSIT_TOO_SMALL_EXCEPTION = 'DepositTooSmallException';
    public const TYPE_DNS_CONFIGURATION_EXCEPTION = 'DnsConfigurationException';
    public const TYPE_INSUFFICIENT_CREDIT_EXCEPTION = 'InsufficientCreditException';
    public const TYPE_INTERNAL_SRS_ERROR = 'InternalSRSError';
    public const TYPE_INVALID_CSR_EXCEPTION = 'InvalidCSRException';
    public const TYPE_INVALID_MESSAGE = 'InvalidMessage';
    public const TYPE_NO_CONTRACT_EXCEPTION = 'NoContractException';
    public const TYPE_OBJECT_DOES_NOT_EXIST = 'ObjectDoesNotExist';
    public const TYPE_OBJECT_EXISTS = 'ObjectExists';
    public const TYPE_OBJECT_STATUS_PROHIBITS_OPERATION = 'ObjectStatusProhibitsOperation';
    public const TYPE_PROCESS_ERROR = 'ProcessError';
    public const TYPE_PROCESS_STATUS_PROHIBITS_RESUME = 'ProcessStatusProhibitsResume';
    public const TYPE_PROVIDER_CONNECTION_ERROR = 'ProviderConnectionError';
    public const TYPE_PROVIDER_UNAVAILABLE = 'ProviderUnavailable';
    public const TYPE_UNRECOGNIZED_PROPERTY_EXCEPTION = 'UnrecognizedPropertyException';
    public const TYPE_UNSUPPORTED_TLD = 'UnsupportedTld';
    public const TYPE_VALIDATION_ERROR = 'ValidationError';

    /**
     * Associative array for storing property values
     *
     * @var array
     */
    protected array $container = [];

    /**
     * Pass what to set by name - `new SrsError(type: ...)` - and leave out what
     * stays unset: a property left unset is not sent, a getter of an unset one returns null
     * (or, for one the api always sends, throws a LogicException). Each value goes through
     * its setter, which checks it.
     *
     * @param string|null $type The type of error
     * @param string|null $message The textual error message
     */
    public function __construct(
        ?string $type = null,
        ?string $message = null,
    ) {
        // a property the caller did not set stays unset - never the spec's `default`, which
        // is what the api applies to a property it is not sent; the setter's doc names it
        $this->container['type'] ??= null;
        $this->container['message'] ??= null;
        if ($type !== null) {
            $this->setType($type);
        }
        if ($message !== null) {
            $this->setMessage($message);
        }
    }


    /**
     * The type of error
     *
     * @return string
     * @throws \LogicException when the model holds no type, which only a model built
     *         without it can lack
     */
    public function getType(): string
    {
        
        return $this->container['type'] ?? throw new \LogicException(sprintf('this %s holds no type, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets type.
     *
     * @param string $type The type of error
     *
     * @return $this
     */
    public function setType(string $type): static
    {
        if ($type === null) {
            throw new InvalidArgumentException('type of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['type'] = $type;

        return $this;
    }

    /**
     * The textual error message
     *
     * @return string
     * @throws \LogicException when the model holds no message, which only a model built
     *         without it can lack
     */
    public function getMessage(): string
    {
        
        return $this->container['message'] ?? throw new \LogicException(sprintf('this %s holds no message, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets message.
     *
     * @param string $message The textual error message
     *
     * @return $this
     */
    public function setMessage(string $message): static
    {
        if ($message === null) {
            throw new InvalidArgumentException('message of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['message'] = $message;

        return $this;
    }
    /**
     * Serializes the object to a value that can be serialized natively by json_encode().
     * @link https://www.php.net/manual/en/jsonserializable.jsonserialize.php
     *
     * @return mixed Returns data which can be serialized by json_encode(), which is a value
     * of any type other than a resource.
     */
    #[ReturnTypeWillChange]
    public function jsonSerialize(): mixed
    {
       return ObjectSerializer::sanitizeForSerialization($this);
    }

    /**
     * Gets the string presentation of the object
     *
     * @return string
     */
    public function __toString(): string
    {
        return json_encode(
            ObjectSerializer::sanitizeForSerialization($this),
            JSON_PRETTY_PRINT
        );
    }
}


