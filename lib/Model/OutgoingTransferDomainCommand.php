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
 * The command of a domain outgoingTransfer process.
 */
class OutgoingTransferDomainCommand implements ModelInterface, JsonSerializable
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
    protected static string $openAPIModelName = 'OutgoingTransferDomainCommand';

    /**
     * Array of property to type mappings. Used for (de)serialization
     *
     * @var array<string, string>
     */
    protected static array $openAPITypes = [
        'registrar' => 'string',
        'requestDate' => '\DateTime',
        'actionDate' => '\DateTime',
        'expiryDate' => '\DateTime',
        'status' => '\RealtimeRegister\Model\RegistryStatus'
    ];

    /**
     * Array of property to format mappings. Used for (de)serialization
     *
     * @var array<string, string|null>
     */
    protected static array $openAPIFormats = [
        'registrar' => null,
        'requestDate' => 'date-time',
        'actionDate' => 'date-time',
        'expiryDate' => 'date-time',
        'status' => null
    ];

    /**
     * Array of nullable properties. Used for (de)serialization
     *
     * @var array<string, bool>
     */
    protected static array $openAPINullables = [
        'registrar' => false,
        'requestDate' => false,
        'actionDate' => false,
        'expiryDate' => false,
        'status' => false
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
        'registrar' => 'registrar',
        'requestDate' => 'requestDate',
        'actionDate' => 'actionDate',
        'expiryDate' => 'expiryDate',
        'status' => 'status'
    ];

    /**
     * Array of attributes to setter functions (for deserialization of responses)
     *
     * @var array<string, string>
     */
    protected static array $setters = [
        'registrar' => 'setRegistrar',
        'requestDate' => 'setRequestDate',
        'actionDate' => 'setActionDate',
        'expiryDate' => 'setExpiryDate',
        'status' => 'setStatus'
    ];

    /**
     * Array of attributes to getter functions (for serialization of requests)
     *
     * @var array<string, string>
     */
    protected static array $getters = [
        'registrar' => 'getRegistrar',
        'requestDate' => 'getRequestDate',
        'actionDate' => 'getActionDate',
        'expiryDate' => 'getExpiryDate',
        'status' => 'getStatus'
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
     * Pass what to set by name - `new OutgoingTransferDomainCommand(registrar: ...)` - and leave out what
     * stays unset: a property left unset is not sent, a getter of an unset one returns null
     * (or, for one the api always sends, throws a LogicException). Each value goes through
     * its setter, which checks it.
     *
     * @param string|null $registrar
     * @param \DateTimeInterface|null $requestDate
     * @param \DateTimeInterface|null $actionDate
     * @param \DateTimeInterface|null $expiryDate
     * @param \RealtimeRegister\Model\RegistryStatus|null $status
     */
    public function __construct(
        ?string $registrar = null,
        ?\DateTimeInterface $requestDate = null,
        ?\DateTimeInterface $actionDate = null,
        ?\DateTimeInterface $expiryDate = null,
        ?\RealtimeRegister\Model\RegistryStatus $status = null,
    ) {
        // a property the caller did not set stays unset - never the spec's `default`, which
        // is what the api applies to a property it is not sent; the setter's doc names it
        $this->container['registrar'] ??= null;
        $this->container['requestDate'] ??= null;
        $this->container['actionDate'] ??= null;
        $this->container['expiryDate'] ??= null;
        $this->container['status'] ??= null;
        if ($registrar !== null) {
            $this->setRegistrar($registrar);
        }
        if ($requestDate !== null) {
            $this->setRequestDate($requestDate);
        }
        if ($actionDate !== null) {
            $this->setActionDate($actionDate);
        }
        if ($expiryDate !== null) {
            $this->setExpiryDate($expiryDate);
        }
        if ($status !== null) {
            $this->setStatus($status);
        }
    }


    /**
     * @return string|null
     */
    public function getRegistrar(): ?string
    {
        
        return $this->container['registrar'];
        
    }

    /**
     * Sets registrar; null unsets it, and it is not sent.
     *
     * @param string|null $registrar
     *
     * @return $this
     */
    public function setRegistrar(?string $registrar): static
    {
        if ($registrar === null) {
            // unset: left out of what is sent
            $this->container['registrar'] = null;
            return $this;
        }
        $this->container['registrar'] = $registrar;

        return $this;
    }

    /**
     * @return \DateTimeImmutable|null
     */
    public function getRequestDate(): ?\DateTimeImmutable
    {
        
        return $this->container['requestDate'];
        
    }

    /**
     * Sets requestDate; null unsets it, and it is not sent.
     *
     * @param \DateTimeInterface|null $requestDate
     *
     * @return $this
     */
    public function setRequestDate(?\DateTimeInterface $requestDate): static
    {
        if ($requestDate === null) {
            // unset: left out of what is sent
            $this->container['requestDate'] = null;
            return $this;
        }
        // kept immutable: a caller's \DateTime changed later does not change this model
        $requestDate = $requestDate === null ? null : \DateTimeImmutable::createFromInterface($requestDate);
        $this->container['requestDate'] = $requestDate;

        return $this;
    }

    /**
     * @return \DateTimeImmutable|null
     */
    public function getActionDate(): ?\DateTimeImmutable
    {
        
        return $this->container['actionDate'];
        
    }

    /**
     * Sets actionDate; null unsets it, and it is not sent.
     *
     * @param \DateTimeInterface|null $actionDate
     *
     * @return $this
     */
    public function setActionDate(?\DateTimeInterface $actionDate): static
    {
        if ($actionDate === null) {
            // unset: left out of what is sent
            $this->container['actionDate'] = null;
            return $this;
        }
        // kept immutable: a caller's \DateTime changed later does not change this model
        $actionDate = $actionDate === null ? null : \DateTimeImmutable::createFromInterface($actionDate);
        $this->container['actionDate'] = $actionDate;

        return $this;
    }

    /**
     * @return \DateTimeImmutable|null
     */
    public function getExpiryDate(): ?\DateTimeImmutable
    {
        
        return $this->container['expiryDate'];
        
    }

    /**
     * Sets expiryDate; null unsets it, and it is not sent.
     *
     * @param \DateTimeInterface|null $expiryDate
     *
     * @return $this
     */
    public function setExpiryDate(?\DateTimeInterface $expiryDate): static
    {
        if ($expiryDate === null) {
            // unset: left out of what is sent
            $this->container['expiryDate'] = null;
            return $this;
        }
        // kept immutable: a caller's \DateTime changed later does not change this model
        $expiryDate = $expiryDate === null ? null : \DateTimeImmutable::createFromInterface($expiryDate);
        $this->container['expiryDate'] = $expiryDate;

        return $this;
    }

    /**
     * @return \RealtimeRegister\Model\RegistryStatus|null
     */
    public function getStatus(): ?\RealtimeRegister\Model\RegistryStatus
    {
        
        return $this->container['status'];
        
    }

    /**
     * Sets status; null unsets it, and it is not sent.
     *
     * @param \RealtimeRegister\Model\RegistryStatus|null $status
     *
     * @return $this
     */
    public function setStatus(?\RealtimeRegister\Model\RegistryStatus $status): static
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


