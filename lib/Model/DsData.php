<?php
/**
 * Realtime Register api client for php - api version 2.18.0.
 *
 * Generated from the api's OpenAPI document; a change made here is lost when it is generated again.
 */

namespace RealtimeRegister\Model;

use JsonSerializable;
use InvalidArgumentException;
use ReturnTypeWillChange;
use RealtimeRegister\ObjectSerializer;

/**
 * DNSSEC delegation signer (DS) data.
 */
class DsData implements ModelInterface, JsonSerializable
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
    protected static string $openAPIModelName = 'DsData';

    /**
     * Array of property to type mappings. Used for (de)serialization
     *
     * @var array<string, string>
     */
    protected static array $openAPITypes = [
        'keyTag' => 'int',
        'algorithm' => 'int',
        'digestType' => 'int',
        'digest' => 'string'
    ];

    /**
     * Array of property to format mappings. Used for (de)serialization
     *
     * @var array<string, string|null>
     */
    protected static array $openAPIFormats = [
        'keyTag' => 'int32',
        'algorithm' => 'int32',
        'digestType' => 'int32',
        'digest' => null
    ];

    /**
     * Array of nullable properties. Used for (de)serialization
     *
     * @var array<string, bool>
     */
    protected static array $openAPINullables = [
        'keyTag' => false,
        'algorithm' => false,
        'digestType' => false,
        'digest' => false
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
        'keyTag',
        'algorithm',
        'digestType',
        'digest',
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
        'keyTag' => 'keyTag',
        'algorithm' => 'algorithm',
        'digestType' => 'digestType',
        'digest' => 'digest'
    ];

    /**
     * Array of attributes to setter functions (for deserialization of responses)
     *
     * @var array<string, string>
     */
    protected static array $setters = [
        'keyTag' => 'setKeyTag',
        'algorithm' => 'setAlgorithm',
        'digestType' => 'setDigestType',
        'digest' => 'setDigest'
    ];

    /**
     * Array of attributes to getter functions (for serialization of requests)
     *
     * @var array<string, string>
     */
    protected static array $getters = [
        'keyTag' => 'getKeyTag',
        'algorithm' => 'getAlgorithm',
        'digestType' => 'getDigestType',
        'digest' => 'getDigest'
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
     * Pass what to set by name - `new DsData(keyTag: ...)` - and leave out what
     * stays unset: a property left unset is not sent, a getter of an unset one returns null
     * (or, for one the api always sends, throws a LogicException). Each value goes through
     * its setter, which checks it.
     *
     * @param int|null $keyTag DNSSEC key tag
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
     * @param int|null $digestType The DNSSEC digest type
* `1` - SHA-1
* `2` - SHA-256
* `3` - GOST R 34.11-94
* `4` - SHA-384
     *
     * @param string|null $digest DNSSEC digest
     */
    public function __construct(
        ?int $keyTag = null,
        ?int $algorithm = null,
        ?int $digestType = null,
        ?string $digest = null,
    ) {
        // a property the caller did not set stays unset - never the spec's `default`, which
        // is what the api applies to a property it is not sent; the setter's doc names it
        $this->container['keyTag'] ??= null;
        $this->container['algorithm'] ??= null;
        $this->container['digestType'] ??= null;
        $this->container['digest'] ??= null;
        if ($keyTag !== null) {
            $this->setKeyTag($keyTag);
        }
        if ($algorithm !== null) {
            $this->setAlgorithm($algorithm);
        }
        if ($digestType !== null) {
            $this->setDigestType($digestType);
        }
        if ($digest !== null) {
            $this->setDigest($digest);
        }
    }


    /**
     * DNSSEC key tag
     *
     * @return int
     * @throws \LogicException when the model holds no keyTag, which only a model built
     *         without it can lack
     */
    public function getKeyTag(): int
    {
        
        return $this->container['keyTag'] ?? throw new \LogicException(sprintf('this %s holds no keyTag, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets keyTag.
     *
     * @param int $keyTag DNSSEC key tag
     *
     * @return $this
     */
    public function setKeyTag(int $keyTag): static
    {
        if ($keyTag === null) {
            throw new InvalidArgumentException('keyTag of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['keyTag'] = $keyTag;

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
     * The DNSSEC digest type
* `1` - SHA-1
* `2` - SHA-256
* `3` - GOST R 34.11-94
* `4` - SHA-384
     *
     *
     * @return int
     * @throws \LogicException when the model holds no digestType, which only a model built
     *         without it can lack
     */
    public function getDigestType(): int
    {
        
        return $this->container['digestType'] ?? throw new \LogicException(sprintf('this %s holds no digestType, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets digestType.
     *
     * @param int $digestType The DNSSEC digest type
* `1` - SHA-1
* `2` - SHA-256
* `3` - GOST R 34.11-94
* `4` - SHA-384
     *
     *
     * @return $this
     */
    public function setDigestType(int $digestType): static
    {
        if ($digestType === null) {
            throw new InvalidArgumentException('digestType of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['digestType'] = $digestType;

        return $this;
    }

    /**
     * DNSSEC digest
     *
     * @return string
     * @throws \LogicException when the model holds no digest, which only a model built
     *         without it can lack
     */
    public function getDigest(): string
    {
        
        return $this->container['digest'] ?? throw new \LogicException(sprintf('this %s holds no digest, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets digest.
     *
     * @param string $digest DNSSEC digest
     *
     * @return $this
     */
    public function setDigest(string $digest): static
    {
        if ($digest === null) {
            throw new InvalidArgumentException('digest of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['digest'] = $digest;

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


