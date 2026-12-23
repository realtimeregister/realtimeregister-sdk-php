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
 * The command of a customer create process.
 */
class CreateCustomerCommand implements ModelInterface, JsonSerializable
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
    protected static string $openAPIModelName = 'CreateCustomerCommand';

    /**
     * Array of property to type mappings. Used for (de)serialization
     *
     * @var array<string, string>
     */
    protected static array $openAPITypes = [
        'organization' => 'string',
        'organizationLatin' => 'string',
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
        'language' => '\RealtimeRegister\Model\Language',
        'features' => '\RealtimeRegister\Model\CustomerFeature[]',
        'role' => 'string'
    ];

    /**
     * Array of property to format mappings. Used for (de)serialization
     *
     * @var array<string, string|null>
     */
    protected static array $openAPIFormats = [
        'organization' => null,
        'organizationLatin' => null,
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
        'language' => null,
        'features' => null,
        'role' => null
    ];

    /**
     * Array of nullable properties. Used for (de)serialization
     *
     * @var array<string, bool>
     */
    protected static array $openAPINullables = [
        'organization' => false,
        'organizationLatin' => false,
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
        'language' => false,
        'features' => false,
        'role' => false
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
        'name',
        'addressLine',
        'postalCode',
        'city',
        'country',
        'email',
        'voice',
        'language',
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
        'organizationLatin' => 'organizationLatin',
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
        'language' => 'language',
        'features' => 'features',
        'role' => 'role'
    ];

    /**
     * Array of attributes to setter functions (for deserialization of responses)
     *
     * @var array<string, string>
     */
    protected static array $setters = [
        'organization' => 'setOrganization',
        'organizationLatin' => 'setOrganizationLatin',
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
        'language' => 'setLanguage',
        'features' => 'setFeatures',
        'role' => 'setRole'
    ];

    /**
     * Array of attributes to getter functions (for serialization of requests)
     *
     * @var array<string, string>
     */
    protected static array $getters = [
        'organization' => 'getOrganization',
        'organizationLatin' => 'getOrganizationLatin',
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
        'language' => 'getLanguage',
        'features' => 'getFeatures',
        'role' => 'getRole'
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
     * Pass what to set by name - `new CreateCustomerCommand(organization: ...)` - and leave out what
     * stays unset: a property left unset is not sent, a getter of an unset one returns null
     * (or, for one the api always sends, throws a LogicException). Each value goes through
     * its setter, which checks it.
     *
     * @param string|null $organization
     * @param string|null $organizationLatin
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
     * @param string|null $coc
     * @param \RealtimeRegister\Model\Language|null $language
     * @param \RealtimeRegister\Model\CustomerFeature[]|null $features
     * @param string|null $role
     */
    public function __construct(
        ?string $organization = null,
        ?string $organizationLatin = null,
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
        ?\RealtimeRegister\Model\Language $language = null,
        ?array $features = null,
        ?string $role = null,
    ) {
        // a property the caller did not set stays unset - never the spec's `default`, which
        // is what the api applies to a property it is not sent; the setter's doc names it
        $this->container['organization'] ??= null;
        $this->container['organizationLatin'] ??= null;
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
        $this->container['language'] ??= null;
        $this->container['features'] ??= null;
        $this->container['role'] ??= null;
        if ($organization !== null) {
            $this->setOrganization($organization);
        }
        if ($organizationLatin !== null) {
            $this->setOrganizationLatin($organizationLatin);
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
        if ($language !== null) {
            $this->setLanguage($language);
        }
        if ($features !== null) {
            $this->setFeatures($features);
        }
        if ($role !== null) {
            $this->setRole($role);
        }
    }


    /**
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
     * @param string $organization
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
     * @return string|null
     */
    public function getOrganizationLatin(): ?string
    {
        
        return $this->container['organizationLatin'];
        
    }

    /**
     * Sets organizationLatin; null unsets it, and it is not sent.
     *
     * @param string|null $organizationLatin
     *
     * @return $this
     */
    public function setOrganizationLatin(?string $organizationLatin): static
    {
        if ($organizationLatin === null) {
            // unset: left out of what is sent
            $this->container['organizationLatin'] = null;
            return $this;
        }
        $this->container['organizationLatin'] = $organizationLatin;

        return $this;
    }

    /**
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
     * @param string $name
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
     * @param string[] $addressLine
     *
     * @return $this
     */
    public function setAddressLine(array $addressLine): static
    {
        if ($addressLine === null) {
            throw new InvalidArgumentException('addressLine of ' . static::$openAPIModelName . ' cannot be null');
        }
        if ((count($addressLine) > 3)) {
            throw new InvalidArgumentException('invalid value for $addressLine of CreateCustomerCommand, number of items must be less than or equal to 3.');
        }
        if ((count($addressLine) < 1)) {
            throw new InvalidArgumentException('invalid length for $addressLine of CreateCustomerCommand, number of items must be greater than or equal to 1.');
        }
        $this->container['addressLine'] = $addressLine;

        return $this;
    }

    /**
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
     * @param string $postalCode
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
     * @param string $city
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
     * @param string $country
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
     * @param string $email
     *
     * @return $this
     */
    public function setEmail(string $email): static
    {
        if ($email === null) {
            throw new InvalidArgumentException('email of ' . static::$openAPIModelName . ' cannot be null');
        }
        if ((mb_strlen($email) > 255)) {
            throw new InvalidArgumentException('invalid length for $email of CreateCustomerCommand, must be smaller than or equal to 255.');
        }
        if ((mb_strlen($email) < 6)) {
            throw new InvalidArgumentException('invalid length for $email of CreateCustomerCommand, must be bigger than or equal to 6.');
        }

        $this->container['email'] = $email;

        return $this;
    }

    /**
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
     * @param string $voice
     *
     * @return $this
     */
    public function setVoice(string $voice): static
    {
        if ($voice === null) {
            throw new InvalidArgumentException('voice of ' . static::$openAPIModelName . ' cannot be null');
        }
        if ((mb_strlen($voice) > 17)) {
            throw new InvalidArgumentException('invalid length for $voice of CreateCustomerCommand, must be smaller than or equal to 17.');
        }
        if ((mb_strlen($voice) < 4)) {
            throw new InvalidArgumentException('invalid length for $voice of CreateCustomerCommand, must be bigger than or equal to 4.');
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
            throw new InvalidArgumentException('invalid length for $fax of CreateCustomerCommand, must be smaller than or equal to 17.');
        }
        if ((mb_strlen($fax) < 4)) {
            throw new InvalidArgumentException('invalid length for $fax of CreateCustomerCommand, must be bigger than or equal to 4.');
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
     * @return \RealtimeRegister\Model\Language
     * @throws \LogicException when the model holds no language, which only a model built
     *         without it can lack
     */
    public function getLanguage(): \RealtimeRegister\Model\Language
    {
        
        return $this->container['language'] ?? throw new \LogicException(sprintf('this %s holds no language, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets language.
     *
     * @param \RealtimeRegister\Model\Language $language
     *
     * @return $this
     */
    public function setLanguage(\RealtimeRegister\Model\Language $language): static
    {
        if ($language === null) {
            throw new InvalidArgumentException('language of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['language'] = $language;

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
     * @return string|null
     */
    public function getRole(): ?string
    {
        
        return $this->container['role'];
        
    }

    /**
     * Sets role; null unsets it, and it is not sent.
     *
     * @param string|null $role
     *
     * @return $this
     */
    public function setRole(?string $role): static
    {
        if ($role === null) {
            // unset: left out of what is sent
            $this->container['role'] = null;
            return $this;
        }
        if ((mb_strlen($role) > 40)) {
            throw new InvalidArgumentException('invalid length for $role of CreateCustomerCommand, must be smaller than or equal to 40.');
        }
        if ((mb_strlen($role) < 3)) {
            throw new InvalidArgumentException('invalid length for $role of CreateCustomerCommand, must be bigger than or equal to 3.');
        }

        $this->container['role'] = $role;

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


