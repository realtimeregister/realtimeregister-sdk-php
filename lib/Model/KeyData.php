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
 * DNSSEC key data.
 */
class KeyData implements ModelInterface, JsonSerializable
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
    protected static string $openAPIModelName = 'KeyData';

    /**
     * Array of property to type mappings. Used for (de)serialization
     *
     * @var array<string, string>
     */
    protected static array $openAPITypes = [
        'flags' => 'int',
        'protocol' => 'int',
        'algorithm' => 'int',
        'publicKey' => 'string'
    ];

    /**
     * Array of property to format mappings. Used for (de)serialization
     *
     * @var array<string, string|null>
     */
    protected static array $openAPIFormats = [
        'flags' => 'int32',
        'protocol' => 'int32',
        'algorithm' => 'int32',
        'publicKey' => null
    ];

    /**
     * Array of nullable properties. Used for (de)serialization
     *
     * @var array<string, bool>
     */
    protected static array $openAPINullables = [
        'flags' => false,
        'protocol' => false,
        'algorithm' => false,
        'publicKey' => false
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
        'flags',
        'protocol',
        'algorithm',
        'publicKey',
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
        'flags' => 'flags',
        'protocol' => 'protocol',
        'algorithm' => 'algorithm',
        'publicKey' => 'publicKey'
    ];

    /**
     * Array of attributes to setter functions (for deserialization of responses)
     *
     * @var array<string, string>
     */
    protected static array $setters = [
        'flags' => 'setFlags',
        'protocol' => 'setProtocol',
        'algorithm' => 'setAlgorithm',
        'publicKey' => 'setPublicKey'
    ];

    /**
     * Array of attributes to getter functions (for serialization of requests)
     *
     * @var array<string, string>
     */
    protected static array $getters = [
        'flags' => 'getFlags',
        'protocol' => 'getProtocol',
        'algorithm' => 'getAlgorithm',
        'publicKey' => 'getPublicKey'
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
     * Pass what to set by name - `new KeyData(flags: ...)` - and leave out what
     * stays unset: a property left unset is not sent, a getter of an unset one returns null
     * (or, for one the api always sends, throws a LogicException). Each value goes through
     * its setter, which checks it.
     *
     * @param int|null $flags The DNSSEC flags:
* `256` - Zone Signing Key (ZSK)
* `257` - Key Signing Key (KSK)
     *
     * @param int|null $protocol The DNSSEC protocol:
* `3` - Next Secure v3 (NSEC3)
     *
     * @param int|null $algorithm The DNSSEC algorithm
* `3` - DSA/SHA1
* `5` - RSA/SHA-1
* `6` - DSA-NSEC3-SHA1
* `7` - RSASHA1-NSEC3-SHA1
* `8` - RSA/SHA-256
* `10` - RSA/SHA-512
* `12` - GOST R 34.10-2001
* `13` - ECDSA Curve P-256 with SHA-256
* `14` - ECDSA Curve P-384 with SHA-384
* `15` - Ed25519
* `16` - Ed448
* `17` - SM2 signing algorithm with SM3 hashing algorithm
* `23` - GOST R 34.10.2012
     *
     * @param string|null $publicKey The base64 encoded public key
     */
    public function __construct(
        ?int $flags = null,
        ?int $protocol = null,
        ?int $algorithm = null,
        ?string $publicKey = null,
    ) {
        // a property the caller did not set stays unset - never the spec's `default`, which
        // is what the api applies to a property it is not sent; the setter's doc names it
        $this->container['flags'] ??= null;
        $this->container['protocol'] ??= null;
        $this->container['algorithm'] ??= null;
        $this->container['publicKey'] ??= null;
        if ($flags !== null) {
            $this->setFlags($flags);
        }
        if ($protocol !== null) {
            $this->setProtocol($protocol);
        }
        if ($algorithm !== null) {
            $this->setAlgorithm($algorithm);
        }
        if ($publicKey !== null) {
            $this->setPublicKey($publicKey);
        }
    }


    /**
     * The DNSSEC flags:
* `256` - Zone Signing Key (ZSK)
* `257` - Key Signing Key (KSK)
     *
     *
     * @return int
     * @throws \LogicException when the model holds no flags, which only a model built
     *         without it can lack
     */
    public function getFlags(): int
    {
        
        return $this->container['flags'] ?? throw new \LogicException(sprintf('this %s holds no flags, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets flags.
     *
     * @param int $flags The DNSSEC flags:
* `256` - Zone Signing Key (ZSK)
* `257` - Key Signing Key (KSK)
     *
     *
     * @return $this
     */
    public function setFlags(int $flags): static
    {
        if ($flags === null) {
            throw new InvalidArgumentException('flags of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['flags'] = $flags;

        return $this;
    }

    /**
     * The DNSSEC protocol:
* `3` - Next Secure v3 (NSEC3)
     *
     *
     * @return int
     * @throws \LogicException when the model holds no protocol, which only a model built
     *         without it can lack
     */
    public function getProtocol(): int
    {
        
        return $this->container['protocol'] ?? throw new \LogicException(sprintf('this %s holds no protocol, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets protocol.
     *
     * @param int $protocol The DNSSEC protocol:
* `3` - Next Secure v3 (NSEC3)
     *
     *
     * Left unset, it is not sent, and the api applies its default: 3
     *
     * @return $this
     */
    public function setProtocol(int $protocol): static
    {
        if ($protocol === null) {
            throw new InvalidArgumentException('protocol of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['protocol'] = $protocol;

        return $this;
    }

    /**
     * The DNSSEC algorithm
* `3` - DSA/SHA1
* `5` - RSA/SHA-1
* `6` - DSA-NSEC3-SHA1
* `7` - RSASHA1-NSEC3-SHA1
* `8` - RSA/SHA-256
* `10` - RSA/SHA-512
* `12` - GOST R 34.10-2001
* `13` - ECDSA Curve P-256 with SHA-256
* `14` - ECDSA Curve P-384 with SHA-384
* `15` - Ed25519
* `16` - Ed448
* `17` - SM2 signing algorithm with SM3 hashing algorithm
* `23` - GOST R 34.10.2012
     *
     *
     * @return int
     * @throws \LogicException when the model holds no algorithm, which only a model built
     *         without it can lack
     */
    public function getAlgorithm(): int
    {
        
        return $this->container['algorithm'] ?? throw new \LogicException(sprintf('this %s holds no algorithm, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets algorithm.
     *
     * @param int $algorithm The DNSSEC algorithm
* `3` - DSA/SHA1
* `5` - RSA/SHA-1
* `6` - DSA-NSEC3-SHA1
* `7` - RSASHA1-NSEC3-SHA1
* `8` - RSA/SHA-256
* `10` - RSA/SHA-512
* `12` - GOST R 34.10-2001
* `13` - ECDSA Curve P-256 with SHA-256
* `14` - ECDSA Curve P-384 with SHA-384
* `15` - Ed25519
* `16` - Ed448
* `17` - SM2 signing algorithm with SM3 hashing algorithm
* `23` - GOST R 34.10.2012
     *
     *
     * @return $this
     */
    public function setAlgorithm(int $algorithm): static
    {
        if ($algorithm === null) {
            throw new InvalidArgumentException('algorithm of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['algorithm'] = $algorithm;

        return $this;
    }

    /**
     * The base64 encoded public key
     *
     * @return string
     * @throws \LogicException when the model holds no publicKey, which only a model built
     *         without it can lack
     */
    public function getPublicKey(): string
    {
        
        return $this->container['publicKey'] ?? throw new \LogicException(sprintf('this %s holds no publicKey, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets publicKey.
     *
     * @param string $publicKey The base64 encoded public key
     *
     * @return $this
     */
    public function setPublicKey(string $publicKey): static
    {
        if ($publicKey === null) {
            throw new InvalidArgumentException('publicKey of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['publicKey'] = $publicKey;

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


