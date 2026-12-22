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
 * A contact as known at the registry
 */
class ContactInfo implements ModelInterface, JsonSerializable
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
    protected static string $openAPIModelName = 'ContactInfo';

    /**
     * Array of property to type mappings. Used for (de)serialization
     *
     * @var array<string, string>
     */
    protected static array $openAPITypes = [
        'organization' => 'string',
        'name' => 'string',
        'addressLine' => 'string[]',
        'postalCode' => 'string',
        'city' => 'string',
        'state' => 'string',
        'country' => 'string',
        'email' => 'string',
        'voice' => 'string',
        'fax' => 'string',
        'properties' => 'array<string,array<string,string>>',
        'postalInfoType' => '\RealtimeRegister\Model\PostalInfoType',
        'internationalizedPostalInfo' => '\RealtimeRegister\Model\ContactInfo',
        'status' => '\RealtimeRegister\Model\ContactStatus[]',
        'id' => 'string',
        'authcode' => 'string',
        'registrar' => 'string'
    ];

    /**
     * Array of property to format mappings. Used for (de)serialization
     *
     * @var array<string, string|null>
     */
    protected static array $openAPIFormats = [
        'organization' => null,
        'name' => null,
        'addressLine' => null,
        'postalCode' => null,
        'city' => null,
        'state' => null,
        'country' => null,
        'email' => null,
        'voice' => null,
        'fax' => null,
        'properties' => null,
        'postalInfoType' => null,
        'internationalizedPostalInfo' => null,
        'status' => null,
        'id' => null,
        'authcode' => null,
        'registrar' => null
    ];

    /**
     * Array of nullable properties. Used for (de)serialization
     *
     * @var array<string, bool>
     */
    protected static array $openAPINullables = [
        'organization' => false,
        'name' => false,
        'addressLine' => false,
        'postalCode' => false,
        'city' => false,
        'state' => false,
        'country' => false,
        'email' => false,
        'voice' => false,
        'fax' => false,
        'properties' => false,
        'postalInfoType' => false,
        'internationalizedPostalInfo' => false,
        'status' => false,
        'id' => false,
        'authcode' => false,
        'registrar' => false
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
        'id',
        'authcode',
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
        'name' => 'name',
        'addressLine' => 'addressLine',
        'postalCode' => 'postalCode',
        'city' => 'city',
        'state' => 'state',
        'country' => 'country',
        'email' => 'email',
        'voice' => 'voice',
        'fax' => 'fax',
        'properties' => 'properties',
        'postalInfoType' => 'postalInfoType',
        'internationalizedPostalInfo' => 'internationalizedPostalInfo',
        'status' => 'status',
        'id' => 'id',
        'authcode' => 'authcode',
        'registrar' => 'registrar'
    ];

    /**
     * Array of attributes to setter functions (for deserialization of responses)
     *
     * @var array<string, string>
     */
    protected static array $setters = [
        'organization' => 'setOrganization',
        'name' => 'setName',
        'addressLine' => 'setAddressLine',
        'postalCode' => 'setPostalCode',
        'city' => 'setCity',
        'state' => 'setState',
        'country' => 'setCountry',
        'email' => 'setEmail',
        'voice' => 'setVoice',
        'fax' => 'setFax',
        'properties' => 'setProperties',
        'postalInfoType' => 'setPostalInfoType',
        'internationalizedPostalInfo' => 'setInternationalizedPostalInfo',
        'status' => 'setStatus',
        'id' => 'setId',
        'authcode' => 'setAuthcode',
        'registrar' => 'setRegistrar'
    ];

    /**
     * Array of attributes to getter functions (for serialization of requests)
     *
     * @var array<string, string>
     */
    protected static array $getters = [
        'organization' => 'getOrganization',
        'name' => 'getName',
        'addressLine' => 'getAddressLine',
        'postalCode' => 'getPostalCode',
        'city' => 'getCity',
        'state' => 'getState',
        'country' => 'getCountry',
        'email' => 'getEmail',
        'voice' => 'getVoice',
        'fax' => 'getFax',
        'properties' => 'getProperties',
        'postalInfoType' => 'getPostalInfoType',
        'internationalizedPostalInfo' => 'getInternationalizedPostalInfo',
        'status' => 'getStatus',
        'id' => 'getId',
        'authcode' => 'getAuthcode',
        'registrar' => 'getRegistrar'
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
     * Pass what to set by name - `new ContactInfo(organization: ...)` - and leave out what
     * stays unset: a property left unset is not sent, a getter of an unset one returns null
     * (or, for one the api always sends, throws a LogicException). Each value goes through
     * its setter, which checks it.
     *
     * @param string|null $organization The name of the organization
     * @param string|null $name The name of the person
     * @param string[]|null $addressLine The address lines
     * @param string|null $postalCode The postal code
     * @param string|null $city The city
     * @param string|null $state The state or province
     * @param string|null $country The ISO 3166-1 alpha-2 country code
     * @param string|null $email The email address
     * @param string|null $voice The telephone number
     * @param string|null $fax The fax number
     * @param array<string, mixed>|object|null $properties Registry specific contact properties, keyed by registry name
     * @param \RealtimeRegister\Model\PostalInfoType|null $postalInfoType The postal info type of this contact
     * @param \RealtimeRegister\Model\ContactInfo|null $internationalizedPostalInfo The internationalized postal info, when the contact itself is localized
     * @param \RealtimeRegister\Model\ContactStatus[]|null $status The status of the contact
     * @param string|null $id Registry contact id
     * @param string|null $authcode Registry contact auth code
     * @param string|null $registrar Registrar of contact
     */
    public function __construct(
        ?string $organization = null,
        ?string $name = null,
        ?array $addressLine = null,
        ?string $postalCode = null,
        ?string $city = null,
        ?string $state = null,
        ?string $country = null,
        ?string $email = null,
        ?string $voice = null,
        ?string $fax = null,
        array|object|null $properties = null,
        ?\RealtimeRegister\Model\PostalInfoType $postalInfoType = null,
        ?\RealtimeRegister\Model\ContactInfo $internationalizedPostalInfo = null,
        ?array $status = null,
        ?string $id = null,
        ?string $authcode = null,
        ?string $registrar = null,
    ) {
        // a property the caller did not set stays unset - never the spec's `default`, which
        // is what the api applies to a property it is not sent; the setter's doc names it
        $this->container['organization'] ??= null;
        $this->container['name'] ??= null;
        $this->container['addressLine'] ??= null;
        $this->container['postalCode'] ??= null;
        $this->container['city'] ??= null;
        $this->container['state'] ??= null;
        $this->container['country'] ??= null;
        $this->container['email'] ??= null;
        $this->container['voice'] ??= null;
        $this->container['fax'] ??= null;
        $this->container['properties'] ??= null;
        $this->container['postalInfoType'] ??= null;
        $this->container['internationalizedPostalInfo'] ??= null;
        $this->container['status'] ??= null;
        $this->container['id'] ??= null;
        $this->container['authcode'] ??= null;
        $this->container['registrar'] ??= null;
        if ($organization !== null) {
            $this->setOrganization($organization);
        }
        if ($name !== null) {
            $this->setName($name);
        }
        if ($addressLine !== null) {
            $this->setAddressLine($addressLine);
        }
        if ($postalCode !== null) {
            $this->setPostalCode($postalCode);
        }
        if ($city !== null) {
            $this->setCity($city);
        }
        if ($state !== null) {
            $this->setState($state);
        }
        if ($country !== null) {
            $this->setCountry($country);
        }
        if ($email !== null) {
            $this->setEmail($email);
        }
        if ($voice !== null) {
            $this->setVoice($voice);
        }
        if ($fax !== null) {
            $this->setFax($fax);
        }
        if ($properties !== null) {
            $this->setProperties($properties);
        }
        if ($postalInfoType !== null) {
            $this->setPostalInfoType($postalInfoType);
        }
        if ($internationalizedPostalInfo !== null) {
            $this->setInternationalizedPostalInfo($internationalizedPostalInfo);
        }
        if ($status !== null) {
            $this->setStatus($status);
        }
        if ($id !== null) {
            $this->setId($id);
        }
        if ($authcode !== null) {
            $this->setAuthcode($authcode);
        }
        if ($registrar !== null) {
            $this->setRegistrar($registrar);
        }
    }


    /**
     * The name of the organization
     *
     * @return string|null
     */
    public function getOrganization(): ?string
    {
        
        return $this->container['organization'];
        
    }

    /**
     * Sets organization; null unsets it, and it is not sent.
     *
     * @param string|null $organization The name of the organization
     *
     * @return $this
     */
    public function setOrganization(?string $organization): static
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
     * The name of the person
     *
     * @return string|null
     */
    public function getName(): ?string
    {
        
        return $this->container['name'];
        
    }

    /**
     * Sets name; null unsets it, and it is not sent.
     *
     * @param string|null $name The name of the person
     *
     * @return $this
     */
    public function setName(?string $name): static
    {
        if ($name === null) {
            // unset: left out of what is sent
            $this->container['name'] = null;
            return $this;
        }
        $this->container['name'] = $name;

        return $this;
    }

    /**
     * The address lines
     *
     * @return string[]|null
     */
    public function getAddressLine(): ?array
    {
        
        return $this->container['addressLine'];
        
    }

    /**
     * Sets addressLine; null unsets it, and it is not sent.
     *
     * @param string[]|null $addressLine The address lines
     *
     * @return $this
     */
    public function setAddressLine(?array $addressLine): static
    {
        if ($addressLine === null) {
            // unset: left out of what is sent
            $this->container['addressLine'] = null;
            return $this;
        }
        $this->container['addressLine'] = $addressLine;

        return $this;
    }

    /**
     * The postal code
     *
     * @return string|null
     */
    public function getPostalCode(): ?string
    {
        
        return $this->container['postalCode'];
        
    }

    /**
     * Sets postalCode; null unsets it, and it is not sent.
     *
     * @param string|null $postalCode The postal code
     *
     * @return $this
     */
    public function setPostalCode(?string $postalCode): static
    {
        if ($postalCode === null) {
            // unset: left out of what is sent
            $this->container['postalCode'] = null;
            return $this;
        }
        $this->container['postalCode'] = $postalCode;

        return $this;
    }

    /**
     * The city
     *
     * @return string|null
     */
    public function getCity(): ?string
    {
        
        return $this->container['city'];
        
    }

    /**
     * Sets city; null unsets it, and it is not sent.
     *
     * @param string|null $city The city
     *
     * @return $this
     */
    public function setCity(?string $city): static
    {
        if ($city === null) {
            // unset: left out of what is sent
            $this->container['city'] = null;
            return $this;
        }
        $this->container['city'] = $city;

        return $this;
    }

    /**
     * The state or province
     *
     * @return string|null
     */
    public function getState(): ?string
    {
        
        return $this->container['state'];
        
    }

    /**
     * Sets state; null unsets it, and it is not sent.
     *
     * @param string|null $state The state or province
     *
     * @return $this
     */
    public function setState(?string $state): static
    {
        if ($state === null) {
            // unset: left out of what is sent
            $this->container['state'] = null;
            return $this;
        }
        $this->container['state'] = $state;

        return $this;
    }

    /**
     * The ISO 3166-1 alpha-2 country code
     *
     * @return string|null
     */
    public function getCountry(): ?string
    {
        
        return $this->container['country'];
        
    }

    /**
     * Sets country; null unsets it, and it is not sent.
     *
     * @param string|null $country The ISO 3166-1 alpha-2 country code
     *
     * @return $this
     */
    public function setCountry(?string $country): static
    {
        if ($country === null) {
            // unset: left out of what is sent
            $this->container['country'] = null;
            return $this;
        }
        $this->container['country'] = $country;

        return $this;
    }

    /**
     * The email address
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
     * @param string|null $email The email address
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
        $this->container['email'] = $email;

        return $this;
    }

    /**
     * The telephone number
     *
     * @return string|null
     */
    public function getVoice(): ?string
    {
        
        return $this->container['voice'];
        
    }

    /**
     * Sets voice; null unsets it, and it is not sent.
     *
     * @param string|null $voice The telephone number
     *
     * @return $this
     */
    public function setVoice(?string $voice): static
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
     * The fax number
     *
     * @return string|null
     */
    public function getFax(): ?string
    {
        
        return $this->container['fax'];
        
    }

    /**
     * Sets fax; null unsets it, and it is not sent.
     *
     * @param string|null $fax The fax number
     *
     * @return $this
     */
    public function setFax(?string $fax): static
    {
        if ($fax === null) {
            // unset: left out of what is sent
            $this->container['fax'] = null;
            return $this;
        }
        $this->container['fax'] = $fax;

        return $this;
    }

    /**
     * Registry specific contact properties, keyed by registry name
     *
     * @return array<string, mixed>|object|null
     */
    public function getProperties(): array|object|null
    {
        
        return $this->container['properties'];
        
    }

    /**
     * Sets properties; null unsets it, and it is not sent.
     *
     * @param array<string, mixed>|object|null $properties Registry specific contact properties, keyed by registry name
     *
     * @return $this
     */
    public function setProperties(array|object|null $properties): static
    {
        if ($properties === null) {
            // unset: left out of what is sent
            $this->container['properties'] = null;
            return $this;
        }
        $this->container['properties'] = $properties;

        return $this;
    }

    /**
     * The postal info type of this contact
     *
     * @return \RealtimeRegister\Model\PostalInfoType|null
     */
    public function getPostalInfoType(): ?\RealtimeRegister\Model\PostalInfoType
    {
        
        return $this->container['postalInfoType'];
        
    }

    /**
     * Sets postalInfoType; null unsets it, and it is not sent.
     *
     * @param \RealtimeRegister\Model\PostalInfoType|null $postalInfoType The postal info type of this contact
     *
     * @return $this
     */
    public function setPostalInfoType(?\RealtimeRegister\Model\PostalInfoType $postalInfoType): static
    {
        if ($postalInfoType === null) {
            // unset: left out of what is sent
            $this->container['postalInfoType'] = null;
            return $this;
        }
        $this->container['postalInfoType'] = $postalInfoType;

        return $this;
    }

    /**
     * The internationalized postal info, when the contact itself is localized
     *
     * @return \RealtimeRegister\Model\ContactInfo|null
     */
    public function getInternationalizedPostalInfo(): ?\RealtimeRegister\Model\ContactInfo
    {
        
        return $this->container['internationalizedPostalInfo'];
        
    }

    /**
     * Sets internationalizedPostalInfo; null unsets it, and it is not sent.
     *
     * @param \RealtimeRegister\Model\ContactInfo|null $internationalizedPostalInfo The internationalized postal info, when the contact itself is localized
     *
     * @return $this
     */
    public function setInternationalizedPostalInfo(?\RealtimeRegister\Model\ContactInfo $internationalizedPostalInfo): static
    {
        if ($internationalizedPostalInfo === null) {
            // unset: left out of what is sent
            $this->container['internationalizedPostalInfo'] = null;
            return $this;
        }
        $this->container['internationalizedPostalInfo'] = $internationalizedPostalInfo;

        return $this;
    }

    /**
     * The status of the contact
     *
     * @return \RealtimeRegister\Model\ContactStatus[]|null
     */
    public function getStatus(): ?array
    {
        
        return $this->container['status'];
        
    }

    /**
     * Sets status; null unsets it, and it is not sent.
     *
     * @param \RealtimeRegister\Model\ContactStatus[]|null $status The status of the contact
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
     * Registry contact id
     *
     * @return string
     * @throws \LogicException when the model holds no id, which only a model built
     *         without it can lack
     */
    public function getId(): string
    {
        
        return $this->container['id'] ?? throw new \LogicException(sprintf('this %s holds no id, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets id.
     *
     * @param string $id Registry contact id
     *
     * @return $this
     */
    public function setId(string $id): static
    {
        if ($id === null) {
            throw new InvalidArgumentException('id of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['id'] = $id;

        return $this;
    }

    /**
     * Registry contact auth code
     *
     * @return string
     * @throws \LogicException when the model holds no authcode, which only a model built
     *         without it can lack
     */
    public function getAuthcode(): string
    {
        
        return $this->container['authcode'] ?? throw new \LogicException(sprintf('this %s holds no authcode, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets authcode.
     *
     * @param string $authcode Registry contact auth code
     *
     * @return $this
     */
    public function setAuthcode(string $authcode): static
    {
        if ($authcode === null) {
            throw new InvalidArgumentException('authcode of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['authcode'] = $authcode;

        return $this;
    }

    /**
     * Registrar of contact
     *
     * @return string|null
     */
    public function getRegistrar(): ?string
    {
        
        return $this->container['registrar'];
        
    }

    /**
     * Sets registrar; null unsets it, and it is not sent.
     *
     * @param string|null $registrar Registrar of contact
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


