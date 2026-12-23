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
 * A host (name server).
 */
class Host implements ModelInterface, JsonSerializable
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
    protected static string $openAPIModelName = 'Host';

    /**
     * Array of property to type mappings. Used for (de)serialization
     *
     * @var array<string, string>
     */
    protected static array $openAPITypes = [
        'hostName' => 'string',
        'createdDate' => '\DateTime',
        'updatedDate' => '\DateTime',
        'addresses' => '\RealtimeRegister\Model\HostAddress[]'
    ];

    /**
     * Array of property to format mappings. Used for (de)serialization
     *
     * @var array<string, string|null>
     */
    protected static array $openAPIFormats = [
        'hostName' => null,
        'createdDate' => 'date-time',
        'updatedDate' => 'date-time',
        'addresses' => null
    ];

    /**
     * Array of nullable properties. Used for (de)serialization
     *
     * @var array<string, bool>
     */
    protected static array $openAPINullables = [
        'hostName' => false,
        'createdDate' => false,
        'updatedDate' => false,
        'addresses' => false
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
        'hostName',
        'createdDate',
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
        'hostName' => 'hostName',
        'createdDate' => 'createdDate',
        'updatedDate' => 'updatedDate',
        'addresses' => 'addresses'
    ];

    /**
     * Array of attributes to setter functions (for deserialization of responses)
     *
     * @var array<string, string>
     */
    protected static array $setters = [
        'hostName' => 'setHostName',
        'createdDate' => 'setCreatedDate',
        'updatedDate' => 'setUpdatedDate',
        'addresses' => 'setAddresses'
    ];

    /**
     * Array of attributes to getter functions (for serialization of requests)
     *
     * @var array<string, string>
     */
    protected static array $getters = [
        'hostName' => 'getHostName',
        'createdDate' => 'getCreatedDate',
        'updatedDate' => 'getUpdatedDate',
        'addresses' => 'getAddresses'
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
     * Pass what to set by name - `new Host(hostName: ...)` - and leave out what
     * stays unset: a property left unset is not sent, a getter of an unset one returns null
     * (or, for one the api always sends, throws a LogicException). Each value goes through
     * its setter, which checks it.
     *
     * @param string|null $hostName The host name
     * @param \DateTimeInterface|null $createdDate The date the host was created
     * @param \DateTimeInterface|null $updatedDate The date the host was last updated
     * @param \RealtimeRegister\Model\HostAddress[]|null $addresses The IP addresses of the host, absent when it has none
     */
    public function __construct(
        ?string $hostName = null,
        ?\DateTimeInterface $createdDate = null,
        ?\DateTimeInterface $updatedDate = null,
        ?array $addresses = null,
    ) {
        // a property the caller did not set stays unset - never the spec's `default`, which
        // is what the api applies to a property it is not sent; the setter's doc names it
        $this->container['hostName'] ??= null;
        $this->container['createdDate'] ??= null;
        $this->container['updatedDate'] ??= null;
        $this->container['addresses'] ??= null;
        if ($hostName !== null) {
            $this->setHostName($hostName);
        }
        if ($createdDate !== null) {
            $this->setCreatedDate($createdDate);
        }
        if ($updatedDate !== null) {
            $this->setUpdatedDate($updatedDate);
        }
        if ($addresses !== null) {
            $this->setAddresses($addresses);
        }
    }


    /**
     * The host name
     *
     * @return string
     * @throws \LogicException when the model holds no hostName, which only a model built
     *         without it can lack
     */
    public function getHostName(): string
    {
        
        return $this->container['hostName'] ?? throw new \LogicException(sprintf('this %s holds no hostName, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets hostName.
     *
     * @param string $hostName The host name
     *
     * @return $this
     */
    public function setHostName(string $hostName): static
    {
        if ($hostName === null) {
            throw new InvalidArgumentException('hostName of ' . static::$openAPIModelName . ' cannot be null');
        }
        if ((mb_strlen($hostName) > 255)) {
            throw new InvalidArgumentException('invalid length for $hostName of Host, must be smaller than or equal to 255.');
        }
        if ((mb_strlen($hostName) < 4)) {
            throw new InvalidArgumentException('invalid length for $hostName of Host, must be bigger than or equal to 4.');
        }

        $this->container['hostName'] = $hostName;

        return $this;
    }

    /**
     * The date the host was created
     *
     * @return \DateTimeImmutable
     * @throws \LogicException when the model holds no createdDate, which only a model built
     *         without it can lack
     */
    public function getCreatedDate(): \DateTimeImmutable
    {
        
        return $this->container['createdDate'] ?? throw new \LogicException(sprintf('this %s holds no createdDate, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets createdDate.
     *
     * @param \DateTimeInterface $createdDate The date the host was created
     *
     * @return $this
     */
    public function setCreatedDate(\DateTimeInterface $createdDate): static
    {
        if ($createdDate === null) {
            throw new InvalidArgumentException('createdDate of ' . static::$openAPIModelName . ' cannot be null');
        }
        // kept immutable: a caller's \DateTime changed later does not change this model
        $createdDate = $createdDate === null ? null : \DateTimeImmutable::createFromInterface($createdDate);
        $this->container['createdDate'] = $createdDate;

        return $this;
    }

    /**
     * The date the host was last updated
     *
     * @return \DateTimeImmutable|null
     */
    public function getUpdatedDate(): ?\DateTimeImmutable
    {
        
        return $this->container['updatedDate'];
        
    }

    /**
     * Sets updatedDate; null unsets it, and it is not sent.
     *
     * @param \DateTimeInterface|null $updatedDate The date the host was last updated
     *
     * @return $this
     */
    public function setUpdatedDate(?\DateTimeInterface $updatedDate): static
    {
        if ($updatedDate === null) {
            // unset: left out of what is sent
            $this->container['updatedDate'] = null;
            return $this;
        }
        // kept immutable: a caller's \DateTime changed later does not change this model
        $updatedDate = $updatedDate === null ? null : \DateTimeImmutable::createFromInterface($updatedDate);
        $this->container['updatedDate'] = $updatedDate;

        return $this;
    }

    /**
     * The IP addresses of the host, absent when it has none
     *
     * @return \RealtimeRegister\Model\HostAddress[]|null
     */
    public function getAddresses(): ?array
    {
        
        return $this->container['addresses'];
        
    }

    /**
     * Sets addresses; null unsets it, and it is not sent.
     *
     * @param \RealtimeRegister\Model\HostAddress[]|null $addresses The IP addresses of the host, absent when it has none
     *
     * @return $this
     */
    public function setAddresses(?array $addresses): static
    {
        if ($addresses === null) {
            // unset: left out of what is sent
            $this->container['addresses'] = null;
            return $this;
        }

        $this->container['addresses'] = $addresses;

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


