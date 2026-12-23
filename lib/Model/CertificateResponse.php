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
 * A requested, renewed or reissued certificate.
 */
class CertificateResponse implements ModelInterface, JsonSerializable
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
    protected static string $openAPIModelName = 'CertificateResponse';

    /**
     * Array of property to type mappings. Used for (de)serialization
     *
     * @var array<string, string>
     */
    protected static array $openAPITypes = [
        'validations' => '\RealtimeRegister\Model\SslValidationResponse',
        'requiresAttention' => 'bool',
        'oneTimeLink' => 'string',
        'commonName' => 'string',
        'providerId' => 'string',
        'certificateId' => 'int'
    ];

    /**
     * Array of property to format mappings. Used for (de)serialization
     *
     * @var array<string, string|null>
     */
    protected static array $openAPIFormats = [
        'validations' => null,
        'requiresAttention' => null,
        'oneTimeLink' => null,
        'commonName' => null,
        'providerId' => null,
        'certificateId' => 'int64'
    ];

    /**
     * Array of nullable properties. Used for (de)serialization
     *
     * @var array<string, bool>
     */
    protected static array $openAPINullables = [
        'validations' => false,
        'requiresAttention' => false,
        'oneTimeLink' => false,
        'commonName' => false,
        'providerId' => false,
        'certificateId' => false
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
        'validations' => 'validations',
        'requiresAttention' => 'requiresAttention',
        'oneTimeLink' => 'oneTimeLink',
        'commonName' => 'commonName',
        'providerId' => 'providerId',
        'certificateId' => 'certificateId'
    ];

    /**
     * Array of attributes to setter functions (for deserialization of responses)
     *
     * @var array<string, string>
     */
    protected static array $setters = [
        'validations' => 'setValidations',
        'requiresAttention' => 'setRequiresAttention',
        'oneTimeLink' => 'setOneTimeLink',
        'commonName' => 'setCommonName',
        'providerId' => 'setProviderId',
        'certificateId' => 'setCertificateId'
    ];

    /**
     * Array of attributes to getter functions (for serialization of requests)
     *
     * @var array<string, string>
     */
    protected static array $getters = [
        'validations' => 'getValidations',
        'requiresAttention' => 'getRequiresAttention',
        'oneTimeLink' => 'getOneTimeLink',
        'commonName' => 'getCommonName',
        'providerId' => 'getProviderId',
        'certificateId' => 'getCertificateId'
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
     * Pass what to set by name - `new CertificateResponse(validations: ...)` - and leave out what
     * stays unset: a property left unset is not sent, a getter of an unset one returns null
     * (or, for one the api always sends, throws a LogicException). Each value goes through
     * its setter, which checks it.
     *
     * @param \RealtimeRegister\Model\SslValidationResponse|null $validations
     * @param bool|null $requiresAttention
     * @param string|null $oneTimeLink
     * @param string|null $commonName
     * @param string|null $providerId
     * @param int|null $certificateId
     */
    public function __construct(
        ?\RealtimeRegister\Model\SslValidationResponse $validations = null,
        ?bool $requiresAttention = null,
        ?string $oneTimeLink = null,
        ?string $commonName = null,
        ?string $providerId = null,
        ?int $certificateId = null,
    ) {
        // a property the caller did not set stays unset - never the spec's `default`, which
        // is what the api applies to a property it is not sent; the setter's doc names it
        $this->container['validations'] ??= null;
        $this->container['requiresAttention'] ??= null;
        $this->container['oneTimeLink'] ??= null;
        $this->container['commonName'] ??= null;
        $this->container['providerId'] ??= null;
        $this->container['certificateId'] ??= null;
        if ($validations !== null) {
            $this->setValidations($validations);
        }
        if ($requiresAttention !== null) {
            $this->setRequiresAttention($requiresAttention);
        }
        if ($oneTimeLink !== null) {
            $this->setOneTimeLink($oneTimeLink);
        }
        if ($commonName !== null) {
            $this->setCommonName($commonName);
        }
        if ($providerId !== null) {
            $this->setProviderId($providerId);
        }
        if ($certificateId !== null) {
            $this->setCertificateId($certificateId);
        }
    }


    /**
     * @return \RealtimeRegister\Model\SslValidationResponse|null
     */
    public function getValidations(): ?\RealtimeRegister\Model\SslValidationResponse
    {
        
        return $this->container['validations'];
        
    }

    /**
     * Sets validations; null unsets it, and it is not sent.
     *
     * @param \RealtimeRegister\Model\SslValidationResponse|null $validations
     *
     * @return $this
     */
    public function setValidations(?\RealtimeRegister\Model\SslValidationResponse $validations): static
    {
        if ($validations === null) {
            // unset: left out of what is sent
            $this->container['validations'] = null;
            return $this;
        }
        $this->container['validations'] = $validations;

        return $this;
    }

    /**
     * @return bool|null
     */
    public function getRequiresAttention(): ?bool
    {
        
        return $this->container['requiresAttention'];
        
    }

    /**
     * Sets requiresAttention; null unsets it, and it is not sent.
     *
     * @param bool|null $requiresAttention
     *
     * @return $this
     */
    public function setRequiresAttention(?bool $requiresAttention): static
    {
        if ($requiresAttention === null) {
            // unset: left out of what is sent
            $this->container['requiresAttention'] = null;
            return $this;
        }
        $this->container['requiresAttention'] = $requiresAttention;

        return $this;
    }

    /**
     * @return string|null
     */
    public function getOneTimeLink(): ?string
    {
        
        return $this->container['oneTimeLink'];
        
    }

    /**
     * Sets oneTimeLink; null unsets it, and it is not sent.
     *
     * @param string|null $oneTimeLink
     *
     * @return $this
     */
    public function setOneTimeLink(?string $oneTimeLink): static
    {
        if ($oneTimeLink === null) {
            // unset: left out of what is sent
            $this->container['oneTimeLink'] = null;
            return $this;
        }
        $this->container['oneTimeLink'] = $oneTimeLink;

        return $this;
    }

    /**
     * @return string|null
     */
    public function getCommonName(): ?string
    {
        
        return $this->container['commonName'];
        
    }

    /**
     * Sets commonName; null unsets it, and it is not sent.
     *
     * @param string|null $commonName
     *
     * @return $this
     */
    public function setCommonName(?string $commonName): static
    {
        if ($commonName === null) {
            // unset: left out of what is sent
            $this->container['commonName'] = null;
            return $this;
        }
        $this->container['commonName'] = $commonName;

        return $this;
    }

    /**
     * @return string|null
     */
    public function getProviderId(): ?string
    {
        
        return $this->container['providerId'];
        
    }

    /**
     * Sets providerId; null unsets it, and it is not sent.
     *
     * @param string|null $providerId
     *
     * @return $this
     */
    public function setProviderId(?string $providerId): static
    {
        if ($providerId === null) {
            // unset: left out of what is sent
            $this->container['providerId'] = null;
            return $this;
        }
        $this->container['providerId'] = $providerId;

        return $this;
    }

    /**
     * @return int|null
     */
    public function getCertificateId(): ?int
    {
        
        return $this->container['certificateId'];
        
    }

    /**
     * Sets certificateId; null unsets it, and it is not sent.
     *
     * @param int|null $certificateId
     *
     * @return $this
     */
    public function setCertificateId(?int $certificateId): static
    {
        if ($certificateId === null) {
            // unset: left out of what is sent
            $this->container['certificateId'] = null;
            return $this;
        }
        $this->container['certificateId'] = $certificateId;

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


