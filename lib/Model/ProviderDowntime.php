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
 * A scheduled provider downtime window
 */
class ProviderDowntime implements ModelInterface, JsonSerializable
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
    protected static string $openAPIModelName = 'ProviderDowntime';

    /**
     * Array of property to type mappings. Used for (de)serialization
     *
     * @var array<string, string>
     */
    protected static array $openAPITypes = [
        'id' => 'int',
        'provider' => '\RealtimeRegister\Model\Provider',
        'startDate' => '\DateTime',
        'endDate' => '\DateTime',
        'reason' => 'string'
    ];

    /**
     * Array of property to format mappings. Used for (de)serialization
     *
     * @var array<string, string|null>
     */
    protected static array $openAPIFormats = [
        'id' => 'int64',
        'provider' => null,
        'startDate' => 'date-time',
        'endDate' => 'date-time',
        'reason' => null
    ];

    /**
     * Array of nullable properties. Used for (de)serialization
     *
     * @var array<string, bool>
     */
    protected static array $openAPINullables = [
        'id' => false,
        'provider' => false,
        'startDate' => false,
        'endDate' => false,
        'reason' => false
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
        'id',
        'provider',
        'startDate',
        'endDate',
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
        'id' => 'id',
        'provider' => 'provider',
        'startDate' => 'startDate',
        'endDate' => 'endDate',
        'reason' => 'reason'
    ];

    /**
     * Array of attributes to setter functions (for deserialization of responses)
     *
     * @var array<string, string>
     */
    protected static array $setters = [
        'id' => 'setId',
        'provider' => 'setProvider',
        'startDate' => 'setStartDate',
        'endDate' => 'setEndDate',
        'reason' => 'setReason'
    ];

    /**
     * Array of attributes to getter functions (for serialization of requests)
     *
     * @var array<string, string>
     */
    protected static array $getters = [
        'id' => 'getId',
        'provider' => 'getProvider',
        'startDate' => 'getStartDate',
        'endDate' => 'getEndDate',
        'reason' => 'getReason'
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
     * Pass what to set by name - `new ProviderDowntime(id: ...)` - and leave out what
     * stays unset: a property left unset is not sent, a getter of an unset one returns null
     * (or, for one the api always sends, throws a LogicException). Each value goes through
     * its setter, which checks it.
     *
     * @param int|null $id The downtime ID
     * @param \RealtimeRegister\Model\Provider|null $provider The provider the downtime applies to
     * @param \DateTimeInterface|null $startDate The start date of the downtime
     * @param \DateTimeInterface|null $endDate The end date of the downtime
     * @param string|null $reason Reason of downtime
     */
    public function __construct(
        ?int $id = null,
        ?\RealtimeRegister\Model\Provider $provider = null,
        ?\DateTimeInterface $startDate = null,
        ?\DateTimeInterface $endDate = null,
        ?string $reason = null,
    ) {
        // a property the caller did not set stays unset - never the spec's `default`, which
        // is what the api applies to a property it is not sent; the setter's doc names it
        $this->container['id'] ??= null;
        $this->container['provider'] ??= null;
        $this->container['startDate'] ??= null;
        $this->container['endDate'] ??= null;
        $this->container['reason'] ??= null;
        if ($id !== null) {
            $this->setId($id);
        }
        if ($provider !== null) {
            $this->setProvider($provider);
        }
        if ($startDate !== null) {
            $this->setStartDate($startDate);
        }
        if ($endDate !== null) {
            $this->setEndDate($endDate);
        }
        if ($reason !== null) {
            $this->setReason($reason);
        }
    }


    /**
     * The downtime ID
     *
     * @return int
     * @throws \LogicException when the model holds no id, which only a model built
     *         without it can lack
     */
    public function getId(): int
    {
        
        return $this->container['id'] ?? throw new \LogicException(sprintf('this %s holds no id, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets id.
     *
     * @param int $id The downtime ID
     *
     * @return $this
     */
    public function setId(int $id): static
    {
        if ($id === null) {
            throw new InvalidArgumentException('id of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['id'] = $id;

        return $this;
    }

    /**
     * The provider the downtime applies to
     *
     * @return \RealtimeRegister\Model\Provider
     * @throws \LogicException when the model holds no provider, which only a model built
     *         without it can lack
     */
    public function getProvider(): \RealtimeRegister\Model\Provider
    {
        
        return $this->container['provider'] ?? throw new \LogicException(sprintf('this %s holds no provider, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets provider.
     *
     * @param \RealtimeRegister\Model\Provider $provider The provider the downtime applies to
     *
     * @return $this
     */
    public function setProvider(\RealtimeRegister\Model\Provider $provider): static
    {
        if ($provider === null) {
            throw new InvalidArgumentException('provider of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['provider'] = $provider;

        return $this;
    }

    /**
     * The start date of the downtime
     *
     * @return \DateTimeImmutable
     * @throws \LogicException when the model holds no startDate, which only a model built
     *         without it can lack
     */
    public function getStartDate(): \DateTimeImmutable
    {
        
        return $this->container['startDate'] ?? throw new \LogicException(sprintf('this %s holds no startDate, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets startDate.
     *
     * @param \DateTimeInterface $startDate The start date of the downtime
     *
     * @return $this
     */
    public function setStartDate(\DateTimeInterface $startDate): static
    {
        if ($startDate === null) {
            throw new InvalidArgumentException('startDate of ' . static::$openAPIModelName . ' cannot be null');
        }
        // kept immutable: a caller's \DateTime changed later does not change this model
        $startDate = $startDate === null ? null : \DateTimeImmutable::createFromInterface($startDate);
        $this->container['startDate'] = $startDate;

        return $this;
    }

    /**
     * The end date of the downtime
     *
     * @return \DateTimeImmutable
     * @throws \LogicException when the model holds no endDate, which only a model built
     *         without it can lack
     */
    public function getEndDate(): \DateTimeImmutable
    {
        
        return $this->container['endDate'] ?? throw new \LogicException(sprintf('this %s holds no endDate, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets endDate.
     *
     * @param \DateTimeInterface $endDate The end date of the downtime
     *
     * @return $this
     */
    public function setEndDate(\DateTimeInterface $endDate): static
    {
        if ($endDate === null) {
            throw new InvalidArgumentException('endDate of ' . static::$openAPIModelName . ' cannot be null');
        }
        // kept immutable: a caller's \DateTime changed later does not change this model
        $endDate = $endDate === null ? null : \DateTimeImmutable::createFromInterface($endDate);
        $this->container['endDate'] = $endDate;

        return $this;
    }

    /**
     * Reason of downtime
     *
     * @return string|null
     */
    public function getReason(): ?string
    {
        
        return $this->container['reason'];
        
    }

    /**
     * Sets reason; null unsets it, and it is not sent.
     *
     * @param string|null $reason Reason of downtime
     *
     * @return $this
     */
    public function setReason(?string $reason): static
    {
        if ($reason === null) {
            // unset: left out of what is sent
            $this->container['reason'] = null;
            return $this;
        }
        $this->container['reason'] = $reason;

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


