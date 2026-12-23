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
 * A customer account
 */
class Customer implements ModelInterface, JsonSerializable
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
    protected static string $openAPIModelName = 'Customer';

    /**
     * Array of property to type mappings. Used for (de)serialization
     *
     * @var array<string, string>
     */
    protected static array $openAPITypes = [
        'handle' => 'string',
        'organization' => 'string',
        'name' => 'string',
        'gender' => '\RealtimeRegister\Model\Gender',
        'addressLine' => 'string[]',
        'postalCode' => 'string',
        'city' => 'string',
        'state' => 'string',
        'country' => 'string',
        'email' => 'string',
        'voice' => 'string',
        'fax' => 'string',
        'vatNumber' => 'string',
        'coc' => 'string',
        'active' => 'bool',
        'createdDate' => '\DateTime',
        'updatedDate' => '\DateTime',
        'roles' => 'string[]',
        'features' => '\RealtimeRegister\Model\CustomerFeature[]',
        'defaultPrivacyProtectSetting' => '\RealtimeRegister\Model\PrivacyProtectSetting',
        'abuseContact' => 'string',
        'dataProtectionOfficer' => 'string',
        'gdprRepresentative' => 'string',
        'allowInternalTransfer' => 'bool',
        'autoAddClientTransferProhibited' => 'bool',
        'pleskAccount' => 'string',
        'webhookSettings' => '\RealtimeRegister\Model\WebhookSettings',
        'permissions' => 'string[]'
    ];

    /**
     * Array of property to format mappings. Used for (de)serialization
     *
     * @var array<string, string|null>
     */
    protected static array $openAPIFormats = [
        'handle' => null,
        'organization' => null,
        'name' => null,
        'gender' => null,
        'addressLine' => null,
        'postalCode' => null,
        'city' => null,
        'state' => null,
        'country' => null,
        'email' => null,
        'voice' => null,
        'fax' => null,
        'vatNumber' => null,
        'coc' => null,
        'active' => null,
        'createdDate' => 'date-time',
        'updatedDate' => 'date-time',
        'roles' => null,
        'features' => null,
        'defaultPrivacyProtectSetting' => null,
        'abuseContact' => null,
        'dataProtectionOfficer' => null,
        'gdprRepresentative' => null,
        'allowInternalTransfer' => null,
        'autoAddClientTransferProhibited' => null,
        'pleskAccount' => null,
        'webhookSettings' => null,
        'permissions' => null
    ];

    /**
     * Array of nullable properties. Used for (de)serialization
     *
     * @var array<string, bool>
     */
    protected static array $openAPINullables = [
        'handle' => false,
        'organization' => false,
        'name' => false,
        'gender' => false,
        'addressLine' => false,
        'postalCode' => false,
        'city' => false,
        'state' => false,
        'country' => false,
        'email' => false,
        'voice' => false,
        'fax' => false,
        'vatNumber' => false,
        'coc' => false,
        'active' => false,
        'createdDate' => false,
        'updatedDate' => false,
        'roles' => false,
        'features' => false,
        'defaultPrivacyProtectSetting' => false,
        'abuseContact' => false,
        'dataProtectionOfficer' => false,
        'gdprRepresentative' => false,
        'allowInternalTransfer' => false,
        'autoAddClientTransferProhibited' => false,
        'pleskAccount' => false,
        'webhookSettings' => false,
        'permissions' => false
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
        'handle',
        'organization',
        'name',
        'gender',
        'addressLine',
        'postalCode',
        'city',
        'country',
        'email',
        'voice',
        'active',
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
        'handle' => 'handle',
        'organization' => 'organization',
        'name' => 'name',
        'gender' => 'gender',
        'addressLine' => 'addressLine',
        'postalCode' => 'postalCode',
        'city' => 'city',
        'state' => 'state',
        'country' => 'country',
        'email' => 'email',
        'voice' => 'voice',
        'fax' => 'fax',
        'vatNumber' => 'vatNumber',
        'coc' => 'coc',
        'active' => 'active',
        'createdDate' => 'createdDate',
        'updatedDate' => 'updatedDate',
        'roles' => 'roles',
        'features' => 'features',
        'defaultPrivacyProtectSetting' => 'defaultPrivacyProtectSetting',
        'abuseContact' => 'abuseContact',
        'dataProtectionOfficer' => 'dataProtectionOfficer',
        'gdprRepresentative' => 'gdprRepresentative',
        'allowInternalTransfer' => 'allowInternalTransfer',
        'autoAddClientTransferProhibited' => 'autoAddClientTransferProhibited',
        'pleskAccount' => 'pleskAccount',
        'webhookSettings' => 'webhookSettings',
        'permissions' => 'permissions'
    ];

    /**
     * Array of attributes to setter functions (for deserialization of responses)
     *
     * @var array<string, string>
     */
    protected static array $setters = [
        'handle' => 'setHandle',
        'organization' => 'setOrganization',
        'name' => 'setName',
        'gender' => 'setGender',
        'addressLine' => 'setAddressLine',
        'postalCode' => 'setPostalCode',
        'city' => 'setCity',
        'state' => 'setState',
        'country' => 'setCountry',
        'email' => 'setEmail',
        'voice' => 'setVoice',
        'fax' => 'setFax',
        'vatNumber' => 'setVatNumber',
        'coc' => 'setCoc',
        'active' => 'setActive',
        'createdDate' => 'setCreatedDate',
        'updatedDate' => 'setUpdatedDate',
        'roles' => 'setRoles',
        'features' => 'setFeatures',
        'defaultPrivacyProtectSetting' => 'setDefaultPrivacyProtectSetting',
        'abuseContact' => 'setAbuseContact',
        'dataProtectionOfficer' => 'setDataProtectionOfficer',
        'gdprRepresentative' => 'setGdprRepresentative',
        'allowInternalTransfer' => 'setAllowInternalTransfer',
        'autoAddClientTransferProhibited' => 'setAutoAddClientTransferProhibited',
        'pleskAccount' => 'setPleskAccount',
        'webhookSettings' => 'setWebhookSettings',
        'permissions' => 'setPermissions'
    ];

    /**
     * Array of attributes to getter functions (for serialization of requests)
     *
     * @var array<string, string>
     */
    protected static array $getters = [
        'handle' => 'getHandle',
        'organization' => 'getOrganization',
        'name' => 'getName',
        'gender' => 'getGender',
        'addressLine' => 'getAddressLine',
        'postalCode' => 'getPostalCode',
        'city' => 'getCity',
        'state' => 'getState',
        'country' => 'getCountry',
        'email' => 'getEmail',
        'voice' => 'getVoice',
        'fax' => 'getFax',
        'vatNumber' => 'getVatNumber',
        'coc' => 'getCoc',
        'active' => 'getActive',
        'createdDate' => 'getCreatedDate',
        'updatedDate' => 'getUpdatedDate',
        'roles' => 'getRoles',
        'features' => 'getFeatures',
        'defaultPrivacyProtectSetting' => 'getDefaultPrivacyProtectSetting',
        'abuseContact' => 'getAbuseContact',
        'dataProtectionOfficer' => 'getDataProtectionOfficer',
        'gdprRepresentative' => 'getGdprRepresentative',
        'allowInternalTransfer' => 'getAllowInternalTransfer',
        'autoAddClientTransferProhibited' => 'getAutoAddClientTransferProhibited',
        'pleskAccount' => 'getPleskAccount',
        'webhookSettings' => 'getWebhookSettings',
        'permissions' => 'getPermissions'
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
     * Pass what to set by name - `new Customer(handle: ...)` - and leave out what
     * stays unset: a property left unset is not sent, a getter of an unset one returns null
     * (or, for one the api always sends, throws a LogicException). Each value goes through
     * its setter, which checks it.
     *
     * @param string|null $handle The customer handle
     * @param string|null $organization The name of the organization
     * @param string|null $name The name of the person
     * @param \RealtimeRegister\Model\Gender|null $gender The gender of the person
     * @param string[]|null $addressLine The address lines
     * @param string|null $postalCode The postal code
     * @param string|null $city The city
     * @param string|null $state The state or province
     * @param string|null $country The ISO 3166-1 alpha-2 country code
     * @param string|null $email The email address
     * @param string|null $voice The telephone number
     * @param string|null $fax The fax number
     * @param string|null $vatNumber The VAT number
     * @param string|null $coc The chamber of commerce number
     * @param bool|null $active Whether the customer account is active
     * @param \DateTimeInterface|null $createdDate The date the customer was created
     * @param \DateTimeInterface|null $updatedDate The date the customer was last updated
     * @param string[]|null $roles The names of the roles of the customer
     * @param \RealtimeRegister\Model\CustomerFeature[]|null $features The features enabled for the customer
     * @param \RealtimeRegister\Model\PrivacyProtectSetting|null $defaultPrivacyProtectSetting Whether privacy protect is enabled by default on new domains
     * @param string|null $abuseContact The handle of the abuse contact
     * @param string|null $dataProtectionOfficer The handle of the data protection officer
     * @param string|null $gdprRepresentative The handle of the GDPR representative
     * @param bool|null $allowInternalTransfer Whether a domain in this account may be transferred to another registrant within the same account
     * @param bool|null $autoAddClientTransferProhibited Whether the clientTransferProhibited status is added to new registrations and transfers
     * @param string|null $pleskAccount The username or email address of the linked Plesk account
     * @param \RealtimeRegister\Model\WebhookSettings|null $webhookSettings The settings for webhook notifications
     * @param string[]|null $permissions The names of the permissions granted by the roles of the customer
     */
    public function __construct(
        ?string $handle = null,
        ?string $organization = null,
        ?string $name = null,
        ?\RealtimeRegister\Model\Gender $gender = null,
        ?array $addressLine = null,
        ?string $postalCode = null,
        ?string $city = null,
        ?string $state = null,
        ?string $country = null,
        ?string $email = null,
        ?string $voice = null,
        ?string $fax = null,
        ?string $vatNumber = null,
        ?string $coc = null,
        ?bool $active = null,
        ?\DateTimeInterface $createdDate = null,
        ?\DateTimeInterface $updatedDate = null,
        ?array $roles = null,
        ?array $features = null,
        ?\RealtimeRegister\Model\PrivacyProtectSetting $defaultPrivacyProtectSetting = null,
        ?string $abuseContact = null,
        ?string $dataProtectionOfficer = null,
        ?string $gdprRepresentative = null,
        ?bool $allowInternalTransfer = null,
        ?bool $autoAddClientTransferProhibited = null,
        ?string $pleskAccount = null,
        ?\RealtimeRegister\Model\WebhookSettings $webhookSettings = null,
        ?array $permissions = null,
    ) {
        // a property the caller did not set stays unset - never the spec's `default`, which
        // is what the api applies to a property it is not sent; the setter's doc names it
        $this->container['handle'] ??= null;
        $this->container['organization'] ??= null;
        $this->container['name'] ??= null;
        $this->container['gender'] ??= null;
        $this->container['addressLine'] ??= null;
        $this->container['postalCode'] ??= null;
        $this->container['city'] ??= null;
        $this->container['state'] ??= null;
        $this->container['country'] ??= null;
        $this->container['email'] ??= null;
        $this->container['voice'] ??= null;
        $this->container['fax'] ??= null;
        $this->container['vatNumber'] ??= null;
        $this->container['coc'] ??= null;
        $this->container['active'] ??= null;
        $this->container['createdDate'] ??= null;
        $this->container['updatedDate'] ??= null;
        $this->container['roles'] ??= null;
        $this->container['features'] ??= null;
        $this->container['defaultPrivacyProtectSetting'] ??= null;
        $this->container['abuseContact'] ??= null;
        $this->container['dataProtectionOfficer'] ??= null;
        $this->container['gdprRepresentative'] ??= null;
        $this->container['allowInternalTransfer'] ??= null;
        $this->container['autoAddClientTransferProhibited'] ??= null;
        $this->container['pleskAccount'] ??= null;
        $this->container['webhookSettings'] ??= null;
        $this->container['permissions'] ??= null;
        if ($handle !== null) {
            $this->setHandle($handle);
        }
        if ($organization !== null) {
            $this->setOrganization($organization);
        }
        if ($name !== null) {
            $this->setName($name);
        }
        if ($gender !== null) {
            $this->setGender($gender);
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
        if ($vatNumber !== null) {
            $this->setVatNumber($vatNumber);
        }
        if ($coc !== null) {
            $this->setCoc($coc);
        }
        if ($active !== null) {
            $this->setActive($active);
        }
        if ($createdDate !== null) {
            $this->setCreatedDate($createdDate);
        }
        if ($updatedDate !== null) {
            $this->setUpdatedDate($updatedDate);
        }
        if ($roles !== null) {
            $this->setRoles($roles);
        }
        if ($features !== null) {
            $this->setFeatures($features);
        }
        if ($defaultPrivacyProtectSetting !== null) {
            $this->setDefaultPrivacyProtectSetting($defaultPrivacyProtectSetting);
        }
        if ($abuseContact !== null) {
            $this->setAbuseContact($abuseContact);
        }
        if ($dataProtectionOfficer !== null) {
            $this->setDataProtectionOfficer($dataProtectionOfficer);
        }
        if ($gdprRepresentative !== null) {
            $this->setGdprRepresentative($gdprRepresentative);
        }
        if ($allowInternalTransfer !== null) {
            $this->setAllowInternalTransfer($allowInternalTransfer);
        }
        if ($autoAddClientTransferProhibited !== null) {
            $this->setAutoAddClientTransferProhibited($autoAddClientTransferProhibited);
        }
        if ($pleskAccount !== null) {
            $this->setPleskAccount($pleskAccount);
        }
        if ($webhookSettings !== null) {
            $this->setWebhookSettings($webhookSettings);
        }
        if ($permissions !== null) {
            $this->setPermissions($permissions);
        }
    }


    /**
     * The customer handle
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
     * @param string $handle The customer handle
     *
     * @return $this
     */
    public function setHandle(string $handle): static
    {
        if ($handle === null) {
            throw new InvalidArgumentException('handle of ' . static::$openAPIModelName . ' cannot be null');
        }
        if ((mb_strlen($handle) > 40)) {
            throw new InvalidArgumentException('invalid length for $handle of Customer, must be smaller than or equal to 40.');
        }
        if ((mb_strlen($handle) < 3)) {
            throw new InvalidArgumentException('invalid length for $handle of Customer, must be bigger than or equal to 3.');
        }

        $this->container['handle'] = $handle;

        return $this;
    }

    /**
     * The name of the organization
     *
     * @return string
     * @throws \LogicException when the model holds no organization, which only a model built
     *         without it can lack
     */
    public function getOrganization(): string
    {
        
        return $this->container['organization'] ?? throw new \LogicException(sprintf('this %s holds no organization, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets organization.
     *
     * @param string $organization The name of the organization
     *
     * @return $this
     */
    public function setOrganization(string $organization): static
    {
        if ($organization === null) {
            throw new InvalidArgumentException('organization of ' . static::$openAPIModelName . ' cannot be null');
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
     * The gender of the person
     *
     * @return \RealtimeRegister\Model\Gender
     * @throws \LogicException when the model holds no gender, which only a model built
     *         without it can lack
     */
    public function getGender(): \RealtimeRegister\Model\Gender
    {
        
        return $this->container['gender'] ?? throw new \LogicException(sprintf('this %s holds no gender, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets gender.
     *
     * @param \RealtimeRegister\Model\Gender $gender The gender of the person
     *
     * @return $this
     */
    public function setGender(\RealtimeRegister\Model\Gender $gender): static
    {
        if ($gender === null) {
            throw new InvalidArgumentException('gender of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['gender'] = $gender;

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
            throw new InvalidArgumentException('invalid value for $addressLine of Customer, number of items must be less than or equal to 3.');
        }
        if ((count($addressLine) < 1)) {
            throw new InvalidArgumentException('invalid length for $addressLine of Customer, number of items must be greater than or equal to 1.');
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
            throw new InvalidArgumentException('invalid length for $email of Customer, must be smaller than or equal to 255.');
        }
        if ((mb_strlen($email) < 6)) {
            throw new InvalidArgumentException('invalid length for $email of Customer, must be bigger than or equal to 6.');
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
            throw new InvalidArgumentException('invalid length for $voice of Customer, must be smaller than or equal to 17.');
        }
        if ((mb_strlen($voice) < 4)) {
            throw new InvalidArgumentException('invalid length for $voice of Customer, must be bigger than or equal to 4.');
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
            throw new InvalidArgumentException('invalid length for $fax of Customer, must be smaller than or equal to 17.');
        }
        if ((mb_strlen($fax) < 4)) {
            throw new InvalidArgumentException('invalid length for $fax of Customer, must be bigger than or equal to 4.');
        }

        $this->container['fax'] = $fax;

        return $this;
    }

    /**
     * The VAT number
     *
     * @return string|null
     */
    public function getVatNumber(): ?string
    {
        
        return $this->container['vatNumber'];
        
    }

    /**
     * Sets vatNumber; null unsets it, and it is not sent.
     *
     * @param string|null $vatNumber The VAT number
     *
     * @return $this
     */
    public function setVatNumber(?string $vatNumber): static
    {
        if ($vatNumber === null) {
            // unset: left out of what is sent
            $this->container['vatNumber'] = null;
            return $this;
        }
        $this->container['vatNumber'] = $vatNumber;

        return $this;
    }

    /**
     * The chamber of commerce number
     *
     * @return string|null
     */
    public function getCoc(): ?string
    {
        
        return $this->container['coc'];
        
    }

    /**
     * Sets coc; null unsets it, and it is not sent.
     *
     * @param string|null $coc The chamber of commerce number
     *
     * @return $this
     */
    public function setCoc(?string $coc): static
    {
        if ($coc === null) {
            // unset: left out of what is sent
            $this->container['coc'] = null;
            return $this;
        }
        $this->container['coc'] = $coc;

        return $this;
    }

    /**
     * Whether the customer account is active
     *
     * @return bool
     * @throws \LogicException when the model holds no active, which only a model built
     *         without it can lack
     */
    public function getActive(): bool
    {
        
        return $this->container['active'] ?? throw new \LogicException(sprintf('this %s holds no active, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets active.
     *
     * @param bool $active Whether the customer account is active
     *
     * @return $this
     */
    public function setActive(bool $active): static
    {
        if ($active === null) {
            throw new InvalidArgumentException('active of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['active'] = $active;

        return $this;
    }

    /**
     * The date the customer was created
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
     * @param \DateTimeInterface $createdDate The date the customer was created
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
     * The date the customer was last updated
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
     * @param \DateTimeInterface|null $updatedDate The date the customer was last updated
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
     * The names of the roles of the customer
     *
     * @return string[]|null
     */
    public function getRoles(): ?array
    {
        
        return $this->container['roles'];
        
    }

    /**
     * Sets roles; null unsets it, and it is not sent.
     *
     * @param string[]|null $roles The names of the roles of the customer
     *
     * @return $this
     */
    public function setRoles(?array $roles): static
    {
        if ($roles === null) {
            // unset: left out of what is sent
            $this->container['roles'] = null;
            return $this;
        }
        $this->container['roles'] = $roles;

        return $this;
    }

    /**
     * The features enabled for the customer
     *
     * @return \RealtimeRegister\Model\CustomerFeature[]|null
     */
    public function getFeatures(): ?array
    {
        
        return $this->container['features'];
        
    }

    /**
     * Sets features; null unsets it, and it is not sent.
     *
     * @param \RealtimeRegister\Model\CustomerFeature[]|null $features The features enabled for the customer
     *
     * @return $this
     */
    public function setFeatures(?array $features): static
    {
        if ($features === null) {
            // unset: left out of what is sent
            $this->container['features'] = null;
            return $this;
        }

        $this->container['features'] = $features;

        return $this;
    }

    /**
     * Whether privacy protect is enabled by default on new domains
     *
     * @return \RealtimeRegister\Model\PrivacyProtectSetting|null
     */
    public function getDefaultPrivacyProtectSetting(): ?\RealtimeRegister\Model\PrivacyProtectSetting
    {
        
        return $this->container['defaultPrivacyProtectSetting'];
        
    }

    /**
     * Sets defaultPrivacyProtectSetting; null unsets it, and it is not sent.
     *
     * @param \RealtimeRegister\Model\PrivacyProtectSetting|null $defaultPrivacyProtectSetting Whether privacy protect is enabled by default on new domains
     *
     * @return $this
     */
    public function setDefaultPrivacyProtectSetting(?\RealtimeRegister\Model\PrivacyProtectSetting $defaultPrivacyProtectSetting): static
    {
        if ($defaultPrivacyProtectSetting === null) {
            // unset: left out of what is sent
            $this->container['defaultPrivacyProtectSetting'] = null;
            return $this;
        }
        $this->container['defaultPrivacyProtectSetting'] = $defaultPrivacyProtectSetting;

        return $this;
    }

    /**
     * The handle of the abuse contact
     *
     * @return string|null
     */
    public function getAbuseContact(): ?string
    {
        
        return $this->container['abuseContact'];
        
    }

    /**
     * Sets abuseContact; null unsets it, and it is not sent.
     *
     * @param string|null $abuseContact The handle of the abuse contact
     *
     * @return $this
     */
    public function setAbuseContact(?string $abuseContact): static
    {
        if ($abuseContact === null) {
            // unset: left out of what is sent
            $this->container['abuseContact'] = null;
            return $this;
        }
        if ((mb_strlen($abuseContact) > 40)) {
            throw new InvalidArgumentException('invalid length for $abuseContact of Customer, must be smaller than or equal to 40.');
        }
        if ((mb_strlen($abuseContact) < 3)) {
            throw new InvalidArgumentException('invalid length for $abuseContact of Customer, must be bigger than or equal to 3.');
        }

        $this->container['abuseContact'] = $abuseContact;

        return $this;
    }

    /**
     * The handle of the data protection officer
     *
     * @return string|null
     */
    public function getDataProtectionOfficer(): ?string
    {
        
        return $this->container['dataProtectionOfficer'];
        
    }

    /**
     * Sets dataProtectionOfficer; null unsets it, and it is not sent.
     *
     * @param string|null $dataProtectionOfficer The handle of the data protection officer
     *
     * @return $this
     */
    public function setDataProtectionOfficer(?string $dataProtectionOfficer): static
    {
        if ($dataProtectionOfficer === null) {
            // unset: left out of what is sent
            $this->container['dataProtectionOfficer'] = null;
            return $this;
        }
        if ((mb_strlen($dataProtectionOfficer) > 40)) {
            throw new InvalidArgumentException('invalid length for $dataProtectionOfficer of Customer, must be smaller than or equal to 40.');
        }
        if ((mb_strlen($dataProtectionOfficer) < 3)) {
            throw new InvalidArgumentException('invalid length for $dataProtectionOfficer of Customer, must be bigger than or equal to 3.');
        }

        $this->container['dataProtectionOfficer'] = $dataProtectionOfficer;

        return $this;
    }

    /**
     * The handle of the GDPR representative
     *
     * @return string|null
     */
    public function getGdprRepresentative(): ?string
    {
        
        return $this->container['gdprRepresentative'];
        
    }

    /**
     * Sets gdprRepresentative; null unsets it, and it is not sent.
     *
     * @param string|null $gdprRepresentative The handle of the GDPR representative
     *
     * @return $this
     */
    public function setGdprRepresentative(?string $gdprRepresentative): static
    {
        if ($gdprRepresentative === null) {
            // unset: left out of what is sent
            $this->container['gdprRepresentative'] = null;
            return $this;
        }
        if ((mb_strlen($gdprRepresentative) > 40)) {
            throw new InvalidArgumentException('invalid length for $gdprRepresentative of Customer, must be smaller than or equal to 40.');
        }
        if ((mb_strlen($gdprRepresentative) < 3)) {
            throw new InvalidArgumentException('invalid length for $gdprRepresentative of Customer, must be bigger than or equal to 3.');
        }

        $this->container['gdprRepresentative'] = $gdprRepresentative;

        return $this;
    }

    /**
     * Whether a domain in this account may be transferred to another registrant within the same account
     *
     * @return bool|null
     */
    public function getAllowInternalTransfer(): ?bool
    {
        
        return $this->container['allowInternalTransfer'];
        
    }

    /**
     * Sets allowInternalTransfer; null unsets it, and it is not sent.
     *
     * @param bool|null $allowInternalTransfer Whether a domain in this account may be transferred to another registrant within the same account
     *
     * @return $this
     */
    public function setAllowInternalTransfer(?bool $allowInternalTransfer): static
    {
        if ($allowInternalTransfer === null) {
            // unset: left out of what is sent
            $this->container['allowInternalTransfer'] = null;
            return $this;
        }
        $this->container['allowInternalTransfer'] = $allowInternalTransfer;

        return $this;
    }

    /**
     * Whether the clientTransferProhibited status is added to new registrations and transfers
     *
     * @return bool|null
     */
    public function getAutoAddClientTransferProhibited(): ?bool
    {
        
        return $this->container['autoAddClientTransferProhibited'];
        
    }

    /**
     * Sets autoAddClientTransferProhibited; null unsets it, and it is not sent.
     *
     * @param bool|null $autoAddClientTransferProhibited Whether the clientTransferProhibited status is added to new registrations and transfers
     *
     * @return $this
     */
    public function setAutoAddClientTransferProhibited(?bool $autoAddClientTransferProhibited): static
    {
        if ($autoAddClientTransferProhibited === null) {
            // unset: left out of what is sent
            $this->container['autoAddClientTransferProhibited'] = null;
            return $this;
        }
        $this->container['autoAddClientTransferProhibited'] = $autoAddClientTransferProhibited;

        return $this;
    }

    /**
     * The username or email address of the linked Plesk account
     *
     * @return string|null
     */
    public function getPleskAccount(): ?string
    {
        
        return $this->container['pleskAccount'];
        
    }

    /**
     * Sets pleskAccount; null unsets it, and it is not sent.
     *
     * @param string|null $pleskAccount The username or email address of the linked Plesk account
     *
     * @return $this
     */
    public function setPleskAccount(?string $pleskAccount): static
    {
        if ($pleskAccount === null) {
            // unset: left out of what is sent
            $this->container['pleskAccount'] = null;
            return $this;
        }
        $this->container['pleskAccount'] = $pleskAccount;

        return $this;
    }

    /**
     * The settings for webhook notifications
     *
     * @return \RealtimeRegister\Model\WebhookSettings|null
     */
    public function getWebhookSettings(): ?\RealtimeRegister\Model\WebhookSettings
    {
        
        return $this->container['webhookSettings'];
        
    }

    /**
     * Sets webhookSettings; null unsets it, and it is not sent.
     *
     * @param \RealtimeRegister\Model\WebhookSettings|null $webhookSettings The settings for webhook notifications
     *
     * @return $this
     */
    public function setWebhookSettings(?\RealtimeRegister\Model\WebhookSettings $webhookSettings): static
    {
        if ($webhookSettings === null) {
            // unset: left out of what is sent
            $this->container['webhookSettings'] = null;
            return $this;
        }
        $this->container['webhookSettings'] = $webhookSettings;

        return $this;
    }

    /**
     * The names of the permissions granted by the roles of the customer
     *
     * @return string[]|null
     */
    public function getPermissions(): ?array
    {
        
        return $this->container['permissions'];
        
    }

    /**
     * Sets permissions; null unsets it, and it is not sent.
     *
     * @param string[]|null $permissions The names of the permissions granted by the roles of the customer
     *
     * @return $this
     */
    public function setPermissions(?array $permissions): static
    {
        if ($permissions === null) {
            // unset: left out of what is sent
            $this->container['permissions'] = null;
            return $this;
        }

        $this->container['permissions'] = $permissions;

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


