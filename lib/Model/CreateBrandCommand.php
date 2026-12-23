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
 * Command to create a brand.
 */
class CreateBrandCommand implements ModelInterface, JsonSerializable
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
    protected static string $openAPIModelName = 'CreateBrandCommand';

    /**
     * Array of property to type mappings. Used for (de)serialization
     *
     * @var array<string, string>
     */
    protected static array $openAPITypes = [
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
        'locale' => 'string',
        'abuseContact' => 'string',
        'hideOptionalTerms' => 'bool'
    ];

    /**
     * Array of property to format mappings. Used for (de)serialization
     *
     * @var array<string, string|null>
     */
    protected static array $openAPIFormats = [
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
        'locale' => null,
        'abuseContact' => null,
        'hideOptionalTerms' => null
    ];

    /**
     * Array of nullable properties. Used for (de)serialization
     *
     * @var array<string, bool>
     */
    protected static array $openAPINullables = [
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
        'locale' => false,
        'abuseContact' => false,
        'hideOptionalTerms' => false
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
        'organization',
        'addressLine',
        'postalCode',
        'city',
        'country',
        'email',
        'voice',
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
        'locale' => 'locale',
        'abuseContact' => 'abuseContact',
        'hideOptionalTerms' => 'hideOptionalTerms'
    ];

    /**
     * Array of attributes to setter functions (for deserialization of responses)
     *
     * @var array<string, string>
     */
    protected static array $setters = [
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
        'locale' => 'setLocale',
        'abuseContact' => 'setAbuseContact',
        'hideOptionalTerms' => 'setHideOptionalTerms'
    ];

    /**
     * Array of attributes to getter functions (for serialization of requests)
     *
     * @var array<string, string>
     */
    protected static array $getters = [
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
        'locale' => 'getLocale',
        'abuseContact' => 'getAbuseContact',
        'hideOptionalTerms' => 'getHideOptionalTerms'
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
     * Pass what to set by name - `new CreateBrandCommand(organization: ...)` - and leave out what
     * stays unset: a property left unset is not sent, a getter of an unset one returns null
     * (or, for one the api always sends, throws a LogicException). Each value goes through
     * its setter, which checks it.
     *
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
     * @param string|null $locale The locale used for the brand templates
     * @param string|null $abuseContact The handle of the contact used for abuse reports
     * @param bool|null $hideOptionalTerms Whether or not optional terms are hidden in the brand templates
     */
    public function __construct(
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
        ?string $locale = null,
        ?string $abuseContact = null,
        ?bool $hideOptionalTerms = null,
    ) {
        // a property the caller did not set stays unset - never the spec's `default`, which
        // is what the api applies to a property it is not sent; the setter's doc names it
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
        $this->container['locale'] ??= null;
        $this->container['abuseContact'] ??= null;
        $this->container['hideOptionalTerms'] ??= null;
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
        if ($locale !== null) {
            $this->setLocale($locale);
        }
        if ($abuseContact !== null) {
            $this->setAbuseContact($abuseContact);
        }
        if ($hideOptionalTerms !== null) {
            $this->setHideOptionalTerms($hideOptionalTerms);
        }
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
            throw new InvalidArgumentException('invalid value for $addressLine of CreateBrandCommand, number of items must be less than or equal to 3.');
        }
        if ((count($addressLine) < 1)) {
            throw new InvalidArgumentException('invalid length for $addressLine of CreateBrandCommand, number of items must be greater than or equal to 1.');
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
            throw new InvalidArgumentException('invalid length for $email of CreateBrandCommand, must be smaller than or equal to 255.');
        }
        if ((mb_strlen($email) < 6)) {
            throw new InvalidArgumentException('invalid length for $email of CreateBrandCommand, must be bigger than or equal to 6.');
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
            throw new InvalidArgumentException('invalid length for $contactEmail of CreateBrandCommand, must be smaller than or equal to 255.');
        }
        if ((mb_strlen($contactEmail) < 6)) {
            throw new InvalidArgumentException('invalid length for $contactEmail of CreateBrandCommand, must be bigger than or equal to 6.');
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
            throw new InvalidArgumentException('invalid length for $replyToEmail of CreateBrandCommand, must be smaller than or equal to 255.');
        }
        if ((mb_strlen($replyToEmail) < 6)) {
            throw new InvalidArgumentException('invalid length for $replyToEmail of CreateBrandCommand, must be bigger than or equal to 6.');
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
        if ((mb_strlen($privacyContact) > 40)) {
            throw new InvalidArgumentException('invalid length for $privacyContact of CreateBrandCommand, must be smaller than or equal to 40.');
        }
        if ((mb_strlen($privacyContact) < 3)) {
            throw new InvalidArgumentException('invalid length for $privacyContact of CreateBrandCommand, must be bigger than or equal to 3.');
        }

        $this->container['privacyContact'] = $privacyContact;

        return $this;
    }

    /**
     * The locale used for the brand templates
     *
     * @return string|null
     */
    public function getLocale(): ?string
    {
        
        return $this->container['locale'];
        
    }

    /**
     * Sets locale; null unsets it, and it is not sent.
     *
     * @param string|null $locale The locale used for the brand templates
     *
     * @return $this
     */
    public function setLocale(?string $locale): static
    {
        if ($locale === null) {
            // unset: left out of what is sent
            $this->container['locale'] = null;
            return $this;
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
        if ((mb_strlen($abuseContact) > 40)) {
            throw new InvalidArgumentException('invalid length for $abuseContact of CreateBrandCommand, must be smaller than or equal to 40.');
        }
        if ((mb_strlen($abuseContact) < 3)) {
            throw new InvalidArgumentException('invalid length for $abuseContact of CreateBrandCommand, must be bigger than or equal to 3.');
        }

        $this->container['abuseContact'] = $abuseContact;

        return $this;
    }

    /**
     * Whether or not optional terms are hidden in the brand templates
     *
     * @return bool|null
     */
    public function getHideOptionalTerms(): ?bool
    {
        
        return $this->container['hideOptionalTerms'];
        
    }

    /**
     * Sets hideOptionalTerms; null unsets it, and it is not sent.
     *
     * @param bool|null $hideOptionalTerms Whether or not optional terms are hidden in the brand templates
     *
     * @return $this
     */
    public function setHideOptionalTerms(?bool $hideOptionalTerms): static
    {
        if ($hideOptionalTerms === null) {
            // unset: left out of what is sent
            $this->container['hideOptionalTerms'] = null;
            return $this;
        }
        $this->container['hideOptionalTerms'] = $hideOptionalTerms;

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


