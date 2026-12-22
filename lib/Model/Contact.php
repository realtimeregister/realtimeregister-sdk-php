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
 * A contact
 */
class Contact implements ModelInterface, JsonSerializable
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
    protected static string $openAPIModelName = 'Contact';

    /**
     * Array of property to type mappings. Used for (de)serialization
     *
     * @var array<string, string>
     */
    protected static array $openAPITypes = [
        'customer' => 'string',
        'brand' => 'string',
        'handle' => 'string',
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
        'createdDate' => '\DateTime',
        'updatedDate' => '\DateTime',
        'validations' => '\RealtimeRegister\Model\ContactValidation[]',
        'verifications' => '\RealtimeRegister\Model\ContactVerification[]',
        'disclosedFields' => '\RealtimeRegister\Model\DisclosedField[]',
        'registries' => 'string[]',
        'registryAccounts' => '\RealtimeRegister\Model\ContactRegistryAccount[]',
        'properties' => 'array<string,array<string,string>>'
    ];

    /**
     * Array of property to format mappings. Used for (de)serialization
     *
     * @var array<string, string|null>
     */
    protected static array $openAPIFormats = [
        'customer' => null,
        'brand' => null,
        'handle' => null,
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
        'createdDate' => 'date-time',
        'updatedDate' => 'date-time',
        'validations' => null,
        'verifications' => null,
        'disclosedFields' => null,
        'registries' => null,
        'registryAccounts' => null,
        'properties' => null
    ];

    /**
     * Array of nullable properties. Used for (de)serialization
     *
     * @var array<string, bool>
     */
    protected static array $openAPINullables = [
        'customer' => false,
        'brand' => false,
        'handle' => false,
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
        'createdDate' => false,
        'updatedDate' => false,
        'validations' => false,
        'verifications' => false,
        'disclosedFields' => false,
        'registries' => false,
        'registryAccounts' => false,
        'properties' => false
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
        'customer',
        'brand',
        'handle',
        'name',
        'addressLine',
        'postalCode',
        'city',
        'country',
        'email',
        'voice',
        'createdDate',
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
        'customer' => 'customer',
        'brand' => 'brand',
        'handle' => 'handle',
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
        'createdDate' => 'createdDate',
        'updatedDate' => 'updatedDate',
        'validations' => 'validations',
        'verifications' => 'verifications',
        'disclosedFields' => 'disclosedFields',
        'registries' => 'registries',
        'registryAccounts' => 'registryAccounts',
        'properties' => 'properties'
    ];

    /**
     * Array of attributes to setter functions (for deserialization of responses)
     *
     * @var array<string, string>
     */
    protected static array $setters = [
        'customer' => 'setCustomer',
        'brand' => 'setBrand',
        'handle' => 'setHandle',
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
        'createdDate' => 'setCreatedDate',
        'updatedDate' => 'setUpdatedDate',
        'validations' => 'setValidations',
        'verifications' => 'setVerifications',
        'disclosedFields' => 'setDisclosedFields',
        'registries' => 'setRegistries',
        'registryAccounts' => 'setRegistryAccounts',
        'properties' => 'setProperties'
    ];

    /**
     * Array of attributes to getter functions (for serialization of requests)
     *
     * @var array<string, string>
     */
    protected static array $getters = [
        'customer' => 'getCustomer',
        'brand' => 'getBrand',
        'handle' => 'getHandle',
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
        'createdDate' => 'getCreatedDate',
        'updatedDate' => 'getUpdatedDate',
        'validations' => 'getValidations',
        'verifications' => 'getVerifications',
        'disclosedFields' => 'getDisclosedFields',
        'registries' => 'getRegistries',
        'registryAccounts' => 'getRegistryAccounts',
        'properties' => 'getProperties'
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
     * Pass what to set by name - `new Contact(customer: ...)` - and leave out what
     * stays unset: a property left unset is not sent, a getter of an unset one returns null
     * (or, for one the api always sends, throws a LogicException). Each value goes through
     * its setter, which checks it.
     *
     * @param string|null $customer The customer handle
     * @param string|null $brand The brand the contact belongs to
     * @param string|null $handle The contact handle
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
     * @param \DateTimeInterface|null $createdDate The date the contact was created
     * @param \DateTimeInterface|null $updatedDate The date the contact was last updated
     * @param \RealtimeRegister\Model\ContactValidation[]|null $validations Categories the contact has validated
     * @param \RealtimeRegister\Model\ContactVerification[]|null $verifications Verifications performed for this contact
     * @param \RealtimeRegister\Model\DisclosedField[]|null $disclosedFields The fields disclosed in public registry directories, left out when none are
     * @param string[]|null $registries The names of the registries this contact is linked to
     * @param \RealtimeRegister\Model\ContactRegistryAccount[]|null $registryAccounts _Gateway_: The associated contact objects at registries
     * @param array<string, mixed>|object|null $properties Contact registry properties, nested map of registry and the contact properties for that registry, left out when there are none
     */
    public function __construct(
        ?string $customer = null,
        ?string $brand = null,
        ?string $handle = null,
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
        ?\DateTimeInterface $createdDate = null,
        ?\DateTimeInterface $updatedDate = null,
        ?array $validations = null,
        ?array $verifications = null,
        ?array $disclosedFields = null,
        ?array $registries = null,
        ?array $registryAccounts = null,
        array|object|null $properties = null,
    ) {
        // a property the caller did not set stays unset - never the spec's `default`, which
        // is what the api applies to a property it is not sent; the setter's doc names it
        $this->container['customer'] ??= null;
        $this->container['brand'] ??= null;
        $this->container['handle'] ??= null;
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
        $this->container['createdDate'] ??= null;
        $this->container['updatedDate'] ??= null;
        $this->container['validations'] ??= null;
        $this->container['verifications'] ??= null;
        $this->container['disclosedFields'] ??= null;
        $this->container['registries'] ??= null;
        $this->container['registryAccounts'] ??= null;
        $this->container['properties'] ??= null;
        if ($customer !== null) {
            $this->setCustomer($customer);
        }
        if ($brand !== null) {
            $this->setBrand($brand);
        }
        if ($handle !== null) {
            $this->setHandle($handle);
        }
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
        if ($createdDate !== null) {
            $this->setCreatedDate($createdDate);
        }
        if ($updatedDate !== null) {
            $this->setUpdatedDate($updatedDate);
        }
        if ($validations !== null) {
            $this->setValidations($validations);
        }
        if ($verifications !== null) {
            $this->setVerifications($verifications);
        }
        if ($disclosedFields !== null) {
            $this->setDisclosedFields($disclosedFields);
        }
        if ($registries !== null) {
            $this->setRegistries($registries);
        }
        if ($registryAccounts !== null) {
            $this->setRegistryAccounts($registryAccounts);
        }
        if ($properties !== null) {
            $this->setProperties($properties);
        }
    }


    /**
     * The customer handle
     *
     * @return string
     * @throws \LogicException when the model holds no customer, which only a model built
     *         without it can lack
     */
    public function getCustomer(): string
    {
        
        return $this->container['customer'] ?? throw new \LogicException(sprintf('this %s holds no customer, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets customer.
     *
     * @param string $customer The customer handle
     *
     * @return $this
     */
    public function setCustomer(string $customer): static
    {
        if ($customer === null) {
            throw new InvalidArgumentException('customer of ' . static::$openAPIModelName . ' cannot be null');
        }
        if ((mb_strlen($customer) > 40)) {
            throw new InvalidArgumentException('invalid length for $customer of Contact, must be smaller than or equal to 40.');
        }
        if ((mb_strlen($customer) < 3)) {
            throw new InvalidArgumentException('invalid length for $customer of Contact, must be bigger than or equal to 3.');
        }

        $this->container['customer'] = $customer;

        return $this;
    }

    /**
     * The brand the contact belongs to
     *
     * @return string
     * @throws \LogicException when the model holds no brand, which only a model built
     *         without it can lack
     */
    public function getBrand(): string
    {
        
        return $this->container['brand'] ?? throw new \LogicException(sprintf('this %s holds no brand, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets brand.
     *
     * @param string $brand The brand the contact belongs to
     *
     * @return $this
     */
    public function setBrand(string $brand): static
    {
        if ($brand === null) {
            throw new InvalidArgumentException('brand of ' . static::$openAPIModelName . ' cannot be null');
        }
        if ((mb_strlen($brand) > 40)) {
            throw new InvalidArgumentException('invalid length for $brand of Contact, must be smaller than or equal to 40.');
        }
        if ((mb_strlen($brand) < 3)) {
            throw new InvalidArgumentException('invalid length for $brand of Contact, must be bigger than or equal to 3.');
        }

        $this->container['brand'] = $brand;

        return $this;
    }

    /**
     * The contact handle
     *
     * @return string
     * @throws \LogicException when the model holds no handle, which only a model built
     *         without it can lack
     */
    public function getHandle(): string
    {
        
        return $this->container['handle'] ?? throw new \LogicException(sprintf('this %s holds no handle, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets handle.
     *
     * @param string $handle The contact handle
     *
     * @return $this
     */
    public function setHandle(string $handle): static
    {
        if ($handle === null) {
            throw new InvalidArgumentException('handle of ' . static::$openAPIModelName . ' cannot be null');
        }
        if ((mb_strlen($handle) > 40)) {
            throw new InvalidArgumentException('invalid length for $handle of Contact, must be smaller than or equal to 40.');
        }
        if ((mb_strlen($handle) < 3)) {
            throw new InvalidArgumentException('invalid length for $handle of Contact, must be bigger than or equal to 3.');
        }

        $this->container['handle'] = $handle;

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
     * The name of the person
     *
     * @return string
     * @throws \LogicException when the model holds no name, which only a model built
     *         without it can lack
     */
    public function getName(): string
    {
        
        return $this->container['name'] ?? throw new \LogicException(sprintf('this %s holds no name, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets name.
     *
     * @param string $name The name of the person
     *
     * @return $this
     */
    public function setName(string $name): static
    {
        if ($name === null) {
            throw new InvalidArgumentException('name of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['name'] = $name;

        return $this;
    }

    /**
     * The address lines
     *
     * @return string[]
     * @throws \LogicException when the model holds no addressLine, which only a model built
     *         without it can lack
     */
    public function getAddressLine(): array
    {
        
        return $this->container['addressLine'] ?? throw new \LogicException(sprintf('this %s holds no addressLine, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets addressLine.
     *
     * @param string[] $addressLine The address lines
     *
     * @return $this
     */
    public function setAddressLine(array $addressLine): static
    {
        if ($addressLine === null) {
            throw new InvalidArgumentException('addressLine of ' . static::$openAPIModelName . ' cannot be null');
        }
        if ((count($addressLine) > 3)) {
            throw new InvalidArgumentException('invalid value for $addressLine of Contact, number of items must be less than or equal to 3.');
        }
        if ((count($addressLine) < 1)) {
            throw new InvalidArgumentException('invalid length for $addressLine of Contact, number of items must be greater than or equal to 1.');
        }
        $this->container['addressLine'] = $addressLine;

        return $this;
    }

    /**
     * The postal code
     *
     * @return string
     * @throws \LogicException when the model holds no postalCode, which only a model built
     *         without it can lack
     */
    public function getPostalCode(): string
    {
        
        return $this->container['postalCode'] ?? throw new \LogicException(sprintf('this %s holds no postalCode, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets postalCode.
     *
     * @param string $postalCode The postal code
     *
     * @return $this
     */
    public function setPostalCode(string $postalCode): static
    {
        if ($postalCode === null) {
            throw new InvalidArgumentException('postalCode of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['postalCode'] = $postalCode;

        return $this;
    }

    /**
     * The city
     *
     * @return string
     * @throws \LogicException when the model holds no city, which only a model built
     *         without it can lack
     */
    public function getCity(): string
    {
        
        return $this->container['city'] ?? throw new \LogicException(sprintf('this %s holds no city, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets city.
     *
     * @param string $city The city
     *
     * @return $this
     */
    public function setCity(string $city): static
    {
        if ($city === null) {
            throw new InvalidArgumentException('city of ' . static::$openAPIModelName . ' cannot be null');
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
     * @return string
     * @throws \LogicException when the model holds no country, which only a model built
     *         without it can lack
     */
    public function getCountry(): string
    {
        
        return $this->container['country'] ?? throw new \LogicException(sprintf('this %s holds no country, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets country.
     *
     * @param string $country The ISO 3166-1 alpha-2 country code
     *
     * @return $this
     */
    public function setCountry(string $country): static
    {
        if ($country === null) {
            throw new InvalidArgumentException('country of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['country'] = $country;

        return $this;
    }

    /**
     * The email address
     *
     * @return string
     * @throws \LogicException when the model holds no email, which only a model built
     *         without it can lack
     */
    public function getEmail(): string
    {
        
        return $this->container['email'] ?? throw new \LogicException(sprintf('this %s holds no email, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets email.
     *
     * @param string $email The email address
     *
     * @return $this
     */
    public function setEmail(string $email): static
    {
        if ($email === null) {
            throw new InvalidArgumentException('email of ' . static::$openAPIModelName . ' cannot be null');
        }
        if ((mb_strlen($email) > 255)) {
            throw new InvalidArgumentException('invalid length for $email of Contact, must be smaller than or equal to 255.');
        }
        if ((mb_strlen($email) < 6)) {
            throw new InvalidArgumentException('invalid length for $email of Contact, must be bigger than or equal to 6.');
        }

        $this->container['email'] = $email;

        return $this;
    }

    /**
     * The telephone number
     *
     * @return string
     * @throws \LogicException when the model holds no voice, which only a model built
     *         without it can lack
     */
    public function getVoice(): string
    {
        
        return $this->container['voice'] ?? throw new \LogicException(sprintf('this %s holds no voice, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets voice.
     *
     * @param string $voice The telephone number
     *
     * @return $this
     */
    public function setVoice(string $voice): static
    {
        if ($voice === null) {
            throw new InvalidArgumentException('voice of ' . static::$openAPIModelName . ' cannot be null');
        }
        if ((mb_strlen($voice) > 17)) {
            throw new InvalidArgumentException('invalid length for $voice of Contact, must be smaller than or equal to 17.');
        }
        if ((mb_strlen($voice) < 4)) {
            throw new InvalidArgumentException('invalid length for $voice of Contact, must be bigger than or equal to 4.');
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
        if ((mb_strlen($fax) > 17)) {
            throw new InvalidArgumentException('invalid length for $fax of Contact, must be smaller than or equal to 17.');
        }
        if ((mb_strlen($fax) < 4)) {
            throw new InvalidArgumentException('invalid length for $fax of Contact, must be bigger than or equal to 4.');
        }

        $this->container['fax'] = $fax;

        return $this;
    }

    /**
     * The date the contact was created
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
     * @param \DateTimeInterface $createdDate The date the contact was created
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
     * The date the contact was last updated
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
     * @param \DateTimeInterface|null $updatedDate The date the contact was last updated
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
     * Categories the contact has validated
     *
     * @return \RealtimeRegister\Model\ContactValidation[]|null
     */
    public function getValidations(): ?array
    {
        
        return $this->container['validations'];
        
    }

    /**
     * Sets validations; null unsets it, and it is not sent.
     *
     * @param \RealtimeRegister\Model\ContactValidation[]|null $validations Categories the contact has validated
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
     * Verifications performed for this contact
     *
     * @return \RealtimeRegister\Model\ContactVerification[]|null
     */
    public function getVerifications(): ?array
    {
        
        return $this->container['verifications'];
        
    }

    /**
     * Sets verifications; null unsets it, and it is not sent.
     *
     * @param \RealtimeRegister\Model\ContactVerification[]|null $verifications Verifications performed for this contact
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
     * The fields disclosed in public registry directories, left out when none are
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
     * @param \RealtimeRegister\Model\DisclosedField[]|null $disclosedFields The fields disclosed in public registry directories, left out when none are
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
     * The names of the registries this contact is linked to
     *
     * @return string[]|null
     */
    public function getRegistries(): ?array
    {
        
        return $this->container['registries'];
        
    }

    /**
     * Sets registries; null unsets it, and it is not sent.
     *
     * @param string[]|null $registries The names of the registries this contact is linked to
     *
     * @return $this
     */
    public function setRegistries(?array $registries): static
    {
        if ($registries === null) {
            // unset: left out of what is sent
            $this->container['registries'] = null;
            return $this;
        }

        $this->container['registries'] = $registries;

        return $this;
    }

    /**
     * _Gateway_: The associated contact objects at registries
     *
     * @return \RealtimeRegister\Model\ContactRegistryAccount[]|null
     */
    public function getRegistryAccounts(): ?array
    {
        
        return $this->container['registryAccounts'];
        
    }

    /**
     * Sets registryAccounts; null unsets it, and it is not sent.
     *
     * @param \RealtimeRegister\Model\ContactRegistryAccount[]|null $registryAccounts _Gateway_: The associated contact objects at registries
     *
     * @return $this
     */
    public function setRegistryAccounts(?array $registryAccounts): static
    {
        if ($registryAccounts === null) {
            // unset: left out of what is sent
            $this->container['registryAccounts'] = null;
            return $this;
        }
        $this->container['registryAccounts'] = $registryAccounts;

        return $this;
    }

    /**
     * Contact registry properties, nested map of registry and the contact properties for that registry, left out when there are none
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
     * @param array<string, mixed>|object|null $properties Contact registry properties, nested map of registry and the contact properties for that registry, left out when there are none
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


