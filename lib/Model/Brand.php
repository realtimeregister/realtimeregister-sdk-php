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
 * A brand
 */
class Brand implements ModelInterface, JsonSerializable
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
    protected static string $openAPIModelName = 'Brand';

    /**
     * Array of property to type mappings. Used for (de)serialization
     *
     * @var array<string, string>
     */
    protected static array $openAPITypes = [
        'customer' => 'string',
        'handle' => 'string',
        'organization' => 'string',
        'addressLine' => 'string[]',
        'postalCode' => 'string',
        'city' => 'string',
        'state' => 'string',
        'country' => 'string',
        'email' => 'string',
        'contactEmail' => 'string',
        'replyToEmail' => 'string',
        'contactUrl' => 'string',
        'url' => 'string',
        'voice' => 'string',
        'fax' => 'string',
        'privacyContact' => 'string',
        'createdDate' => '\DateTime',
        'updatedDate' => '\DateTime',
        'locale' => 'string',
        'abuseContact' => 'string',
        'hideOptionalTerms' => 'bool',
        'spfInvalidSince' => '\DateTime',
        'dkimInvalidSince' => '\DateTime',
        'missingMailRecordSince' => '\DateTime',
        'dkimSelector' => 'string'
    ];

    /**
     * Array of property to format mappings. Used for (de)serialization
     *
     * @var array<string, string|null>
     */
    protected static array $openAPIFormats = [
        'customer' => null,
        'handle' => null,
        'organization' => null,
        'addressLine' => null,
        'postalCode' => null,
        'city' => null,
        'state' => null,
        'country' => null,
        'email' => null,
        'contactEmail' => null,
        'replyToEmail' => null,
        'contactUrl' => null,
        'url' => null,
        'voice' => null,
        'fax' => null,
        'privacyContact' => null,
        'createdDate' => 'date-time',
        'updatedDate' => 'date-time',
        'locale' => null,
        'abuseContact' => null,
        'hideOptionalTerms' => null,
        'spfInvalidSince' => 'date-time',
        'dkimInvalidSince' => 'date-time',
        'missingMailRecordSince' => 'date-time',
        'dkimSelector' => null
    ];

    /**
     * Array of nullable properties. Used for (de)serialization
     *
     * @var array<string, bool>
     */
    protected static array $openAPINullables = [
        'customer' => false,
        'handle' => false,
        'organization' => false,
        'addressLine' => false,
        'postalCode' => false,
        'city' => false,
        'state' => false,
        'country' => false,
        'email' => false,
        'contactEmail' => false,
        'replyToEmail' => false,
        'contactUrl' => false,
        'url' => false,
        'voice' => false,
        'fax' => false,
        'privacyContact' => false,
        'createdDate' => false,
        'updatedDate' => false,
        'locale' => false,
        'abuseContact' => false,
        'hideOptionalTerms' => false,
        'spfInvalidSince' => false,
        'dkimInvalidSince' => false,
        'missingMailRecordSince' => false,
        'dkimSelector' => false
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
        'handle',
        'organization',
        'addressLine',
        'postalCode',
        'city',
        'country',
        'email',
        'voice',
        'createdDate',
        'locale',
        'hideOptionalTerms',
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
        'handle' => 'handle',
        'organization' => 'organization',
        'addressLine' => 'addressLine',
        'postalCode' => 'postalCode',
        'city' => 'city',
        'state' => 'state',
        'country' => 'country',
        'email' => 'email',
        'contactEmail' => 'contactEmail',
        'replyToEmail' => 'replyToEmail',
        'contactUrl' => 'contactUrl',
        'url' => 'url',
        'voice' => 'voice',
        'fax' => 'fax',
        'privacyContact' => 'privacyContact',
        'createdDate' => 'createdDate',
        'updatedDate' => 'updatedDate',
        'locale' => 'locale',
        'abuseContact' => 'abuseContact',
        'hideOptionalTerms' => 'hideOptionalTerms',
        'spfInvalidSince' => 'spfInvalidSince',
        'dkimInvalidSince' => 'dkimInvalidSince',
        'missingMailRecordSince' => 'missingMailRecordSince',
        'dkimSelector' => 'dkimSelector'
    ];

    /**
     * Array of attributes to setter functions (for deserialization of responses)
     *
     * @var array<string, string>
     */
    protected static array $setters = [
        'customer' => 'setCustomer',
        'handle' => 'setHandle',
        'organization' => 'setOrganization',
        'addressLine' => 'setAddressLine',
        'postalCode' => 'setPostalCode',
        'city' => 'setCity',
        'state' => 'setState',
        'country' => 'setCountry',
        'email' => 'setEmail',
        'contactEmail' => 'setContactEmail',
        'replyToEmail' => 'setReplyToEmail',
        'contactUrl' => 'setContactUrl',
        'url' => 'setUrl',
        'voice' => 'setVoice',
        'fax' => 'setFax',
        'privacyContact' => 'setPrivacyContact',
        'createdDate' => 'setCreatedDate',
        'updatedDate' => 'setUpdatedDate',
        'locale' => 'setLocale',
        'abuseContact' => 'setAbuseContact',
        'hideOptionalTerms' => 'setHideOptionalTerms',
        'spfInvalidSince' => 'setSpfInvalidSince',
        'dkimInvalidSince' => 'setDkimInvalidSince',
        'missingMailRecordSince' => 'setMissingMailRecordSince',
        'dkimSelector' => 'setDkimSelector'
    ];

    /**
     * Array of attributes to getter functions (for serialization of requests)
     *
     * @var array<string, string>
     */
    protected static array $getters = [
        'customer' => 'getCustomer',
        'handle' => 'getHandle',
        'organization' => 'getOrganization',
        'addressLine' => 'getAddressLine',
        'postalCode' => 'getPostalCode',
        'city' => 'getCity',
        'state' => 'getState',
        'country' => 'getCountry',
        'email' => 'getEmail',
        'contactEmail' => 'getContactEmail',
        'replyToEmail' => 'getReplyToEmail',
        'contactUrl' => 'getContactUrl',
        'url' => 'getUrl',
        'voice' => 'getVoice',
        'fax' => 'getFax',
        'privacyContact' => 'getPrivacyContact',
        'createdDate' => 'getCreatedDate',
        'updatedDate' => 'getUpdatedDate',
        'locale' => 'getLocale',
        'abuseContact' => 'getAbuseContact',
        'hideOptionalTerms' => 'getHideOptionalTerms',
        'spfInvalidSince' => 'getSpfInvalidSince',
        'dkimInvalidSince' => 'getDkimInvalidSince',
        'missingMailRecordSince' => 'getMissingMailRecordSince',
        'dkimSelector' => 'getDkimSelector'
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
     * Pass what to set by name - `new Brand(customer: ...)` - and leave out what
     * stays unset: a property left unset is not sent, a getter of an unset one returns null
     * (or, for one the api always sends, throws a LogicException). Each value goes through
     * its setter, which checks it.
     *
     * @param string|null $customer The customer handle
     * @param string|null $handle The brand handle
     * @param string|null $organization The name of the organization
     * @param string[]|null $addressLine The address lines
     * @param string|null $postalCode The postal code
     * @param string|null $city The city
     * @param string|null $state The state or province
     * @param string|null $country The ISO 3166-1 alpha-2 country code
     * @param string|null $email The email address of the brand
     * @param string|null $contactEmail The contact email address shown to end users
     * @param string|null $replyToEmail The reply-to email address used in brand emails
     * @param string|null $contactUrl The contact url shown to end users
     * @param string|null $url The website url of the brand
     * @param string|null $voice The telephone number
     * @param string|null $fax The fax number
     * @param string|null $privacyContact The handle of the contact used for privacy protection
     * @param \DateTimeInterface|null $createdDate The date the brand was created
     * @param \DateTimeInterface|null $updatedDate The date the brand was last updated
     * @param string|null $locale The locale used for the brand templates
     * @param string|null $abuseContact The handle of the contact used for abuse reports
     * @param bool|null $hideOptionalTerms Whether or not optional terms are hidden in the brand templates
     * @param \DateTimeInterface|null $spfInvalidSince The date the SPF record of the brand email domain became invalid
     * @param \DateTimeInterface|null $dkimInvalidSince The date the DKIM record of the brand email domain became invalid
     * @param \DateTimeInterface|null $missingMailRecordSince The date the brand email domain was first seen without an MX, A or AAAA record
     * @param string|null $dkimSelector The DKIM selector of the brand email domain
     */
    public function __construct(
        ?string $customer = null,
        ?string $handle = null,
        ?string $organization = null,
        ?array $addressLine = null,
        ?string $postalCode = null,
        ?string $city = null,
        ?string $state = null,
        ?string $country = null,
        ?string $email = null,
        ?string $contactEmail = null,
        ?string $replyToEmail = null,
        ?string $contactUrl = null,
        ?string $url = null,
        ?string $voice = null,
        ?string $fax = null,
        ?string $privacyContact = null,
        ?\DateTimeInterface $createdDate = null,
        ?\DateTimeInterface $updatedDate = null,
        ?string $locale = null,
        ?string $abuseContact = null,
        ?bool $hideOptionalTerms = null,
        ?\DateTimeInterface $spfInvalidSince = null,
        ?\DateTimeInterface $dkimInvalidSince = null,
        ?\DateTimeInterface $missingMailRecordSince = null,
        ?string $dkimSelector = null,
    ) {
        // a property the caller did not set stays unset - never the spec's `default`, which
        // is what the api applies to a property it is not sent; the setter's doc names it
        $this->container['customer'] ??= null;
        $this->container['handle'] ??= null;
        $this->container['organization'] ??= null;
        $this->container['addressLine'] ??= null;
        $this->container['postalCode'] ??= null;
        $this->container['city'] ??= null;
        $this->container['state'] ??= null;
        $this->container['country'] ??= null;
        $this->container['email'] ??= null;
        $this->container['contactEmail'] ??= null;
        $this->container['replyToEmail'] ??= null;
        $this->container['contactUrl'] ??= null;
        $this->container['url'] ??= null;
        $this->container['voice'] ??= null;
        $this->container['fax'] ??= null;
        $this->container['privacyContact'] ??= null;
        $this->container['createdDate'] ??= null;
        $this->container['updatedDate'] ??= null;
        $this->container['locale'] ??= null;
        $this->container['abuseContact'] ??= null;
        $this->container['hideOptionalTerms'] ??= null;
        $this->container['spfInvalidSince'] ??= null;
        $this->container['dkimInvalidSince'] ??= null;
        $this->container['missingMailRecordSince'] ??= null;
        $this->container['dkimSelector'] ??= null;
        if ($customer !== null) {
            $this->setCustomer($customer);
        }
        if ($handle !== null) {
            $this->setHandle($handle);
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
        if ($contactEmail !== null) {
            $this->setContactEmail($contactEmail);
        }
        if ($replyToEmail !== null) {
            $this->setReplyToEmail($replyToEmail);
        }
        if ($contactUrl !== null) {
            $this->setContactUrl($contactUrl);
        }
        if ($url !== null) {
            $this->setUrl($url);
        }
        if ($voice !== null) {
            $this->setVoice($voice);
        }
        if ($fax !== null) {
            $this->setFax($fax);
        }
        if ($privacyContact !== null) {
            $this->setPrivacyContact($privacyContact);
        }
        if ($createdDate !== null) {
            $this->setCreatedDate($createdDate);
        }
        if ($updatedDate !== null) {
            $this->setUpdatedDate($updatedDate);
        }
        if ($locale !== null) {
            $this->setLocale($locale);
        }
        if ($abuseContact !== null) {
            $this->setAbuseContact($abuseContact);
        }
        if ($hideOptionalTerms !== null) {
            $this->setHideOptionalTerms($hideOptionalTerms);
        }
        if ($spfInvalidSince !== null) {
            $this->setSpfInvalidSince($spfInvalidSince);
        }
        if ($dkimInvalidSince !== null) {
            $this->setDkimInvalidSince($dkimInvalidSince);
        }
        if ($missingMailRecordSince !== null) {
            $this->setMissingMailRecordSince($missingMailRecordSince);
        }
        if ($dkimSelector !== null) {
            $this->setDkimSelector($dkimSelector);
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
            throw new InvalidArgumentException('invalid length for $customer of Brand, must be smaller than or equal to 40.');
        }
        if ((mb_strlen($customer) < 3)) {
            throw new InvalidArgumentException('invalid length for $customer of Brand, must be bigger than or equal to 3.');
        }

        $this->container['customer'] = $customer;

        return $this;
    }

    /**
     * The brand handle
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
     * @param string $handle The brand handle
     *
     * @return $this
     */
    public function setHandle(string $handle): static
    {
        if ($handle === null) {
            throw new InvalidArgumentException('handle of ' . static::$openAPIModelName . ' cannot be null');
        }
        if ((mb_strlen($handle) > 40)) {
            throw new InvalidArgumentException('invalid length for $handle of Brand, must be smaller than or equal to 40.');
        }
        if ((mb_strlen($handle) < 3)) {
            throw new InvalidArgumentException('invalid length for $handle of Brand, must be bigger than or equal to 3.');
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
            throw new InvalidArgumentException('invalid value for $addressLine of Brand, number of items must be less than or equal to 3.');
        }
        if ((count($addressLine) < 1)) {
            throw new InvalidArgumentException('invalid length for $addressLine of Brand, number of items must be greater than or equal to 1.');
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
     * The email address of the brand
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
     * @param string $email The email address of the brand
     *
     * @return $this
     */
    public function setEmail(string $email): static
    {
        if ($email === null) {
            throw new InvalidArgumentException('email of ' . static::$openAPIModelName . ' cannot be null');
        }
        if ((mb_strlen($email) > 255)) {
            throw new InvalidArgumentException('invalid length for $email of Brand, must be smaller than or equal to 255.');
        }
        if ((mb_strlen($email) < 6)) {
            throw new InvalidArgumentException('invalid length for $email of Brand, must be bigger than or equal to 6.');
        }

        $this->container['email'] = $email;

        return $this;
    }

    /**
     * The contact email address shown to end users
     *
     * @return string|null
     */
    public function getContactEmail(): ?string
    {
        
        return $this->container['contactEmail'];
        
    }

    /**
     * Sets contactEmail; null unsets it, and it is not sent.
     *
     * @param string|null $contactEmail The contact email address shown to end users
     *
     * @return $this
     */
    public function setContactEmail(?string $contactEmail): static
    {
        if ($contactEmail === null) {
            // unset: left out of what is sent
            $this->container['contactEmail'] = null;
            return $this;
        }
        if ((mb_strlen($contactEmail) > 255)) {
            throw new InvalidArgumentException('invalid length for $contactEmail of Brand, must be smaller than or equal to 255.');
        }
        if ((mb_strlen($contactEmail) < 6)) {
            throw new InvalidArgumentException('invalid length for $contactEmail of Brand, must be bigger than or equal to 6.');
        }

        $this->container['contactEmail'] = $contactEmail;

        return $this;
    }

    /**
     * The reply-to email address used in brand emails
     *
     * @return string|null
     */
    public function getReplyToEmail(): ?string
    {
        
        return $this->container['replyToEmail'];
        
    }

    /**
     * Sets replyToEmail; null unsets it, and it is not sent.
     *
     * @param string|null $replyToEmail The reply-to email address used in brand emails
     *
     * @return $this
     */
    public function setReplyToEmail(?string $replyToEmail): static
    {
        if ($replyToEmail === null) {
            // unset: left out of what is sent
            $this->container['replyToEmail'] = null;
            return $this;
        }
        if ((mb_strlen($replyToEmail) > 255)) {
            throw new InvalidArgumentException('invalid length for $replyToEmail of Brand, must be smaller than or equal to 255.');
        }
        if ((mb_strlen($replyToEmail) < 6)) {
            throw new InvalidArgumentException('invalid length for $replyToEmail of Brand, must be bigger than or equal to 6.');
        }

        $this->container['replyToEmail'] = $replyToEmail;

        return $this;
    }

    /**
     * The contact url shown to end users
     *
     * @return string|null
     */
    public function getContactUrl(): ?string
    {
        
        return $this->container['contactUrl'];
        
    }

    /**
     * Sets contactUrl; null unsets it, and it is not sent.
     *
     * @param string|null $contactUrl The contact url shown to end users
     *
     * @return $this
     */
    public function setContactUrl(?string $contactUrl): static
    {
        if ($contactUrl === null) {
            // unset: left out of what is sent
            $this->container['contactUrl'] = null;
            return $this;
        }
        $this->container['contactUrl'] = $contactUrl;

        return $this;
    }

    /**
     * The website url of the brand
     *
     * @return string|null
     */
    public function getUrl(): ?string
    {
        
        return $this->container['url'];
        
    }

    /**
     * Sets url; null unsets it, and it is not sent.
     *
     * @param string|null $url The website url of the brand
     *
     * @return $this
     */
    public function setUrl(?string $url): static
    {
        if ($url === null) {
            // unset: left out of what is sent
            $this->container['url'] = null;
            return $this;
        }
        $this->container['url'] = $url;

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
     * The handle of the contact used for privacy protection
     *
     * @return string|null
     */
    public function getPrivacyContact(): ?string
    {
        
        return $this->container['privacyContact'];
        
    }

    /**
     * Sets privacyContact; null unsets it, and it is not sent.
     *
     * @param string|null $privacyContact The handle of the contact used for privacy protection
     *
     * @return $this
     */
    public function setPrivacyContact(?string $privacyContact): static
    {
        if ($privacyContact === null) {
            // unset: left out of what is sent
            $this->container['privacyContact'] = null;
            return $this;
        }
        $this->container['privacyContact'] = $privacyContact;

        return $this;
    }

    /**
     * The date the brand was created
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
     * @param \DateTimeInterface $createdDate The date the brand was created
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
     * The date the brand was last updated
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
     * @param \DateTimeInterface|null $updatedDate The date the brand was last updated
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
     * The locale used for the brand templates
     *
     * @return string
     * @throws \LogicException when the model holds no locale, which only a model built
     *         without it can lack
     */
    public function getLocale(): string
    {
        
        return $this->container['locale'] ?? throw new \LogicException(sprintf('this %s holds no locale, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets locale.
     *
     * @param string $locale The locale used for the brand templates
     *
     * @return $this
     */
    public function setLocale(string $locale): static
    {
        if ($locale === null) {
            throw new InvalidArgumentException('locale of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['locale'] = $locale;

        return $this;
    }

    /**
     * The handle of the contact used for abuse reports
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
     * @param string|null $abuseContact The handle of the contact used for abuse reports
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
        $this->container['abuseContact'] = $abuseContact;

        return $this;
    }

    /**
     * Whether or not optional terms are hidden in the brand templates
     *
     * @return bool
     * @throws \LogicException when the model holds no hideOptionalTerms, which only a model built
     *         without it can lack
     */
    public function getHideOptionalTerms(): bool
    {
        
        return $this->container['hideOptionalTerms'] ?? throw new \LogicException(sprintf('this %s holds no hideOptionalTerms, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets hideOptionalTerms.
     *
     * @param bool $hideOptionalTerms Whether or not optional terms are hidden in the brand templates
     *
     * @return $this
     */
    public function setHideOptionalTerms(bool $hideOptionalTerms): static
    {
        if ($hideOptionalTerms === null) {
            throw new InvalidArgumentException('hideOptionalTerms of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['hideOptionalTerms'] = $hideOptionalTerms;

        return $this;
    }

    /**
     * The date the SPF record of the brand email domain became invalid
     *
     * @return \DateTimeImmutable|null
     */
    public function getSpfInvalidSince(): ?\DateTimeImmutable
    {
        
        return $this->container['spfInvalidSince'];
        
    }

    /**
     * Sets spfInvalidSince; null unsets it, and it is not sent.
     *
     * @param \DateTimeInterface|null $spfInvalidSince The date the SPF record of the brand email domain became invalid
     *
     * @return $this
     */
    public function setSpfInvalidSince(?\DateTimeInterface $spfInvalidSince): static
    {
        if ($spfInvalidSince === null) {
            // unset: left out of what is sent
            $this->container['spfInvalidSince'] = null;
            return $this;
        }
        // kept immutable: a caller's \DateTime changed later does not change this model
        $spfInvalidSince = $spfInvalidSince === null ? null : \DateTimeImmutable::createFromInterface($spfInvalidSince);
        $this->container['spfInvalidSince'] = $spfInvalidSince;

        return $this;
    }

    /**
     * The date the DKIM record of the brand email domain became invalid
     *
     * @return \DateTimeImmutable|null
     */
    public function getDkimInvalidSince(): ?\DateTimeImmutable
    {
        
        return $this->container['dkimInvalidSince'];
        
    }

    /**
     * Sets dkimInvalidSince; null unsets it, and it is not sent.
     *
     * @param \DateTimeInterface|null $dkimInvalidSince The date the DKIM record of the brand email domain became invalid
     *
     * @return $this
     */
    public function setDkimInvalidSince(?\DateTimeInterface $dkimInvalidSince): static
    {
        if ($dkimInvalidSince === null) {
            // unset: left out of what is sent
            $this->container['dkimInvalidSince'] = null;
            return $this;
        }
        // kept immutable: a caller's \DateTime changed later does not change this model
        $dkimInvalidSince = $dkimInvalidSince === null ? null : \DateTimeImmutable::createFromInterface($dkimInvalidSince);
        $this->container['dkimInvalidSince'] = $dkimInvalidSince;

        return $this;
    }

    /**
     * The date the brand email domain was first seen without an MX, A or AAAA record
     *
     * @return \DateTimeImmutable|null
     */
    public function getMissingMailRecordSince(): ?\DateTimeImmutable
    {
        
        return $this->container['missingMailRecordSince'];
        
    }

    /**
     * Sets missingMailRecordSince; null unsets it, and it is not sent.
     *
     * @param \DateTimeInterface|null $missingMailRecordSince The date the brand email domain was first seen without an MX, A or AAAA record
     *
     * @return $this
     */
    public function setMissingMailRecordSince(?\DateTimeInterface $missingMailRecordSince): static
    {
        if ($missingMailRecordSince === null) {
            // unset: left out of what is sent
            $this->container['missingMailRecordSince'] = null;
            return $this;
        }
        // kept immutable: a caller's \DateTime changed later does not change this model
        $missingMailRecordSince = $missingMailRecordSince === null ? null : \DateTimeImmutable::createFromInterface($missingMailRecordSince);
        $this->container['missingMailRecordSince'] = $missingMailRecordSince;

        return $this;
    }

    /**
     * The DKIM selector of the brand email domain
     *
     * @return string|null
     */
    public function getDkimSelector(): ?string
    {
        
        return $this->container['dkimSelector'];
        
    }

    /**
     * Sets dkimSelector; null unsets it, and it is not sent.
     *
     * @param string|null $dkimSelector The DKIM selector of the brand email domain
     *
     * @return $this
     */
    public function setDkimSelector(?string $dkimSelector): static
    {
        if ($dkimSelector === null) {
            // unset: left out of what is sent
            $this->container['dkimSelector'] = null;
            return $this;
        }
        $this->container['dkimSelector'] = $dkimSelector;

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


