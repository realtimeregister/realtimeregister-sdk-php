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
 * A requirement the verification of the registrant has to meet
 */
class VerificationRequirement implements ModelInterface, JsonSerializable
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
    protected static string $openAPIModelName = 'VerificationRequirement';

    /**
     * Array of property to type mappings. Used for (de)serialization
     *
     * @var array<string, string>
     */
    protected static array $openAPITypes = [
        'claims' => '\RealtimeRegister\Model\ContactVerificationClaim[]',
        'methods' => '\RealtimeRegister\Model\ContactVerificationMethod[]',
        'proofs' => '\RealtimeRegister\Model\ContactVerificationProof[]',
        'maxAge' => 'string'
    ];

    /**
     * Array of property to format mappings. Used for (de)serialization
     *
     * @var array<string, string|null>
     */
    protected static array $openAPIFormats = [
        'claims' => null,
        'methods' => null,
        'proofs' => null,
        'maxAge' => null
    ];

    /**
     * Array of nullable properties. Used for (de)serialization
     *
     * @var array<string, bool>
     */
    protected static array $openAPINullables = [
        'claims' => false,
        'methods' => false,
        'proofs' => false,
        'maxAge' => false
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
        'claims' => 'claims',
        'methods' => 'methods',
        'proofs' => 'proofs',
        'maxAge' => 'maxAge'
    ];

    /**
     * Array of attributes to setter functions (for deserialization of responses)
     *
     * @var array<string, string>
     */
    protected static array $setters = [
        'claims' => 'setClaims',
        'methods' => 'setMethods',
        'proofs' => 'setProofs',
        'maxAge' => 'setMaxAge'
    ];

    /**
     * Array of attributes to getter functions (for serialization of requests)
     *
     * @var array<string, string>
     */
    protected static array $getters = [
        'claims' => 'getClaims',
        'methods' => 'getMethods',
        'proofs' => 'getProofs',
        'maxAge' => 'getMaxAge'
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
     * Pass what to set by name - `new VerificationRequirement(claims: ...)` - and leave out what
     * stays unset: a property left unset is not sent, a getter of an unset one returns null
     * (or, for one the api always sends, throws a LogicException). Each value goes through
     * its setter, which checks it.
     *
     * @param \RealtimeRegister\Model\ContactVerificationClaim[]|null $claims The claims of which any must be present in the verification
     * @param \RealtimeRegister\Model\ContactVerificationMethod[]|null $methods The allowed verification methods, any method is allowed if absent
     * @param \RealtimeRegister\Model\ContactVerificationProof[]|null $proofs The allowed proofs, any proof is allowed if absent
     * @param string|null $maxAge The maximum age of the verification, as an ISO-8601 period
     */
    public function __construct(
        ?array $claims = null,
        ?array $methods = null,
        ?array $proofs = null,
        ?string $maxAge = null,
    ) {
        // a property the caller did not set stays unset - never the spec's `default`, which
        // is what the api applies to a property it is not sent; the setter's doc names it
        $this->container['claims'] ??= null;
        $this->container['methods'] ??= null;
        $this->container['proofs'] ??= null;
        $this->container['maxAge'] ??= null;
        if ($claims !== null) {
            $this->setClaims($claims);
        }
        if ($methods !== null) {
            $this->setMethods($methods);
        }
        if ($proofs !== null) {
            $this->setProofs($proofs);
        }
        if ($maxAge !== null) {
            $this->setMaxAge($maxAge);
        }
    }


    /**
     * The claims of which any must be present in the verification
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
     * @param \RealtimeRegister\Model\ContactVerificationClaim[]|null $claims The claims of which any must be present in the verification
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
     * The allowed verification methods, any method is allowed if absent
     *
     * @return \RealtimeRegister\Model\ContactVerificationMethod[]|null
     */
    public function getMethods(): ?array
    {
        
        return $this->container['methods'];
        
    }

    /**
     * Sets methods; null unsets it, and it is not sent.
     *
     * @param \RealtimeRegister\Model\ContactVerificationMethod[]|null $methods The allowed verification methods, any method is allowed if absent
     *
     * @return $this
     */
    public function setMethods(?array $methods): static
    {
        if ($methods === null) {
            // unset: left out of what is sent
            $this->container['methods'] = null;
            return $this;
        }

        $this->container['methods'] = $methods;

        return $this;
    }

    /**
     * The allowed proofs, any proof is allowed if absent
     *
     * @return \RealtimeRegister\Model\ContactVerificationProof[]|null
     */
    public function getProofs(): ?array
    {
        
        return $this->container['proofs'];
        
    }

    /**
     * Sets proofs; null unsets it, and it is not sent.
     *
     * @param \RealtimeRegister\Model\ContactVerificationProof[]|null $proofs The allowed proofs, any proof is allowed if absent
     *
     * @return $this
     */
    public function setProofs(?array $proofs): static
    {
        if ($proofs === null) {
            // unset: left out of what is sent
            $this->container['proofs'] = null;
            return $this;
        }

        $this->container['proofs'] = $proofs;

        return $this;
    }

    /**
     * The maximum age of the verification, as an ISO-8601 period
     *
     * @return string|null
     */
    public function getMaxAge(): ?string
    {
        
        return $this->container['maxAge'];
        
    }

    /**
     * Sets maxAge; null unsets it, and it is not sent.
     *
     * @param string|null $maxAge The maximum age of the verification, as an ISO-8601 period
     *
     * @return $this
     */
    public function setMaxAge(?string $maxAge): static
    {
        if ($maxAge === null) {
            // unset: left out of what is sent
            $this->container['maxAge'] = null;
            return $this;
        }
        $this->container['maxAge'] = $maxAge;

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


