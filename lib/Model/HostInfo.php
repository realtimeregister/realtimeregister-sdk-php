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
 * A host as known at the registry
 */
class HostInfo implements ModelInterface, JsonSerializable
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
    protected static string $openAPIModelName = 'HostInfo';

    /**
     * Array of property to type mappings. Used for (de)serialization
     *
     * @var array<string, string>
     */
    protected static array $openAPITypes = [
        'hostName' => 'string',
        'addresses' => '\RealtimeRegister\Model\HostAddressInfo[]',
        'createdDate' => '\DateTime',
        'updatedDate' => '\DateTime',
        'status' => '\RealtimeRegister\Model\HostStatus[]',
        'superordinateDomain' => 'string'
    ];

    /**
     * Array of property to format mappings. Used for (de)serialization
     *
     * @var array<string, string|null>
     */
    protected static array $openAPIFormats = [
        'hostName' => null,
        'addresses' => null,
        'createdDate' => 'date-time',
        'updatedDate' => 'date-time',
        'status' => null,
        'superordinateDomain' => null
    ];

    /**
     * Array of nullable properties. Used for (de)serialization
     *
     * @var array<string, bool>
     */
    protected static array $openAPINullables = [
        'hostName' => false,
        'addresses' => false,
        'createdDate' => false,
        'updatedDate' => false,
        'status' => false,
        'superordinateDomain' => false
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
        'addresses' => 'addresses',
        'createdDate' => 'createdDate',
        'updatedDate' => 'updatedDate',
        'status' => 'status',
        'superordinateDomain' => 'superordinateDomain'
    ];

    /**
     * Array of attributes to setter functions (for deserialization of responses)
     *
     * @var array<string, string>
     */
    protected static array $setters = [
        'hostName' => 'setHostName',
        'addresses' => 'setAddresses',
        'createdDate' => 'setCreatedDate',
        'updatedDate' => 'setUpdatedDate',
        'status' => 'setStatus',
        'superordinateDomain' => 'setSuperordinateDomain'
    ];

    /**
     * Array of attributes to getter functions (for serialization of requests)
     *
     * @var array<string, string>
     */
    protected static array $getters = [
        'hostName' => 'getHostName',
        'addresses' => 'getAddresses',
        'createdDate' => 'getCreatedDate',
        'updatedDate' => 'getUpdatedDate',
        'status' => 'getStatus',
        'superordinateDomain' => 'getSuperordinateDomain'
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
     * Pass what to set by name - `new HostInfo(hostName: ...)` - and leave out what
     * stays unset: a property left unset is not sent, a getter of an unset one returns null
     * (or, for one the api always sends, throws a LogicException). Each value goes through
     * its setter, which checks it.
     *
     * @param string|null $hostName The host name
     * @param \RealtimeRegister\Model\HostAddressInfo[]|null $addresses The IP addresses of the host
     * @param \DateTimeInterface|null $createdDate The date the host was created, when the registry returns it
     * @param \DateTimeInterface|null $updatedDate The date the host was last updated
     * @param \RealtimeRegister\Model\HostStatus[]|null $status The status of the host
     * @param string|null $superordinateDomain The superordinate domain of the host
     */
    public function __construct(
        ?string $hostName = null,
        ?array $addresses = null,
        ?\DateTimeInterface $createdDate = null,
        ?\DateTimeInterface $updatedDate = null,
        ?array $status = null,
        ?string $superordinateDomain = null,
    ) {
        // a property the caller did not set stays unset - never the spec's `default`, which
        // is what the api applies to a property it is not sent; the setter's doc names it
        $this->container['hostName'] ??= null;
        $this->container['addresses'] ??= null;
        $this->container['createdDate'] ??= null;
        $this->container['updatedDate'] ??= null;
        $this->container['status'] ??= null;
        $this->container['superordinateDomain'] ??= null;
        if ($hostName !== null) {
            $this->setHostName($hostName);
        }
        if ($addresses !== null) {
            $this->setAddresses($addresses);
        }
        if ($createdDate !== null) {
            $this->setCreatedDate($createdDate);
        }
        if ($updatedDate !== null) {
            $this->setUpdatedDate($updatedDate);
        }
        if ($status !== null) {
            $this->setStatus($status);
        }
        if ($superordinateDomain !== null) {
            $this->setSuperordinateDomain($superordinateDomain);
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
        $this->container['hostName'] = $hostName;

        return $this;
    }

    /**
     * The IP addresses of the host
     *
     * @return \RealtimeRegister\Model\HostAddressInfo[]|null
     */
    public function getAddresses(): ?array
    {
        
        return $this->container['addresses'];
        
    }

    /**
     * Sets addresses; null unsets it, and it is not sent.
     *
     * @param \RealtimeRegister\Model\HostAddressInfo[]|null $addresses The IP addresses of the host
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
     * The date the host was created, when the registry returns it
     *
     * @return \DateTimeImmutable|null
     */
    public function getCreatedDate(): ?\DateTimeImmutable
    {
        
        return $this->container['createdDate'];
        
    }

    /**
     * Sets createdDate; null unsets it, and it is not sent.
     *
     * @param \DateTimeInterface|null $createdDate The date the host was created, when the registry returns it
     *
     * @return $this
     */
    public function setCreatedDate(?\DateTimeInterface $createdDate): static
    {
        if ($createdDate === null) {
            // unset: left out of what is sent
            $this->container['createdDate'] = null;
            return $this;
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
     * The status of the host
     *
     * @return \RealtimeRegister\Model\HostStatus[]|null
     */
    public function getStatus(): ?array
    {
        
        return $this->container['status'];
        
    }

    /**
     * Sets status; null unsets it, and it is not sent.
     *
     * @param \RealtimeRegister\Model\HostStatus[]|null $status The status of the host
     *
     * @return $this
     */
    public function setStatus(?array $status): static
    {
        if ($status === null) {
            // unset: left out of what is sent
            $this->container['status'] = null;
            return $this;
        }

        $this->container['status'] = $status;

        return $this;
    }

    /**
     * The superordinate domain of the host
     *
     * @return string|null
     */
    public function getSuperordinateDomain(): ?string
    {
        
        return $this->container['superordinateDomain'];
        
    }

    /**
     * Sets superordinateDomain; null unsets it, and it is not sent.
     *
     * @param string|null $superordinateDomain The superordinate domain of the host
     *
     * @return $this
     */
    public function setSuperordinateDomain(?string $superordinateDomain): static
    {
        if ($superordinateDomain === null) {
            // unset: left out of what is sent
            $this->container['superordinateDomain'] = null;
            return $this;
        }
        $this->container['superordinateDomain'] = $superordinateDomain;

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


