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
 * A Domain Control Validation entry
 */
class CertificateDcv implements ModelInterface, JsonSerializable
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
    protected static string $openAPIModelName = 'CertificateDcv';

    /**
     * Array of property to type mappings. Used for (de)serialization
     *
     * @var array<string, string>
     */
    protected static array $openAPITypes = [
        'commonName' => 'string',
        'type' => '\RealtimeRegister\Model\DcvType',
        'email' => 'string'
    ];

    /**
     * Array of property to format mappings. Used for (de)serialization
     *
     * @var array<string, string|null>
     */
    protected static array $openAPIFormats = [
        'commonName' => null,
        'type' => null,
        'email' => null
    ];

    /**
     * Array of nullable properties. Used for (de)serialization
     *
     * @var array<string, bool>
     */
    protected static array $openAPINullables = [
        'commonName' => false,
        'type' => false,
        'email' => false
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
        'commonName',
        'type',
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
        'commonName' => 'commonName',
        'type' => 'type',
        'email' => 'email'
    ];

    /**
     * Array of attributes to setter functions (for deserialization of responses)
     *
     * @var array<string, string>
     */
    protected static array $setters = [
        'commonName' => 'setCommonName',
        'type' => 'setType',
        'email' => 'setEmail'
    ];

    /**
     * Array of attributes to getter functions (for serialization of requests)
     *
     * @var array<string, string>
     */
    protected static array $getters = [
        'commonName' => 'getCommonName',
        'type' => 'getType',
        'email' => 'getEmail'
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
     * Pass what to set by name - `new CertificateDcv(commonName: ...)` - and leave out what
     * stays unset: a property left unset is not sent, a getter of an unset one returns null
     * (or, for one the api always sends, throws a LogicException). Each value goes through
     * its setter, which checks it.
     *
     * @param string|null $commonName The common name for this DCV entry
     * @param \RealtimeRegister\Model\DcvType|null $type The validation type used for this DCV entry
     * @param string|null $email The email address for this DCV entry, required if "type" is set to "EMAIL"
     */
    public function __construct(
        ?string $commonName = null,
        ?\RealtimeRegister\Model\DcvType $type = null,
        ?string $email = null,
    ) {
        // a property the caller did not set stays unset - never the spec's `default`, which
        // is what the api applies to a property it is not sent; the setter's doc names it
        $this->container['commonName'] ??= null;
        $this->container['type'] ??= null;
        $this->container['email'] ??= null;
        if ($commonName !== null) {
            $this->setCommonName($commonName);
        }
        if ($type !== null) {
            $this->setType($type);
        }
        if ($email !== null) {
            $this->setEmail($email);
        }
    }


    /**
     * The common name for this DCV entry
     *
     * @return string
     * @throws \LogicException when the model holds no commonName, which only a model built
     *         without it can lack
     */
    public function getCommonName(): string
    {
        
        return $this->container['commonName'] ?? throw new \LogicException(sprintf('this %s holds no commonName, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets commonName.
     *
     * @param string $commonName The common name for this DCV entry
     *
     * @return $this
     */
    public function setCommonName(string $commonName): static
    {
        if ($commonName === null) {
            throw new InvalidArgumentException('commonName of ' . static::$openAPIModelName . ' cannot be null');
        }
        if ((mb_strlen($commonName) > 255)) {
            throw new InvalidArgumentException('invalid length for $commonName of CertificateDcv, must be smaller than or equal to 255.');
        }
        if ((mb_strlen($commonName) < 4)) {
            throw new InvalidArgumentException('invalid length for $commonName of CertificateDcv, must be bigger than or equal to 4.');
        }

        $this->container['commonName'] = $commonName;

        return $this;
    }

    /**
     * The validation type used for this DCV entry
     *
     * @return \RealtimeRegister\Model\DcvType
     * @throws \LogicException when the model holds no type, which only a model built
     *         without it can lack
     */
    public function getType(): \RealtimeRegister\Model\DcvType
    {
        
        return $this->container['type'] ?? throw new \LogicException(sprintf('this %s holds no type, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets type.
     *
     * @param \RealtimeRegister\Model\DcvType $type The validation type used for this DCV entry
     *
     * @return $this
     */
    public function setType(\RealtimeRegister\Model\DcvType $type): static
    {
        if ($type === null) {
            throw new InvalidArgumentException('type of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['type'] = $type;

        return $this;
    }

    /**
     * The email address for this DCV entry, required if "type" is set to "EMAIL"
     *
     * @return string|null
     */
    public function getEmail(): ?string
    {
        
        return $this->container['email'];
        
    }

    /**
     * Sets email; null unsets it, and it is not sent.
     *
     * @param string|null $email The email address for this DCV entry, required if "type" is set to "EMAIL"
     *
     * @return $this
     */
    public function setEmail(?string $email): static
    {
        if ($email === null) {
            // unset: left out of what is sent
            $this->container['email'] = null;
            return $this;
        }
        if ((mb_strlen($email) > 255)) {
            throw new InvalidArgumentException('invalid length for $email of CertificateDcv, must be smaller than or equal to 255.');
        }
        if ((mb_strlen($email) < 6)) {
            throw new InvalidArgumentException('invalid length for $email of CertificateDcv, must be bigger than or equal to 6.');
        }

        $this->container['email'] = $email;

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


