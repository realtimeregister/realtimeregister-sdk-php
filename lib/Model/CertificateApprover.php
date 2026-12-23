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
 * The approver
 */
class CertificateApprover implements ModelInterface, JsonSerializable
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
    protected static string $openAPIModelName = 'CertificateApprover';

    /**
     * Array of property to type mappings. Used for (de)serialization
     *
     * @var array<string, string>
     */
    protected static array $openAPITypes = [
        'firstName' => 'string',
        'lastName' => 'string',
        'jobTitle' => 'string',
        'email' => 'string',
        'voice' => 'string'
    ];

    /**
     * Array of property to format mappings. Used for (de)serialization
     *
     * @var array<string, string|null>
     */
    protected static array $openAPIFormats = [
        'firstName' => null,
        'lastName' => null,
        'jobTitle' => null,
        'email' => null,
        'voice' => null
    ];

    /**
     * Array of nullable properties. Used for (de)serialization
     *
     * @var array<string, bool>
     */
    protected static array $openAPINullables = [
        'firstName' => false,
        'lastName' => false,
        'jobTitle' => false,
        'email' => false,
        'voice' => false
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
        'firstName',
        'lastName',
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
        'firstName' => 'firstName',
        'lastName' => 'lastName',
        'jobTitle' => 'jobTitle',
        'email' => 'email',
        'voice' => 'voice'
    ];

    /**
     * Array of attributes to setter functions (for deserialization of responses)
     *
     * @var array<string, string>
     */
    protected static array $setters = [
        'firstName' => 'setFirstName',
        'lastName' => 'setLastName',
        'jobTitle' => 'setJobTitle',
        'email' => 'setEmail',
        'voice' => 'setVoice'
    ];

    /**
     * Array of attributes to getter functions (for serialization of requests)
     *
     * @var array<string, string>
     */
    protected static array $getters = [
        'firstName' => 'getFirstName',
        'lastName' => 'getLastName',
        'jobTitle' => 'getJobTitle',
        'email' => 'getEmail',
        'voice' => 'getVoice'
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
     * Pass what to set by name - `new CertificateApprover(firstName: ...)` - and leave out what
     * stays unset: a property left unset is not sent, a getter of an unset one returns null
     * (or, for one the api always sends, throws a LogicException). Each value goes through
     * its setter, which checks it.
     *
     * @param string|null $firstName First name of the approver
     * @param string|null $lastName Last name of the approver
     * @param string|null $jobTitle Job title of the approver
     * @param string|null $email Email address of the approver
     * @param string|null $voice The voice telephone number of the approver
     */
    public function __construct(
        ?string $firstName = null,
        ?string $lastName = null,
        ?string $jobTitle = null,
        ?string $email = null,
        ?string $voice = null,
    ) {
        // a property the caller did not set stays unset - never the spec's `default`, which
        // is what the api applies to a property it is not sent; the setter's doc names it
        $this->container['firstName'] ??= null;
        $this->container['lastName'] ??= null;
        $this->container['jobTitle'] ??= null;
        $this->container['email'] ??= null;
        $this->container['voice'] ??= null;
        if ($firstName !== null) {
            $this->setFirstName($firstName);
        }
        if ($lastName !== null) {
            $this->setLastName($lastName);
        }
        if ($jobTitle !== null) {
            $this->setJobTitle($jobTitle);
        }
        if ($email !== null) {
            $this->setEmail($email);
        }
        if ($voice !== null) {
            $this->setVoice($voice);
        }
    }


    /**
     * First name of the approver
     *
     * @return string
     * @throws \LogicException when the model holds no firstName, which only a model built
     *         without it can lack
     */
    public function getFirstName(): string
    {
        
        return $this->container['firstName'] ?? throw new \LogicException(sprintf('this %s holds no firstName, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets firstName.
     *
     * @param string $firstName First name of the approver
     *
     * @return $this
     */
    public function setFirstName(string $firstName): static
    {
        if ($firstName === null) {
            throw new InvalidArgumentException('firstName of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['firstName'] = $firstName;

        return $this;
    }

    /**
     * Last name of the approver
     *
     * @return string
     * @throws \LogicException when the model holds no lastName, which only a model built
     *         without it can lack
     */
    public function getLastName(): string
    {
        
        return $this->container['lastName'] ?? throw new \LogicException(sprintf('this %s holds no lastName, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets lastName.
     *
     * @param string $lastName Last name of the approver
     *
     * @return $this
     */
    public function setLastName(string $lastName): static
    {
        if ($lastName === null) {
            throw new InvalidArgumentException('lastName of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['lastName'] = $lastName;

        return $this;
    }

    /**
     * Job title of the approver
     *
     * @return string|null
     */
    public function getJobTitle(): ?string
    {
        
        return $this->container['jobTitle'];
        
    }

    /**
     * Sets jobTitle; null unsets it, and it is not sent.
     *
     * @param string|null $jobTitle Job title of the approver
     *
     * @return $this
     */
    public function setJobTitle(?string $jobTitle): static
    {
        if ($jobTitle === null) {
            // unset: left out of what is sent
            $this->container['jobTitle'] = null;
            return $this;
        }
        $this->container['jobTitle'] = $jobTitle;

        return $this;
    }

    /**
     * Email address of the approver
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
     * @param string $email Email address of the approver
     *
     * @return $this
     */
    public function setEmail(string $email): static
    {
        if ($email === null) {
            throw new InvalidArgumentException('email of ' . static::$openAPIModelName . ' cannot be null');
        }
        if ((mb_strlen($email) > 255)) {
            throw new InvalidArgumentException('invalid length for $email of CertificateApprover, must be smaller than or equal to 255.');
        }
        if ((mb_strlen($email) < 6)) {
            throw new InvalidArgumentException('invalid length for $email of CertificateApprover, must be bigger than or equal to 6.');
        }

        $this->container['email'] = $email;

        return $this;
    }

    /**
     * The voice telephone number of the approver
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
     * @param string $voice The voice telephone number of the approver
     *
     * @return $this
     */
    public function setVoice(string $voice): static
    {
        if ($voice === null) {
            throw new InvalidArgumentException('voice of ' . static::$openAPIModelName . ' cannot be null');
        }
        if ((mb_strlen($voice) > 17)) {
            throw new InvalidArgumentException('invalid length for $voice of CertificateApprover, must be smaller than or equal to 17.');
        }
        if ((mb_strlen($voice) < 4)) {
            throw new InvalidArgumentException('invalid length for $voice of CertificateApprover, must be bigger than or equal to 4.');
        }

        $this->container['voice'] = $voice;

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


