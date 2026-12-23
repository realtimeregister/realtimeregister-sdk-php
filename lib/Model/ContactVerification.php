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
 * A verification performed for the contact
 */
class ContactVerification implements ModelInterface, JsonSerializable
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
    protected static string $openAPIModelName = 'ContactVerification';

    /**
     * Array of property to type mappings. Used for (de)serialization
     *
     * @var array<string, string>
     */
    protected static array $openAPITypes = [
        'createdDate' => '\DateTime',
        'updatedDate' => '\DateTime',
        'verificationDate' => '\DateTime',
        'source' => 'string',
        'method' => '\RealtimeRegister\Model\ContactVerificationMethod',
        'proof' => '\RealtimeRegister\Model\ContactVerificationProof',
        'externalId' => 'string',
        'claims' => '\RealtimeRegister\Model\ContactVerificationClaim[]'
    ];

    /**
     * Array of property to format mappings. Used for (de)serialization
     *
     * @var array<string, string|null>
     */
    protected static array $openAPIFormats = [
        'createdDate' => 'date-time',
        'updatedDate' => 'date-time',
        'verificationDate' => 'date-time',
        'source' => null,
        'method' => null,
        'proof' => null,
        'externalId' => null,
        'claims' => null
    ];

    /**
     * Array of nullable properties. Used for (de)serialization
     *
     * @var array<string, bool>
     */
    protected static array $openAPINullables = [
        'createdDate' => false,
        'updatedDate' => false,
        'verificationDate' => false,
        'source' => false,
        'method' => false,
        'proof' => false,
        'externalId' => false,
        'claims' => false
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
        'createdDate',
        'verificationDate',
        'source',
        'method',
        'proof',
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
        'createdDate' => 'createdDate',
        'updatedDate' => 'updatedDate',
        'verificationDate' => 'verificationDate',
        'source' => 'source',
        'method' => 'method',
        'proof' => 'proof',
        'externalId' => 'externalId',
        'claims' => 'claims'
    ];

    /**
     * Array of attributes to setter functions (for deserialization of responses)
     *
     * @var array<string, string>
     */
    protected static array $setters = [
        'createdDate' => 'setCreatedDate',
        'updatedDate' => 'setUpdatedDate',
        'verificationDate' => 'setVerificationDate',
        'source' => 'setSource',
        'method' => 'setMethod',
        'proof' => 'setProof',
        'externalId' => 'setExternalId',
        'claims' => 'setClaims'
    ];

    /**
     * Array of attributes to getter functions (for serialization of requests)
     *
     * @var array<string, string>
     */
    protected static array $getters = [
        'createdDate' => 'getCreatedDate',
        'updatedDate' => 'getUpdatedDate',
        'verificationDate' => 'getVerificationDate',
        'source' => 'getSource',
        'method' => 'getMethod',
        'proof' => 'getProof',
        'externalId' => 'getExternalId',
        'claims' => 'getClaims'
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
     * Pass what to set by name - `new ContactVerification(createdDate: ...)` - and leave out what
     * stays unset: a property left unset is not sent, a getter of an unset one returns null
     * (or, for one the api always sends, throws a LogicException). Each value goes through
     * its setter, which checks it.
     *
     * @param \DateTimeInterface|null $createdDate The date the verification was created
     * @param \DateTimeInterface|null $updatedDate The date the verification was last updated
     * @param \DateTimeInterface|null $verificationDate The date the verification was performed
     * @param string|null $source The source of the verification
     * @param \RealtimeRegister\Model\ContactVerificationMethod|null $method The verification method
     * @param \RealtimeRegister\Model\ContactVerificationProof|null $proof The proof of the verification
     * @param string|null $externalId The ID of the verification at the external provider
     * @param \RealtimeRegister\Model\ContactVerificationClaim[]|null $claims The claims that were verified
     */
    public function __construct(
        ?\DateTimeInterface $createdDate = null,
        ?\DateTimeInterface $updatedDate = null,
        ?\DateTimeInterface $verificationDate = null,
        ?string $source = null,
        ?\RealtimeRegister\Model\ContactVerificationMethod $method = null,
        ?\RealtimeRegister\Model\ContactVerificationProof $proof = null,
        ?string $externalId = null,
        ?array $claims = null,
    ) {
        // a property the caller did not set stays unset - never the spec's `default`, which
        // is what the api applies to a property it is not sent; the setter's doc names it
        $this->container['createdDate'] ??= null;
        $this->container['updatedDate'] ??= null;
        $this->container['verificationDate'] ??= null;
        $this->container['source'] ??= null;
        $this->container['method'] ??= null;
        $this->container['proof'] ??= null;
        $this->container['externalId'] ??= null;
        $this->container['claims'] ??= null;
        if ($createdDate !== null) {
            $this->setCreatedDate($createdDate);
        }
        if ($updatedDate !== null) {
            $this->setUpdatedDate($updatedDate);
        }
        if ($verificationDate !== null) {
            $this->setVerificationDate($verificationDate);
        }
        if ($source !== null) {
            $this->setSource($source);
        }
        if ($method !== null) {
            $this->setMethod($method);
        }
        if ($proof !== null) {
            $this->setProof($proof);
        }
        if ($externalId !== null) {
            $this->setExternalId($externalId);
        }
        if ($claims !== null) {
            $this->setClaims($claims);
        }
    }


    /**
     * The date the verification was created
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
     * @param \DateTimeInterface $createdDate The date the verification was created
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
     * The date the verification was last updated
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
     * @param \DateTimeInterface|null $updatedDate The date the verification was last updated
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
     * The date the verification was performed
     *
     * @return \DateTimeImmutable
     * @throws \LogicException when the model holds no verificationDate, which only a model built
     *         without it can lack
     */
    public function getVerificationDate(): \DateTimeImmutable
    {
        
        return $this->container['verificationDate'] ?? throw new \LogicException(sprintf('this %s holds no verificationDate, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets verificationDate.
     *
     * @param \DateTimeInterface $verificationDate The date the verification was performed
     *
     * @return $this
     */
    public function setVerificationDate(\DateTimeInterface $verificationDate): static
    {
        if ($verificationDate === null) {
            throw new InvalidArgumentException('verificationDate of ' . static::$openAPIModelName . ' cannot be null');
        }
        // kept immutable: a caller's \DateTime changed later does not change this model
        $verificationDate = $verificationDate === null ? null : \DateTimeImmutable::createFromInterface($verificationDate);
        $this->container['verificationDate'] = $verificationDate;

        return $this;
    }

    /**
     * The source of the verification
     *
     * @return string
     * @throws \LogicException when the model holds no source, which only a model built
     *         without it can lack
     */
    public function getSource(): string
    {
        
        return $this->container['source'] ?? throw new \LogicException(sprintf('this %s holds no source, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets source.
     *
     * @param string $source The source of the verification
     *
     * @return $this
     */
    public function setSource(string $source): static
    {
        if ($source === null) {
            throw new InvalidArgumentException('source of ' . static::$openAPIModelName . ' cannot be null');
        }
        if ((mb_strlen($source) > 255)) {
            throw new InvalidArgumentException('invalid length for $source of ContactVerification, must be smaller than or equal to 255.');
        }
        if ((mb_strlen($source) < 1)) {
            throw new InvalidArgumentException('invalid length for $source of ContactVerification, must be bigger than or equal to 1.');
        }

        $this->container['source'] = $source;

        return $this;
    }

    /**
     * The verification method
     *
     * @return \RealtimeRegister\Model\ContactVerificationMethod
     * @throws \LogicException when the model holds no method, which only a model built
     *         without it can lack
     */
    public function getMethod(): \RealtimeRegister\Model\ContactVerificationMethod
    {
        
        return $this->container['method'] ?? throw new \LogicException(sprintf('this %s holds no method, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets method.
     *
     * @param \RealtimeRegister\Model\ContactVerificationMethod $method The verification method
     *
     * @return $this
     */
    public function setMethod(\RealtimeRegister\Model\ContactVerificationMethod $method): static
    {
        if ($method === null) {
            throw new InvalidArgumentException('method of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['method'] = $method;

        return $this;
    }

    /**
     * The proof of the verification
     *
     * @return \RealtimeRegister\Model\ContactVerificationProof
     * @throws \LogicException when the model holds no proof, which only a model built
     *         without it can lack
     */
    public function getProof(): \RealtimeRegister\Model\ContactVerificationProof
    {
        
        return $this->container['proof'] ?? throw new \LogicException(sprintf('this %s holds no proof, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets proof.
     *
     * @param \RealtimeRegister\Model\ContactVerificationProof $proof The proof of the verification
     *
     * @return $this
     */
    public function setProof(\RealtimeRegister\Model\ContactVerificationProof $proof): static
    {
        if ($proof === null) {
            throw new InvalidArgumentException('proof of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['proof'] = $proof;

        return $this;
    }

    /**
     * The ID of the verification at the external provider
     *
     * @return string|null
     */
    public function getExternalId(): ?string
    {
        
        return $this->container['externalId'];
        
    }

    /**
     * Sets externalId; null unsets it, and it is not sent.
     *
     * @param string|null $externalId The ID of the verification at the external provider
     *
     * @return $this
     */
    public function setExternalId(?string $externalId): static
    {
        if ($externalId === null) {
            // unset: left out of what is sent
            $this->container['externalId'] = null;
            return $this;
        }
        if ((mb_strlen($externalId) > 255)) {
            throw new InvalidArgumentException('invalid length for $externalId of ContactVerification, must be smaller than or equal to 255.');
        }
        if ((mb_strlen($externalId) < 1)) {
            throw new InvalidArgumentException('invalid length for $externalId of ContactVerification, must be bigger than or equal to 1.');
        }

        $this->container['externalId'] = $externalId;

        return $this;
    }

    /**
     * The claims that were verified
     *
     * @return \RealtimeRegister\Model\ContactVerificationClaim[]|null
     */
    public function getClaims(): ?array
    {
        
        return $this->container['claims'];
        
    }

    /**
     * Sets claims; null unsets it, and it is not sent.
     *
     * @param \RealtimeRegister\Model\ContactVerificationClaim[]|null $claims The claims that were verified
     *
     * @return $this
     */
    public function setClaims(?array $claims): static
    {
        if ($claims === null) {
            // unset: left out of what is sent
            $this->container['claims'] = null;
            return $this;
        }

        $this->container['claims'] = $claims;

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


