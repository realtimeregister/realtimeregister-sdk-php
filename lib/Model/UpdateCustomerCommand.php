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
 * The command of a customer update process.
 */
class UpdateCustomerCommand implements ModelInterface, JsonSerializable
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
    protected static string $openAPIModelName = 'UpdateCustomerCommand';

    /**
     * Array of property to type mappings. Used for (de)serialization
     *
     * @var array<string, string>
     */
    protected static array $openAPITypes = [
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
        'roles' => 'string[]',
        'coc' => 'string',
        'features' => '\RealtimeRegister\Model\CustomerFeature[]',
        'properties' => 'array<string,string>',
        'sendErrpNotifications' => 'bool',
        'defaultPrivacyProtectSetting' => '\RealtimeRegister\Model\PrivacyProtectSetting',
        'abuseContact' => 'string',
        'dataProtectionOfficer' => 'string',
        'gdprRepresentative' => 'string',
        'concurrencyLimit' => 'int',
        'allowInternalTransfer' => 'bool',
        'autoAddClientTransferProhibited' => 'bool',
        'pleskAccount' => 'string',
        'webhookSettings' => '\RealtimeRegister\Model\WebhookSettings'
    ];

    /**
     * Array of property to format mappings. Used for (de)serialization
     *
     * @var array<string, string|null>
     */
    protected static array $openAPIFormats = [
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
        'roles' => null,
        'coc' => null,
        'features' => null,
        'properties' => null,
        'sendErrpNotifications' => null,
        'defaultPrivacyProtectSetting' => null,
        'abuseContact' => null,
        'dataProtectionOfficer' => null,
        'gdprRepresentative' => null,
        'concurrencyLimit' => 'int32',
        'allowInternalTransfer' => null,
        'autoAddClientTransferProhibited' => null,
        'pleskAccount' => null,
        'webhookSettings' => null
    ];

    /**
     * Array of nullable properties. Used for (de)serialization
     *
     * @var array<string, bool>
     */
    protected static array $openAPINullables = [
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
        'roles' => false,
        'coc' => false,
        'features' => false,
        'properties' => false,
        'sendErrpNotifications' => false,
        'defaultPrivacyProtectSetting' => false,
        'abuseContact' => false,
        'dataProtectionOfficer' => false,
        'gdprRepresentative' => false,
        'concurrencyLimit' => false,
        'allowInternalTransfer' => false,
        'autoAddClientTransferProhibited' => false,
        'pleskAccount' => false,
        'webhookSettings' => false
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
        'roles' => 'roles',
        'coc' => 'coc',
        'features' => 'features',
        'properties' => 'properties',
        'sendErrpNotifications' => 'sendErrpNotifications',
        'defaultPrivacyProtectSetting' => 'defaultPrivacyProtectSetting',
        'abuseContact' => 'abuseContact',
        'dataProtectionOfficer' => 'dataProtectionOfficer',
        'gdprRepresentative' => 'gdprRepresentative',
        'concurrencyLimit' => 'concurrencyLimit',
        'allowInternalTransfer' => 'allowInternalTransfer',
        'autoAddClientTransferProhibited' => 'autoAddClientTransferProhibited',
        'pleskAccount' => 'pleskAccount',
        'webhookSettings' => 'webhookSettings'
    ];

    /**
     * Array of attributes to setter functions (for deserialization of responses)
     *
     * @var array<string, string>
     */
    protected static array $setters = [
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
        'roles' => 'setRoles',
        'coc' => 'setCoc',
        'features' => 'setFeatures',
        'properties' => 'setProperties',
        'sendErrpNotifications' => 'setSendErrpNotifications',
        'defaultPrivacyProtectSetting' => 'setDefaultPrivacyProtectSetting',
        'abuseContact' => 'setAbuseContact',
        'dataProtectionOfficer' => 'setDataProtectionOfficer',
        'gdprRepresentative' => 'setGdprRepresentative',
        'concurrencyLimit' => 'setConcurrencyLimit',
        'allowInternalTransfer' => 'setAllowInternalTransfer',
        'autoAddClientTransferProhibited' => 'setAutoAddClientTransferProhibited',
        'pleskAccount' => 'setPleskAccount',
        'webhookSettings' => 'setWebhookSettings'
    ];

    /**
     * Array of attributes to getter functions (for serialization of requests)
     *
     * @var array<string, string>
     */
    protected static array $getters = [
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
        'roles' => 'getRoles',
        'coc' => 'getCoc',
        'features' => 'getFeatures',
        'properties' => 'getProperties',
        'sendErrpNotifications' => 'getSendErrpNotifications',
        'defaultPrivacyProtectSetting' => 'getDefaultPrivacyProtectSetting',
        'abuseContact' => 'getAbuseContact',
        'dataProtectionOfficer' => 'getDataProtectionOfficer',
        'gdprRepresentative' => 'getGdprRepresentative',
        'concurrencyLimit' => 'getConcurrencyLimit',
        'allowInternalTransfer' => 'getAllowInternalTransfer',
        'autoAddClientTransferProhibited' => 'getAutoAddClientTransferProhibited',
        'pleskAccount' => 'getPleskAccount',
        'webhookSettings' => 'getWebhookSettings'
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
     * Pass what to set by name - `new UpdateCustomerCommand(organization: ...)` - and leave out what
     * stays unset: a property left unset is not sent, a getter of an unset one returns null
     * (or, for one the api always sends, throws a LogicException). Each value goes through
     * its setter, which checks it.
     *
     * @param string|null $organization
     * @param string|null $name
     * @param \RealtimeRegister\Model\Gender|null $gender
     * @param string[]|null $addressLine
     * @param string|null $postalCode
     * @param string|null $city
     * @param string|null $state
     * @param string|null $country
     * @param string|null $email
     * @param string|null $voice
     * @param string|null $fax
     * @param string|null $vatNumber
     * @param string[]|null $roles
     * @param string|null $coc
     * @param \RealtimeRegister\Model\CustomerFeature[]|null $features
     * @param array<string, mixed>|object|null $properties
     * @param bool|null $sendErrpNotifications
     * @param \RealtimeRegister\Model\PrivacyProtectSetting|null $defaultPrivacyProtectSetting
     * @param string|null $abuseContact
     * @param string|null $dataProtectionOfficer
     * @param string|null $gdprRepresentative
     * @param int|null $concurrencyLimit
     * @param bool|null $allowInternalTransfer
     * @param bool|null $autoAddClientTransferProhibited
     * @param string|null $pleskAccount
     * @param \RealtimeRegister\Model\WebhookSettings|null $webhookSettings
     */
    public function __construct(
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
        ?array $roles = null,
        ?string $coc = null,
        ?array $features = null,
        array|object|null $properties = null,
        ?bool $sendErrpNotifications = null,
        ?\RealtimeRegister\Model\PrivacyProtectSetting $defaultPrivacyProtectSetting = null,
        ?string $abuseContact = null,
        ?string $dataProtectionOfficer = null,
        ?string $gdprRepresentative = null,
        ?int $concurrencyLimit = null,
        ?bool $allowInternalTransfer = null,
        ?bool $autoAddClientTransferProhibited = null,
        ?string $pleskAccount = null,
        ?\RealtimeRegister\Model\WebhookSettings $webhookSettings = null,
    ) {
        // a property the caller did not set stays unset - never the spec's `default`, which
        // is what the api applies to a property it is not sent; the setter's doc names it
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
        $this->container['roles'] ??= null;
        $this->container['coc'] ??= null;
        $this->container['features'] ??= null;
        $this->container['properties'] ??= null;
        $this->container['sendErrpNotifications'] ??= null;
        $this->container['defaultPrivacyProtectSetting'] ??= null;
        $this->container['abuseContact'] ??= null;
        $this->container['dataProtectionOfficer'] ??= null;
        $this->container['gdprRepresentative'] ??= null;
        $this->container['concurrencyLimit'] ??= null;
        $this->container['allowInternalTransfer'] ??= null;
        $this->container['autoAddClientTransferProhibited'] ??= null;
        $this->container['pleskAccount'] ??= null;
        $this->container['webhookSettings'] ??= null;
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
        if ($roles !== null) {
            $this->setRoles($roles);
        }
        if ($coc !== null) {
            $this->setCoc($coc);
        }
        if ($features !== null) {
            $this->setFeatures($features);
        }
        if ($properties !== null) {
            $this->setProperties($properties);
        }
        if ($sendErrpNotifications !== null) {
            $this->setSendErrpNotifications($sendErrpNotifications);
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
        if ($concurrencyLimit !== null) {
            $this->setConcurrencyLimit($concurrencyLimit);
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
    }


    /**
     * @return string|null
     */
    public function getOrganization(): ?string
    {
        
        return $this->container['organization'];
        
    }

    /**
     * Sets organization; null unsets it, and it is not sent.
     *
     * @param string|null $organization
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
     * @return string|null
     */
    public function getName(): ?string
    {
        
        return $this->container['name'];
        
    }

    /**
     * Sets name; null unsets it, and it is not sent.
     *
     * @param string|null $name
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
     * @return \RealtimeRegister\Model\Gender|null
     */
    public function getGender(): ?\RealtimeRegister\Model\Gender
    {
        
        return $this->container['gender'];
        
    }

    /**
     * Sets gender; null unsets it, and it is not sent.
     *
     * @param \RealtimeRegister\Model\Gender|null $gender
     *
     * @return $this
     */
    public function setGender(?\RealtimeRegister\Model\Gender $gender): static
    {
        if ($gender === null) {
            // unset: left out of what is sent
            $this->container['gender'] = null;
            return $this;
        }
        $this->container['gender'] = $gender;

        return $this;
    }

    /**
     * @return string[]|null
     */
    public function getAddressLine(): ?array
    {
        
        return $this->container['addressLine'];
        
    }

    /**
     * Sets addressLine; null unsets it, and it is not sent.
     *
     * @param string[]|null $addressLine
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
            throw new InvalidArgumentException('invalid value for $addressLine of UpdateCustomerCommand, number of items must be less than or equal to 3.');
        }
        if ((count($addressLine) < 1)) {
            throw new InvalidArgumentException('invalid length for $addressLine of UpdateCustomerCommand, number of items must be greater than or equal to 1.');
        }
        $this->container['addressLine'] = $addressLine;

        return $this;
    }

    /**
     * @return string|null
     */
    public function getPostalCode(): ?string
    {
        
        return $this->container['postalCode'];
        
    }

    /**
     * Sets postalCode; null unsets it, and it is not sent.
     *
     * @param string|null $postalCode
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
     * @return string|null
     */
    public function getCity(): ?string
    {
        
        return $this->container['city'];
        
    }

    /**
     * Sets city; null unsets it, and it is not sent.
     *
     * @param string|null $city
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
     * @return string|null
     */
    public function getState(): ?string
    {
        
        return $this->container['state'];
        
    }

    /**
     * Sets state; null unsets it, and it is not sent.
     *
     * @param string|null $state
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
     * @return string|null
     */
    public function getCountry(): ?string
    {
        
        return $this->container['country'];
        
    }

    /**
     * Sets country; null unsets it, and it is not sent.
     *
     * @param string|null $country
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
     * @return string|null
     */
    public function getEmail(): ?string
    {
        
        return $this->container['email'];
        
    }

    /**
     * Sets email; null unsets it, and it is not sent.
     *
     * @param string|null $email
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
            throw new InvalidArgumentException('invalid length for $email of UpdateCustomerCommand, must be smaller than or equal to 255.');
        }
        if ((mb_strlen($email) < 6)) {
            throw new InvalidArgumentException('invalid length for $email of UpdateCustomerCommand, must be bigger than or equal to 6.');
        }

        $this->container['email'] = $email;

        return $this;
    }

    /**
     * @return string|null
     */
    public function getVoice(): ?string
    {
        
        return $this->container['voice'];
        
    }

    /**
     * Sets voice; null unsets it, and it is not sent.
     *
     * @param string|null $voice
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
            throw new InvalidArgumentException('invalid length for $voice of UpdateCustomerCommand, must be smaller than or equal to 17.');
        }
        if ((mb_strlen($voice) < 4)) {
            throw new InvalidArgumentException('invalid length for $voice of UpdateCustomerCommand, must be bigger than or equal to 4.');
        }

        $this->container['voice'] = $voice;

        return $this;
    }

    /**
     * @return string|null
     */
    public function getFax(): ?string
    {
        
        return $this->container['fax'];
        
    }

    /**
     * Sets fax; null unsets it, and it is not sent.
     *
     * @param string|null $fax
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
            throw new InvalidArgumentException('invalid length for $fax of UpdateCustomerCommand, must be smaller than or equal to 17.');
        }

        $this->container['fax'] = $fax;

        return $this;
    }

    /**
     * @return string|null
     */
    public function getVatNumber(): ?string
    {
        
        return $this->container['vatNumber'];
        
    }

    /**
     * Sets vatNumber; null unsets it, and it is not sent.
     *
     * @param string|null $vatNumber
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
     * @return string[]|null
     */
    public function getRoles(): ?array
    {
        
        return $this->container['roles'];
        
    }

    /**
     * Sets roles; null unsets it, and it is not sent.
     *
     * @param string[]|null $roles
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
     * @return string|null
     */
    public function getCoc(): ?string
    {
        
        return $this->container['coc'];
        
    }

    /**
     * Sets coc; null unsets it, and it is not sent.
     *
     * @param string|null $coc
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
     * @return \RealtimeRegister\Model\CustomerFeature[]|null
     */
    public function getFeatures(): ?array
    {
        
        return $this->container['features'];
        
    }

    /**
     * Sets features; null unsets it, and it is not sent.
     *
     * @param \RealtimeRegister\Model\CustomerFeature[]|null $features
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
     * @return array<string, mixed>|object|null
     */
    public function getProperties(): array|object|null
    {
        
        return $this->container['properties'];
        
    }

    /**
     * Sets properties; null unsets it, and it is not sent.
     *
     * @param array<string, mixed>|object|null $properties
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
     * @return bool|null
     */
    public function getSendErrpNotifications(): ?bool
    {
        
        return $this->container['sendErrpNotifications'];
        
    }

    /**
     * Sets sendErrpNotifications; null unsets it, and it is not sent.
     *
     * @param bool|null $sendErrpNotifications
     *
     * @return $this
     */
    public function setSendErrpNotifications(?bool $sendErrpNotifications): static
    {
        if ($sendErrpNotifications === null) {
            // unset: left out of what is sent
            $this->container['sendErrpNotifications'] = null;
            return $this;
        }
        $this->container['sendErrpNotifications'] = $sendErrpNotifications;

        return $this;
    }

    /**
     * @return \RealtimeRegister\Model\PrivacyProtectSetting|null
     */
    public function getDefaultPrivacyProtectSetting(): ?\RealtimeRegister\Model\PrivacyProtectSetting
    {
        
        return $this->container['defaultPrivacyProtectSetting'];
        
    }

    /**
     * Sets defaultPrivacyProtectSetting; null unsets it, and it is not sent.
     *
     * @param \RealtimeRegister\Model\PrivacyProtectSetting|null $defaultPrivacyProtectSetting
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
     * @return string|null
     */
    public function getAbuseContact(): ?string
    {
        
        return $this->container['abuseContact'];
        
    }

    /**
     * Sets abuseContact; null unsets it, and it is not sent.
     *
     * @param string|null $abuseContact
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
            throw new InvalidArgumentException('invalid length for $abuseContact of UpdateCustomerCommand, must be smaller than or equal to 40.');
        }

        $this->container['abuseContact'] = $abuseContact;

        return $this;
    }

    /**
     * @return string|null
     */
    public function getDataProtectionOfficer(): ?string
    {
        
        return $this->container['dataProtectionOfficer'];
        
    }

    /**
     * Sets dataProtectionOfficer; null unsets it, and it is not sent.
     *
     * @param string|null $dataProtectionOfficer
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
            throw new InvalidArgumentException('invalid length for $dataProtectionOfficer of UpdateCustomerCommand, must be smaller than or equal to 40.');
        }

        $this->container['dataProtectionOfficer'] = $dataProtectionOfficer;

        return $this;
    }

    /**
     * @return string|null
     */
    public function getGdprRepresentative(): ?string
    {
        
        return $this->container['gdprRepresentative'];
        
    }

    /**
     * Sets gdprRepresentative; null unsets it, and it is not sent.
     *
     * @param string|null $gdprRepresentative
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
            throw new InvalidArgumentException('invalid length for $gdprRepresentative of UpdateCustomerCommand, must be smaller than or equal to 40.');
        }

        $this->container['gdprRepresentative'] = $gdprRepresentative;

        return $this;
    }

    /**
     * @return int|null
     */
    public function getConcurrencyLimit(): ?int
    {
        
        return $this->container['concurrencyLimit'];
        
    }

    /**
     * Sets concurrencyLimit; null unsets it, and it is not sent.
     *
     * @param int|null $concurrencyLimit
     *
     * @return $this
     */
    public function setConcurrencyLimit(?int $concurrencyLimit): static
    {
        if ($concurrencyLimit === null) {
            // unset: left out of what is sent
            $this->container['concurrencyLimit'] = null;
            return $this;
        }
        if (($concurrencyLimit < 1)) {
            throw new InvalidArgumentException('invalid value for $concurrencyLimit of UpdateCustomerCommand, must be bigger than or equal to 1.');
        }

        $this->container['concurrencyLimit'] = $concurrencyLimit;

        return $this;
    }

    /**
     * @return bool|null
     */
    public function getAllowInternalTransfer(): ?bool
    {
        
        return $this->container['allowInternalTransfer'];
        
    }

    /**
     * Sets allowInternalTransfer; null unsets it, and it is not sent.
     *
     * @param bool|null $allowInternalTransfer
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
     * @return bool|null
     */
    public function getAutoAddClientTransferProhibited(): ?bool
    {
        
        return $this->container['autoAddClientTransferProhibited'];
        
    }

    /**
     * Sets autoAddClientTransferProhibited; null unsets it, and it is not sent.
     *
     * @param bool|null $autoAddClientTransferProhibited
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
     * @return string|null
     */
    public function getPleskAccount(): ?string
    {
        
        return $this->container['pleskAccount'];
        
    }

    /**
     * Sets pleskAccount; null unsets it, and it is not sent.
     *
     * @param string|null $pleskAccount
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
     * @return \RealtimeRegister\Model\WebhookSettings|null
     */
    public function getWebhookSettings(): ?\RealtimeRegister\Model\WebhookSettings
    {
        
        return $this->container['webhookSettings'];
        
    }

    /**
     * Sets webhookSettings; null unsets it, and it is not sent.
     *
     * @param \RealtimeRegister\Model\WebhookSettings|null $webhookSettings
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


