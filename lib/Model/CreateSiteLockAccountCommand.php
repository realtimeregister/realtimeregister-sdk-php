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
 * Command to create a SiteLock account.
 */
class CreateSiteLockAccountCommand implements ModelInterface, JsonSerializable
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
    protected static string $openAPIModelName = 'CreateSiteLockAccountCommand';

    /**
     * Array of property to type mappings. Used for (de)serialization
     *
     * @var array<string, string>
     */
    protected static array $openAPITypes = [
        'billables' => '\RealtimeRegister\Model\CommandBillable[]',
        'brand' => 'string',
        'email' => 'string',
        'password' => 'string',
        'language' => '\RealtimeRegister\Model\SiteLockLanguage',
        'domainName' => 'string',
        'plan' => 'string'
    ];

    /**
     * Array of property to format mappings. Used for (de)serialization
     *
     * @var array<string, string|null>
     */
    protected static array $openAPIFormats = [
        'billables' => null,
        'brand' => null,
        'email' => null,
        'password' => null,
        'language' => null,
        'domainName' => null,
        'plan' => null
    ];

    /**
     * Array of nullable properties. Used for (de)serialization
     *
     * @var array<string, bool>
     */
    protected static array $openAPINullables = [
        'billables' => false,
        'brand' => false,
        'email' => false,
        'password' => false,
        'language' => false,
        'domainName' => false,
        'plan' => false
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
        'email',
        'domainName',
        'plan',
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
        'billables' => 'billables',
        'brand' => 'brand',
        'email' => 'email',
        'password' => 'password',
        'language' => 'language',
        'domainName' => 'domainName',
        'plan' => 'plan'
    ];

    /**
     * Array of attributes to setter functions (for deserialization of responses)
     *
     * @var array<string, string>
     */
    protected static array $setters = [
        'billables' => 'setBillables',
        'brand' => 'setBrand',
        'email' => 'setEmail',
        'password' => 'setPassword',
        'language' => 'setLanguage',
        'domainName' => 'setDomainName',
        'plan' => 'setPlan'
    ];

    /**
     * Array of attributes to getter functions (for serialization of requests)
     *
     * @var array<string, string>
     */
    protected static array $getters = [
        'billables' => 'getBillables',
        'brand' => 'getBrand',
        'email' => 'getEmail',
        'password' => 'getPassword',
        'language' => 'getLanguage',
        'domainName' => 'getDomainName',
        'plan' => 'getPlan'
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
     * Pass what to set by name - `new CreateSiteLockAccountCommand(billables: ...)` - and leave out what
     * stays unset: a property left unset is not sent, a getter of an unset one returns null
     * (or, for one the api always sends, throws a LogicException). Each value goes through
     * its setter, which checks it.
     *
     * @param \RealtimeRegister\Model\CommandBillable[]|null $billables Acknowledgment of billables for this request
     * @param string|null $brand The brand to link the account to
     * @param string|null $email The email address of the account
     * @param string|null $password The password for the account, generated when not supplied
     * @param \RealtimeRegister\Model\SiteLockLanguage|null $language The language of the account
     * @param string|null $domainName The domain name of the first site
     * @param string|null $plan The SiteLock plan for the first site
     */
    public function __construct(
        ?array $billables = null,
        ?string $brand = null,
        ?string $email = null,
        ?string $password = null,
        ?\RealtimeRegister\Model\SiteLockLanguage $language = null,
        ?string $domainName = null,
        ?string $plan = null,
    ) {
        // a property the caller did not set stays unset - never the spec's `default`, which
        // is what the api applies to a property it is not sent; the setter's doc names it
        $this->container['billables'] ??= null;
        $this->container['brand'] ??= null;
        $this->container['email'] ??= null;
        $this->container['password'] ??= null;
        $this->container['language'] ??= null;
        $this->container['domainName'] ??= null;
        $this->container['plan'] ??= null;
        if ($billables !== null) {
            $this->setBillables($billables);
        }
        if ($brand !== null) {
            $this->setBrand($brand);
        }
        if ($email !== null) {
            $this->setEmail($email);
        }
        if ($password !== null) {
            $this->setPassword($password);
        }
        if ($language !== null) {
            $this->setLanguage($language);
        }
        if ($domainName !== null) {
            $this->setDomainName($domainName);
        }
        if ($plan !== null) {
            $this->setPlan($plan);
        }
    }


    /**
     * Acknowledgment of billables for this request
     *
     * @return \RealtimeRegister\Model\CommandBillable[]|null
     */
    public function getBillables(): ?array
    {
        
        return $this->container['billables'];
        
    }

    /**
     * Sets billables; null unsets it, and it is not sent.
     *
     * @param \RealtimeRegister\Model\CommandBillable[]|null $billables Acknowledgment of billables for this request
     *
     * @return $this
     */
    public function setBillables(?array $billables): static
    {
        if ($billables === null) {
            // unset: left out of what is sent
            $this->container['billables'] = null;
            return $this;
        }

        $this->container['billables'] = $billables;

        return $this;
    }

    /**
     * The brand to link the account to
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
     * @param string|null $brand The brand to link the account to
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
        $this->container['brand'] = $brand;

        return $this;
    }

    /**
     * The email address of the account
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
     * @param string $email The email address of the account
     *
     * @return $this
     */
    public function setEmail(string $email): static
    {
        if ($email === null) {
            throw new InvalidArgumentException('email of ' . static::$openAPIModelName . ' cannot be null');
        }
        if ((mb_strlen($email) > 255)) {
            throw new InvalidArgumentException('invalid length for $email of CreateSiteLockAccountCommand, must be smaller than or equal to 255.');
        }
        if ((mb_strlen($email) < 6)) {
            throw new InvalidArgumentException('invalid length for $email of CreateSiteLockAccountCommand, must be bigger than or equal to 6.');
        }

        $this->container['email'] = $email;

        return $this;
    }

    /**
     * The password for the account, generated when not supplied
     *
     * @return string|null
     */
    public function getPassword(): ?string
    {
        
        return $this->container['password'];
        
    }

    /**
     * Sets password; null unsets it, and it is not sent.
     *
     * @param string|null $password The password for the account, generated when not supplied
     *
     * @return $this
     */
    public function setPassword(?string $password): static
    {
        if ($password === null) {
            // unset: left out of what is sent
            $this->container['password'] = null;
            return $this;
        }
        $this->container['password'] = $password;

        return $this;
    }

    /**
     * The language of the account
     *
     * @return \RealtimeRegister\Model\SiteLockLanguage|null
     */
    public function getLanguage(): ?\RealtimeRegister\Model\SiteLockLanguage
    {
        
        return $this->container['language'];
        
    }

    /**
     * Sets language; null unsets it, and it is not sent.
     *
     * @param \RealtimeRegister\Model\SiteLockLanguage|null $language The language of the account
     *
     * Left unset, it is not sent, and the api applies its default: SiteLockLanguage::EN
     *
     * @return $this
     */
    public function setLanguage(?\RealtimeRegister\Model\SiteLockLanguage $language): static
    {
        if ($language === null) {
            // unset: left out of what is sent
            $this->container['language'] = null;
            return $this;
        }
        $this->container['language'] = $language;

        return $this;
    }

    /**
     * The domain name of the first site
     *
     * @return string
     * @throws \LogicException when the model holds no domainName, which only a model built
     *         without it can lack
     */
    public function getDomainName(): string
    {
        
        return $this->container['domainName'] ?? throw new \LogicException(sprintf('this %s holds no domainName, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets domainName.
     *
     * @param string $domainName The domain name of the first site
     *
     * @return $this
     */
    public function setDomainName(string $domainName): static
    {
        if ($domainName === null) {
            throw new InvalidArgumentException('domainName of ' . static::$openAPIModelName . ' cannot be null');
        }
        if ((mb_strlen($domainName) > 255)) {
            throw new InvalidArgumentException('invalid length for $domainName of CreateSiteLockAccountCommand, must be smaller than or equal to 255.');
        }
        if ((mb_strlen($domainName) < 3)) {
            throw new InvalidArgumentException('invalid length for $domainName of CreateSiteLockAccountCommand, must be bigger than or equal to 3.');
        }

        $this->container['domainName'] = $domainName;

        return $this;
    }

    /**
     * The SiteLock plan for the first site
     *
     * @return string
     * @throws \LogicException when the model holds no plan, which only a model built
     *         without it can lack
     */
    public function getPlan(): string
    {
        
        return $this->container['plan'] ?? throw new \LogicException(sprintf('this %s holds no plan, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets plan.
     *
     * @param string $plan The SiteLock plan for the first site
     *
     * @return $this
     */
    public function setPlan(string $plan): static
    {
        if ($plan === null) {
            throw new InvalidArgumentException('plan of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['plan'] = $plan;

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


