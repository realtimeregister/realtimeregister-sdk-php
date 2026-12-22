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
 * Command to update a contact.
 */
class UpdateContactCommand implements ModelInterface, JsonSerializable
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
    protected static string $openAPIModelName = 'UpdateContactCommand';

    /**
     * Array of property to type mappings. Used for (de)serialization
     *
     * @var array<string, string>
     */
    protected static array $openAPITypes = [
        'brand' => 'string',
        'city' => 'string',
        'country' => 'string',
        'email' => 'string',
        'fax' => 'string',
        'name' => 'string',
        'organization' => 'string',
        'addressLine' => 'string[]',
        'postalCode' => 'string',
        'state' => 'string',
        'voice' => 'string',
        'validations' => '\RealtimeRegister\Model\ContactValidationCommand[]',
        'designatedAgent' => '\RealtimeRegister\Model\ApprovalType',
        'disclosedFields' => '\RealtimeRegister\Model\DisclosedField[]',
        'verifications' => '\RealtimeRegister\Model\ContactVerificationCommand[]'
    ];

    /**
     * Array of property to format mappings. Used for (de)serialization
     *
     * @var array<string, string|null>
     */
    protected static array $openAPIFormats = [
        'brand' => null,
        'city' => null,
        'country' => null,
        'email' => null,
        'fax' => null,
        'name' => null,
        'organization' => null,
        'addressLine' => null,
        'postalCode' => null,
        'state' => null,
        'voice' => null,
        'validations' => null,
        'designatedAgent' => null,
        'disclosedFields' => null,
        'verifications' => null
    ];

    /**
     * Array of nullable properties. Used for (de)serialization
     *
     * @var array<string, bool>
     */
    protected static array $openAPINullables = [
        'brand' => false,
        'city' => false,
        'country' => false,
        'email' => false,
        'fax' => false,
        'name' => false,
        'organization' => false,
        'addressLine' => false,
        'postalCode' => false,
        'state' => false,
        'voice' => false,
        'validations' => false,
        'designatedAgent' => false,
        'disclosedFields' => false,
        'verifications' => false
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
        'brand' => 'brand',
        'city' => 'city',
        'country' => 'country',
        'email' => 'email',
        'fax' => 'fax',
        'name' => 'name',
        'organization' => 'organization',
        'addressLine' => 'addressLine',
        'postalCode' => 'postalCode',
        'state' => 'state',
        'voice' => 'voice',
        'validations' => 'validations',
        'designatedAgent' => 'designatedAgent',
        'disclosedFields' => 'disclosedFields',
        'verifications' => 'verifications'
    ];

    /**
     * Array of attributes to setter functions (for deserialization of responses)
     *
     * @var array<string, string>
     */
    protected static array $setters = [
        'brand' => 'setBrand',
        'city' => 'setCity',
        'country' => 'setCountry',
        'email' => 'setEmail',
        'fax' => 'setFax',
        'name' => 'setName',
        'organization' => 'setOrganization',
        'addressLine' => 'setAddressLine',
        'postalCode' => 'setPostalCode',
        'state' => 'setState',
        'voice' => 'setVoice',
        'validations' => 'setValidations',
        'designatedAgent' => 'setDesignatedAgent',
        'disclosedFields' => 'setDisclosedFields',
        'verifications' => 'setVerifications'
    ];

    /**
     * Array of attributes to getter functions (for serialization of requests)
     *
     * @var array<string, string>
     */
    protected static array $getters = [
        'brand' => 'getBrand',
        'city' => 'getCity',
        'country' => 'getCountry',
        'email' => 'getEmail',
        'fax' => 'getFax',
        'name' => 'getName',
        'organization' => 'getOrganization',
        'addressLine' => 'getAddressLine',
        'postalCode' => 'getPostalCode',
        'state' => 'getState',
        'voice' => 'getVoice',
        'validations' => 'getValidations',
        'designatedAgent' => 'getDesignatedAgent',
        'disclosedFields' => 'getDisclosedFields',
        'verifications' => 'getVerifications'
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
     * Pass what to set by name - `new UpdateContactCommand(brand: ...)` - and leave out what
     * stays unset: a property left unset is not sent, a getter of an unset one returns null
     * (or, for one the api always sends, throws a LogicException). Each value goes through
     * its setter, which checks it.
     *
     * @param string|null $brand The brand to link the contact to
     * @param string|null $city The city
     * @param string|null $country The ISO 3166-1 alpha-2 country code
     * @param string|null $email The email address
     * @param string|null $fax The fax telephone number, E164a format, eg: +31.384530759
     * @param string|null $name The name of the person
     * @param string|null $organization The name of the organization
     * @param string[]|null $addressLine The address lines
     * @param string|null $postalCode Postal code
     * @param string|null $state The state
     * @param string|null $voice The voice telephone number, E164a format, eg: +31.384530759
     * @param \RealtimeRegister\Model\ContactValidationCommand[]|null $validations List of categories that have been validated. Only available on accounts with the applicable agreement, and requires the CONTACT_VALIDATION permission.
     * @param \RealtimeRegister\Model\ApprovalType|null $designatedAgent Indicates for whom you are acting as a designated agent
     * @param \RealtimeRegister\Model\DisclosedField[]|null $disclosedFields List of fields you wish to disclose (in RDAP) where this contact is used. Country and state are always publicly available.
     * @param \RealtimeRegister\Model\ContactVerificationCommand[]|null $verifications Verifications performed for this contact. Requires the CONTACT_VERIFICATION permission.
     */
    public function __construct(
        ?string $brand = null,
        ?string $city = null,
        ?string $country = null,
        ?string $email = null,
        ?string $fax = null,
        ?string $name = null,
        ?string $organization = null,
        ?array $addressLine = null,
        ?string $postalCode = null,
        ?string $state = null,
        ?string $voice = null,
        ?array $validations = null,
        ?\RealtimeRegister\Model\ApprovalType $designatedAgent = null,
        ?array $disclosedFields = null,
        ?array $verifications = null,
    ) {
        // a property the caller did not set stays unset - never the spec's `default`, which
        // is what the api applies to a property it is not sent; the setter's doc names it
        $this->container['brand'] ??= null;
        $this->container['city'] ??= null;
        $this->container['country'] ??= null;
        $this->container['email'] ??= null;
        $this->container['fax'] ??= null;
        $this->container['name'] ??= null;
        $this->container['organization'] ??= null;
        $this->container['addressLine'] ??= null;
        $this->container['postalCode'] ??= null;
        $this->container['state'] ??= null;
        $this->container['voice'] ??= null;
        $this->container['validations'] ??= null;
        $this->container['designatedAgent'] ??= null;
        $this->container['disclosedFields'] ??= null;
        $this->container['verifications'] ??= null;
        if ($brand !== null) {
            $this->setBrand($brand);
        }
        if ($city !== null) {
            $this->setCity($city);
        }
        if ($country !== null) {
            $this->setCountry($country);
        }
        if ($email !== null) {
            $this->setEmail($email);
        }
        if ($fax !== null) {
            $this->setFax($fax);
        }
        if ($name !== null) {
            $this->setName($name);
        }
        if ($organization !== null) {
            $this->setOrganization($organization);
        }
        if ($addressLine !== null) {
            $this->setAddressLine($addressLine);
        }
        if ($postalCode !== null) {
            $this->setPostalCode($postalCode);
        }
        if ($state !== null) {
            $this->setState($state);
        }
        if ($voice !== null) {
            $this->setVoice($voice);
        }
        if ($validations !== null) {
            $this->setValidations($validations);
        }
        if ($designatedAgent !== null) {
            $this->setDesignatedAgent($designatedAgent);
        }
        if ($disclosedFields !== null) {
            $this->setDisclosedFields($disclosedFields);
        }
        if ($verifications !== null) {
            $this->setVerifications($verifications);
        }
    }


    /**
     * The brand to link the contact to
     *
     * @return string|null
     */
    public function getBrand(): ?string
    {
        
        return $this->container['brand'];
        
    }

    /**
     * Sets brand; null unsets it, and it is not sent.
     *
     * @param string|null $brand The brand to link the contact to
     *
     * @return $this
     */
    public function setBrand(?string $brand): static
    {
        if ($brand === null) {
            // unset: left out of what is sent
            $this->container['brand'] = null;
            return $this;
        }
        if ((mb_strlen($brand) > 40)) {
            throw new InvalidArgumentException('invalid length for $brand of UpdateContactCommand, must be smaller than or equal to 40.');
        }
        if ((mb_strlen($brand) < 3)) {
            throw new InvalidArgumentException('invalid length for $brand of UpdateContactCommand, must be bigger than or equal to 3.');
        }

        $this->container['brand'] = $brand;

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
        if ((mb_strlen($email) > 255)) {
            throw new InvalidArgumentException('invalid length for $email of UpdateContactCommand, must be smaller than or equal to 255.');
        }
        if ((mb_strlen($email) < 6)) {
            throw new InvalidArgumentException('invalid length for $email of UpdateContactCommand, must be bigger than or equal to 6.');
        }

        $this->container['email'] = $email;

        return $this;
    }

    /**
     * The fax telephone number, E164a format, eg: +31.384530759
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
     * @param string|null $fax The fax telephone number, E164a format, eg: +31.384530759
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
        if ((mb_strlen($fax) > 17)) {
            throw new InvalidArgumentException('invalid length for $fax of UpdateContactCommand, must be smaller than or equal to 17.');
        }

        $this->container['fax'] = $fax;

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
        if ((count($addressLine) > 3)) {
            throw new InvalidArgumentException('invalid value for $addressLine of UpdateContactCommand, number of items must be less than or equal to 3.');
        }
        if ((count($addressLine) < 1)) {
            throw new InvalidArgumentException('invalid length for $addressLine of UpdateContactCommand, number of items must be greater than or equal to 1.');
        }
        $this->container['addressLine'] = $addressLine;

        return $this;
    }

    /**
     * Postal code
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
     * @param string|null $postalCode Postal code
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
     * The state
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
     * @param string|null $state The state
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
     * The voice telephone number, E164a format, eg: +31.384530759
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
     * @param string|null $voice The voice telephone number, E164a format, eg: +31.384530759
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
        if ((mb_strlen($voice) > 17)) {
            throw new InvalidArgumentException('invalid length for $voice of UpdateContactCommand, must be smaller than or equal to 17.');
        }
        if ((mb_strlen($voice) < 4)) {
            throw new InvalidArgumentException('invalid length for $voice of UpdateContactCommand, must be bigger than or equal to 4.');
        }

        $this->container['voice'] = $voice;

        return $this;
    }

    /**
     * List of categories that have been validated. Only available on accounts with the applicable agreement, and requires the CONTACT_VALIDATION permission.
     *
     * @return \RealtimeRegister\Model\ContactValidationCommand[]|null
     */
    public function getValidations(): ?array
    {
        
        return $this->container['validations'];
        
    }

    /**
     * Sets validations; null unsets it, and it is not sent.
     *
     * @param \RealtimeRegister\Model\ContactValidationCommand[]|null $validations List of categories that have been validated. Only available on accounts with the applicable agreement, and requires the CONTACT_VALIDATION permission.
     *
     * @return $this
     */
    public function setValidations(?array $validations): static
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
     * Indicates for whom you are acting as a designated agent
     *
     * @return \RealtimeRegister\Model\ApprovalType|null
     */
    public function getDesignatedAgent(): ?\RealtimeRegister\Model\ApprovalType
    {
        
        return $this->container['designatedAgent'];
        
    }

    /**
     * Sets designatedAgent; null unsets it, and it is not sent.
     *
     * @param \RealtimeRegister\Model\ApprovalType|null $designatedAgent Indicates for whom you are acting as a designated agent
     *
     * @return $this
     */
    public function setDesignatedAgent(?\RealtimeRegister\Model\ApprovalType $designatedAgent): static
    {
        if ($designatedAgent === null) {
            // unset: left out of what is sent
            $this->container['designatedAgent'] = null;
            return $this;
        }
        $this->container['designatedAgent'] = $designatedAgent;

        return $this;
    }

    /**
     * List of fields you wish to disclose (in RDAP) where this contact is used. Country and state are always publicly available.
     *
     * @return \RealtimeRegister\Model\DisclosedField[]|null
     */
    public function getDisclosedFields(): ?array
    {
        
        return $this->container['disclosedFields'];
        
    }

    /**
     * Sets disclosedFields; null unsets it, and it is not sent.
     *
     * @param \RealtimeRegister\Model\DisclosedField[]|null $disclosedFields List of fields you wish to disclose (in RDAP) where this contact is used. Country and state are always publicly available.
     *
     * @return $this
     */
    public function setDisclosedFields(?array $disclosedFields): static
    {
        if ($disclosedFields === null) {
            // unset: left out of what is sent
            $this->container['disclosedFields'] = null;
            return $this;
        }

        $this->container['disclosedFields'] = $disclosedFields;

        return $this;
    }

    /**
     * Verifications performed for this contact. Requires the CONTACT_VERIFICATION permission.
     *
     * @return \RealtimeRegister\Model\ContactVerificationCommand[]|null
     */
    public function getVerifications(): ?array
    {
        
        return $this->container['verifications'];
        
    }

    /**
     * Sets verifications; null unsets it, and it is not sent.
     *
     * @param \RealtimeRegister\Model\ContactVerificationCommand[]|null $verifications Verifications performed for this contact. Requires the CONTACT_VERIFICATION permission.
     *
     * @return $this
     */
    public function setVerifications(?array $verifications): static
    {
        if ($verifications === null) {
            // unset: left out of what is sent
            $this->container['verifications'] = null;
            return $this;
        }
        $this->container['verifications'] = $verifications;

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


