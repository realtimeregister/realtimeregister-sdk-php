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
 * A log message recorded while the process ran
 */
class ProcessLog implements ModelInterface, JsonSerializable
{
    /** @internal the property whose value names the subtype, read by the deserializer */
    public const DISCRIMINATOR = null;

    /** @internal the model each value of DISCRIMINATOR maps to, read by the deserializer */
    public const DISCRIMINATOR_MAPPING = [];

    /**
     * The original name of the model.
     *
     * @var string
     */
    protected static string $openAPIModelName = 'ProcessLog';

    /**
     * Array of property to type mappings. Used for (de)serialization
     *
     * @var array<string, string>
     */
    protected static array $openAPITypes = [
        'date' => '\DateTime',
        'status' => 'string',
        'message' => 'string'
    ];

    /**
     * Array of property to format mappings. Used for (de)serialization
     *
     * @var array<string, string|null>
     */
    protected static array $openAPIFormats = [
        'date' => 'date-time',
        'status' => null,
        'message' => null
    ];

    /**
     * Array of nullable properties. Used for (de)serialization
     *
     * @var array<string, bool>
     */
    protected static array $openAPINullables = [
        'date' => false,
        'status' => false,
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
        'date',
        'status',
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
        'date' => 'date',
        'status' => 'status',
        'message' => 'message'
    ];

    /**
     * Array of attributes to setter functions (for deserialization of responses)
     *
     * @var array<string, string>
     */
    protected static array $setters = [
        'date' => 'setDate',
        'status' => 'setStatus',
        'message' => 'setMessage'
    ];

    /**
     * Array of attributes to getter functions (for serialization of requests)
     *
     * @var array<string, string>
     */
    protected static array $getters = [
        'date' => 'getDate',
        'status' => 'getStatus',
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


    /**
     * Associative array for storing property values
     *
     * @var array
     */
    protected array $container = [];

    /**
     * Pass what to set by name - `new ProcessLog(date: ...)` - and leave out what
     * stays unset: a property left unset is not sent, a getter of an unset one returns null
     * (or, for one the api always sends, throws a LogicException). Each value goes through
     * its setter, which checks it.
     *
     * @param \DateTimeInterface|null $date The date the message was logged
     * @param string|null $status The status of the process at the time of the message
     * @param string|null $message The log message
     */
    public function __construct(
        ?\DateTimeInterface $date = null,
        ?string $status = null,
        ?string $message = null,
    ) {
        // a property the caller did not set stays unset - never the spec's `default`, which
        // is what the api applies to a property it is not sent; the setter's doc names it
        $this->container['date'] ??= null;
        $this->container['status'] ??= null;
        $this->container['message'] ??= null;
        if ($date !== null) {
            $this->setDate($date);
        }
        if ($status !== null) {
            $this->setStatus($status);
        }
        if ($message !== null) {
            $this->setMessage($message);
        }
    }


    /**
     * The date the message was logged
     *
     * @return \DateTimeImmutable
     * @throws \LogicException when the model holds no date, which only a model built
     *         without it can lack
     */
    public function getDate(): \DateTimeImmutable
    {
        
        return $this->container['date'] ?? throw new \LogicException(sprintf('this %s holds no date, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets date.
     *
     * @param \DateTimeInterface $date The date the message was logged
     *
     * @return $this
     */
    public function setDate(\DateTimeInterface $date): static
    {
        if ($date === null) {
            throw new InvalidArgumentException('date of ' . static::$openAPIModelName . ' cannot be null');
        }
        // kept immutable: a caller's \DateTime changed later does not change this model
        $date = $date === null ? null : \DateTimeImmutable::createFromInterface($date);
        $this->container['date'] = $date;

        return $this;
    }

    /**
     * The status of the process at the time of the message
     *
     * @return string
     * @throws \LogicException when the model holds no status, which only a model built
     *         without it can lack
     */
    public function getStatus(): string
    {
        
        return $this->container['status'] ?? throw new \LogicException(sprintf('this %s holds no status, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets status.
     *
     * @param string $status The status of the process at the time of the message
     *
     * @return $this
     */
    public function setStatus(string $status): static
    {
        if ($status === null) {
            throw new InvalidArgumentException('status of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['status'] = $status;

        return $this;
    }

    /**
     * The log message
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
     * @param string $message The log message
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


