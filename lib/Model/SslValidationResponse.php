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

class SslValidationResponse implements ModelInterface, JsonSerializable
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
    protected static string $openAPIModelName = 'SslValidationResponse';

    /**
     * Array of property to type mappings. Used for (de)serialization
     *
     * @var array<string, string>
     */
    protected static array $openAPITypes = [
        'organization' => '\RealtimeRegister\Model\ValidationStatus',
        'docs' => '\RealtimeRegister\Model\ValidationStatus',
        'voice' => '\RealtimeRegister\Model\ValidationStatus',
        'whois' => '\RealtimeRegister\Model\ValidationStatus',
        'agreement' => '\RealtimeRegister\Model\ValidationStatus',
        'dcv' => '\RealtimeRegister\Model\SslDcvValidationResponse[]'
    ];

    /**
     * Array of property to format mappings. Used for (de)serialization
     *
     * @var array<string, string|null>
     */
    protected static array $openAPIFormats = [
        'organization' => null,
        'docs' => null,
        'voice' => null,
        'whois' => null,
        'agreement' => null,
        'dcv' => null
    ];

    /**
     * Array of nullable properties. Used for (de)serialization
     *
     * @var array<string, bool>
     */
    protected static array $openAPINullables = [
        'organization' => false,
        'docs' => false,
        'voice' => false,
        'whois' => false,
        'agreement' => false,
        'dcv' => false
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
        'organization' => 'organization',
        'docs' => 'docs',
        'voice' => 'voice',
        'whois' => 'whois',
        'agreement' => 'agreement',
        'dcv' => 'dcv'
    ];

    /**
     * Array of attributes to setter functions (for deserialization of responses)
     *
     * @var array<string, string>
     */
    protected static array $setters = [
        'organization' => 'setOrganization',
        'docs' => 'setDocs',
        'voice' => 'setVoice',
        'whois' => 'setWhois',
        'agreement' => 'setAgreement',
        'dcv' => 'setDcv'
    ];

    /**
     * Array of attributes to getter functions (for serialization of requests)
     *
     * @var array<string, string>
     */
    protected static array $getters = [
        'organization' => 'getOrganization',
        'docs' => 'getDocs',
        'voice' => 'getVoice',
        'whois' => 'getWhois',
        'agreement' => 'getAgreement',
        'dcv' => 'getDcv'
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
     * Pass what to set by name - `new SslValidationResponse(organization: ...)` - and leave out what
     * stays unset: a property left unset is not sent, a getter of an unset one returns null
     * (or, for one the api always sends, throws a LogicException). Each value goes through
     * its setter, which checks it.
     *
     * @param \RealtimeRegister\Model\ValidationStatus|null $organization
     * @param \RealtimeRegister\Model\ValidationStatus|null $docs
     * @param \RealtimeRegister\Model\ValidationStatus|null $voice
     * @param \RealtimeRegister\Model\ValidationStatus|null $whois
     * @param \RealtimeRegister\Model\ValidationStatus|null $agreement
     * @param \RealtimeRegister\Model\SslDcvValidationResponse[]|null $dcv
     */
    public function __construct(
        ?\RealtimeRegister\Model\ValidationStatus $organization = null,
        ?\RealtimeRegister\Model\ValidationStatus $docs = null,
        ?\RealtimeRegister\Model\ValidationStatus $voice = null,
        ?\RealtimeRegister\Model\ValidationStatus $whois = null,
        ?\RealtimeRegister\Model\ValidationStatus $agreement = null,
        ?array $dcv = null,
    ) {
        // a property the caller did not set stays unset - never the spec's `default`, which
        // is what the api applies to a property it is not sent; the setter's doc names it
        $this->container['organization'] ??= null;
        $this->container['docs'] ??= null;
        $this->container['voice'] ??= null;
        $this->container['whois'] ??= null;
        $this->container['agreement'] ??= null;
        $this->container['dcv'] ??= null;
        if ($organization !== null) {
            $this->setOrganization($organization);
        }
        if ($docs !== null) {
            $this->setDocs($docs);
        }
        if ($voice !== null) {
            $this->setVoice($voice);
        }
        if ($whois !== null) {
            $this->setWhois($whois);
        }
        if ($agreement !== null) {
            $this->setAgreement($agreement);
        }
        if ($dcv !== null) {
            $this->setDcv($dcv);
        }
    }


    /**
     * @return \RealtimeRegister\Model\ValidationStatus|null
     */
    public function getOrganization(): ?\RealtimeRegister\Model\ValidationStatus
    {
        
        return $this->container['organization'];
        
    }

    /**
     * Sets organization; null unsets it, and it is not sent.
     *
     * @param \RealtimeRegister\Model\ValidationStatus|null $organization
     *
     * @return $this
     */
    public function setOrganization(?\RealtimeRegister\Model\ValidationStatus $organization): static
    {
        if ($organization === null) {
            // unset: left out of what is sent
            $this->container['organization'] = null;
            return $this;
        }
        $this->container['organization'] = $organization;

        return $this;
    }

    /**
     * @return \RealtimeRegister\Model\ValidationStatus|null
     */
    public function getDocs(): ?\RealtimeRegister\Model\ValidationStatus
    {
        
        return $this->container['docs'];
        
    }

    /**
     * Sets docs; null unsets it, and it is not sent.
     *
     * @param \RealtimeRegister\Model\ValidationStatus|null $docs
     *
     * @return $this
     */
    public function setDocs(?\RealtimeRegister\Model\ValidationStatus $docs): static
    {
        if ($docs === null) {
            // unset: left out of what is sent
            $this->container['docs'] = null;
            return $this;
        }
        $this->container['docs'] = $docs;

        return $this;
    }

    /**
     * @return \RealtimeRegister\Model\ValidationStatus|null
     */
    public function getVoice(): ?\RealtimeRegister\Model\ValidationStatus
    {
        
        return $this->container['voice'];
        
    }

    /**
     * Sets voice; null unsets it, and it is not sent.
     *
     * @param \RealtimeRegister\Model\ValidationStatus|null $voice
     *
     * @return $this
     */
    public function setVoice(?\RealtimeRegister\Model\ValidationStatus $voice): static
    {
        if ($voice === null) {
            // unset: left out of what is sent
            $this->container['voice'] = null;
            return $this;
        }
        $this->container['voice'] = $voice;

        return $this;
    }

    /**
     * @return \RealtimeRegister\Model\ValidationStatus|null
     */
    public function getWhois(): ?\RealtimeRegister\Model\ValidationStatus
    {
        
        return $this->container['whois'];
        
    }

    /**
     * Sets whois; null unsets it, and it is not sent.
     *
     * @param \RealtimeRegister\Model\ValidationStatus|null $whois
     *
     * @return $this
     */
    public function setWhois(?\RealtimeRegister\Model\ValidationStatus $whois): static
    {
        if ($whois === null) {
            // unset: left out of what is sent
            $this->container['whois'] = null;
            return $this;
        }
        $this->container['whois'] = $whois;

        return $this;
    }

    /**
     * @return \RealtimeRegister\Model\ValidationStatus|null
     */
    public function getAgreement(): ?\RealtimeRegister\Model\ValidationStatus
    {
        
        return $this->container['agreement'];
        
    }

    /**
     * Sets agreement; null unsets it, and it is not sent.
     *
     * @param \RealtimeRegister\Model\ValidationStatus|null $agreement
     *
     * @return $this
     */
    public function setAgreement(?\RealtimeRegister\Model\ValidationStatus $agreement): static
    {
        if ($agreement === null) {
            // unset: left out of what is sent
            $this->container['agreement'] = null;
            return $this;
        }
        $this->container['agreement'] = $agreement;

        return $this;
    }

    /**
     * @return \RealtimeRegister\Model\SslDcvValidationResponse[]|null
     */
    public function getDcv(): ?array
    {
        
        return $this->container['dcv'];
        
    }

    /**
     * Sets dcv; null unsets it, and it is not sent.
     *
     * @param \RealtimeRegister\Model\SslDcvValidationResponse[]|null $dcv
     *
     * @return $this
     */
    public function setDcv(?array $dcv): static
    {
        if ($dcv === null) {
            // unset: left out of what is sent
            $this->container['dcv'] = null;
            return $this;
        }
        $this->container['dcv'] = $dcv;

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


