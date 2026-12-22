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
 * The command of a domain autoUpdate process.
 */
class AutoUpdateDomainCommand implements ModelInterface, JsonSerializable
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
    protected static string $openAPIModelName = 'AutoUpdateDomainCommand';

    /**
     * Array of property to type mappings. Used for (de)serialization
     *
     * @var array<string, string>
     */
    protected static array $openAPITypes = [
        'registrant' => 'string',
        'contacts' => '\RealtimeRegister\Model\DomainContact[]',
        'ns' => 'string[]',
        'keyData' => '\RealtimeRegister\Model\DomainCommandKeyData[]',
        'dsData' => '\RealtimeRegister\Model\DomainCommandDsData[]',
        'authcode' => 'string',
        'status' => '\RealtimeRegister\Model\DomainStatus[]',
        'autoRenew' => 'bool',
        'autoRenewPeriod' => 'int'
    ];

    /**
     * Array of property to format mappings. Used for (de)serialization
     *
     * @var array<string, string|null>
     */
    protected static array $openAPIFormats = [
        'registrant' => null,
        'contacts' => null,
        'ns' => null,
        'keyData' => null,
        'dsData' => null,
        'authcode' => null,
        'status' => null,
        'autoRenew' => null,
        'autoRenewPeriod' => 'int32'
    ];

    /**
     * Array of nullable properties. Used for (de)serialization
     *
     * @var array<string, bool>
     */
    protected static array $openAPINullables = [
        'registrant' => false,
        'contacts' => false,
        'ns' => false,
        'keyData' => false,
        'dsData' => false,
        'authcode' => false,
        'status' => false,
        'autoRenew' => false,
        'autoRenewPeriod' => false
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
        'registrant' => 'registrant',
        'contacts' => 'contacts',
        'ns' => 'ns',
        'keyData' => 'keyData',
        'dsData' => 'dsData',
        'authcode' => 'authcode',
        'status' => 'status',
        'autoRenew' => 'autoRenew',
        'autoRenewPeriod' => 'autoRenewPeriod'
    ];

    /**
     * Array of attributes to setter functions (for deserialization of responses)
     *
     * @var array<string, string>
     */
    protected static array $setters = [
        'registrant' => 'setRegistrant',
        'contacts' => 'setContacts',
        'ns' => 'setNs',
        'keyData' => 'setKeyData',
        'dsData' => 'setDsData',
        'authcode' => 'setAuthcode',
        'status' => 'setStatus',
        'autoRenew' => 'setAutoRenew',
        'autoRenewPeriod' => 'setAutoRenewPeriod'
    ];

    /**
     * Array of attributes to getter functions (for serialization of requests)
     *
     * @var array<string, string>
     */
    protected static array $getters = [
        'registrant' => 'getRegistrant',
        'contacts' => 'getContacts',
        'ns' => 'getNs',
        'keyData' => 'getKeyData',
        'dsData' => 'getDsData',
        'authcode' => 'getAuthcode',
        'status' => 'getStatus',
        'autoRenew' => 'getAutoRenew',
        'autoRenewPeriod' => 'getAutoRenewPeriod'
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
     * Pass what to set by name - `new AutoUpdateDomainCommand(registrant: ...)` - and leave out what
     * stays unset: a property left unset is not sent, a getter of an unset one returns null
     * (or, for one the api always sends, throws a LogicException). Each value goes through
     * its setter, which checks it.
     *
     * @param string|null $registrant
     * @param \RealtimeRegister\Model\DomainContact[]|null $contacts
     * @param string[]|null $ns List of name servers to use for the domain name
     * @param \RealtimeRegister\Model\DomainCommandKeyData[]|null $keyData
     * @param \RealtimeRegister\Model\DomainCommandDsData[]|null $dsData
     * @param string|null $authcode
     * @param \RealtimeRegister\Model\DomainStatus[]|null $status
     * @param bool|null $autoRenew
     * @param int|null $autoRenewPeriod Auto renewal period in months
     */
    public function __construct(
        ?string $registrant = null,
        ?array $contacts = null,
        ?array $ns = null,
        ?array $keyData = null,
        ?array $dsData = null,
        ?string $authcode = null,
        ?array $status = null,
        ?bool $autoRenew = null,
        ?int $autoRenewPeriod = null,
    ) {
        // a property the caller did not set stays unset - never the spec's `default`, which
        // is what the api applies to a property it is not sent; the setter's doc names it
        $this->container['registrant'] ??= null;
        $this->container['contacts'] ??= null;
        $this->container['ns'] ??= null;
        $this->container['keyData'] ??= null;
        $this->container['dsData'] ??= null;
        $this->container['authcode'] ??= null;
        $this->container['status'] ??= null;
        $this->container['autoRenew'] ??= null;
        $this->container['autoRenewPeriod'] ??= null;
        if ($registrant !== null) {
            $this->setRegistrant($registrant);
        }
        if ($contacts !== null) {
            $this->setContacts($contacts);
        }
        if ($ns !== null) {
            $this->setNs($ns);
        }
        if ($keyData !== null) {
            $this->setKeyData($keyData);
        }
        if ($dsData !== null) {
            $this->setDsData($dsData);
        }
        if ($authcode !== null) {
            $this->setAuthcode($authcode);
        }
        if ($status !== null) {
            $this->setStatus($status);
        }
        if ($autoRenew !== null) {
            $this->setAutoRenew($autoRenew);
        }
        if ($autoRenewPeriod !== null) {
            $this->setAutoRenewPeriod($autoRenewPeriod);
        }
    }


    /**
     * @return string|null
     */
    public function getRegistrant(): ?string
    {
        
        return $this->container['registrant'];
        
    }

    /**
     * Sets registrant; null unsets it, and it is not sent.
     *
     * @param string|null $registrant
     *
     * @return $this
     */
    public function setRegistrant(?string $registrant): static
    {
        if ($registrant === null) {
            // unset: left out of what is sent
            $this->container['registrant'] = null;
            return $this;
        }
        if ((mb_strlen($registrant) > 40)) {
            throw new InvalidArgumentException('invalid length for $registrant of AutoUpdateDomainCommand, must be smaller than or equal to 40.');
        }
        if ((mb_strlen($registrant) < 3)) {
            throw new InvalidArgumentException('invalid length for $registrant of AutoUpdateDomainCommand, must be bigger than or equal to 3.');
        }

        $this->container['registrant'] = $registrant;

        return $this;
    }

    /**
     * @return \RealtimeRegister\Model\DomainContact[]|null
     */
    public function getContacts(): ?array
    {
        
        return $this->container['contacts'];
        
    }

    /**
     * Sets contacts; null unsets it, and it is not sent.
     *
     * @param \RealtimeRegister\Model\DomainContact[]|null $contacts
     *
     * @return $this
     */
    public function setContacts(?array $contacts): static
    {
        if ($contacts === null) {
            // unset: left out of what is sent
            $this->container['contacts'] = null;
            return $this;
        }

        $this->container['contacts'] = $contacts;

        return $this;
    }

    /**
     * List of name servers to use for the domain name
     *
     * @return string[]|null
     */
    public function getNs(): ?array
    {
        
        return $this->container['ns'];
        
    }

    /**
     * Sets ns; null unsets it, and it is not sent.
     *
     * @param string[]|null $ns List of name servers to use for the domain name
     *
     * @return $this
     */
    public function setNs(?array $ns): static
    {
        if ($ns === null) {
            // unset: left out of what is sent
            $this->container['ns'] = null;
            return $this;
        }
        if ((count($ns) > 13)) {
            throw new InvalidArgumentException('invalid value for $ns of AutoUpdateDomainCommand, number of items must be less than or equal to 13.');
        }
        $this->container['ns'] = $ns;

        return $this;
    }

    /**
     * @return \RealtimeRegister\Model\DomainCommandKeyData[]|null
     */
    public function getKeyData(): ?array
    {
        
        return $this->container['keyData'];
        
    }

    /**
     * Sets keyData; null unsets it, and it is not sent.
     *
     * @param \RealtimeRegister\Model\DomainCommandKeyData[]|null $keyData
     *
     * @return $this
     */
    public function setKeyData(?array $keyData): static
    {
        if ($keyData === null) {
            // unset: left out of what is sent
            $this->container['keyData'] = null;
            return $this;
        }
        $this->container['keyData'] = $keyData;

        return $this;
    }

    /**
     * @return \RealtimeRegister\Model\DomainCommandDsData[]|null
     */
    public function getDsData(): ?array
    {
        
        return $this->container['dsData'];
        
    }

    /**
     * Sets dsData; null unsets it, and it is not sent.
     *
     * @param \RealtimeRegister\Model\DomainCommandDsData[]|null $dsData
     *
     * @return $this
     */
    public function setDsData(?array $dsData): static
    {
        if ($dsData === null) {
            // unset: left out of what is sent
            $this->container['dsData'] = null;
            return $this;
        }

        $this->container['dsData'] = $dsData;

        return $this;
    }

    /**
     * @return string|null
     */
    public function getAuthcode(): ?string
    {
        
        return $this->container['authcode'];
        
    }

    /**
     * Sets authcode; null unsets it, and it is not sent.
     *
     * @param string|null $authcode
     *
     * @return $this
     */
    public function setAuthcode(?string $authcode): static
    {
        if ($authcode === null) {
            // unset: left out of what is sent
            $this->container['authcode'] = null;
            return $this;
        }
        $this->container['authcode'] = $authcode;

        return $this;
    }

    /**
     * @return \RealtimeRegister\Model\DomainStatus[]|null
     */
    public function getStatus(): ?array
    {
        
        return $this->container['status'];
        
    }

    /**
     * Sets status; null unsets it, and it is not sent.
     *
     * @param \RealtimeRegister\Model\DomainStatus[]|null $status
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

        if ((count($status) < 1)) {
            throw new InvalidArgumentException('invalid length for $status of AutoUpdateDomainCommand, number of items must be greater than or equal to 1.');
        }
        $this->container['status'] = $status;

        return $this;
    }

    /**
     * @return bool|null
     */
    public function getAutoRenew(): ?bool
    {
        
        return $this->container['autoRenew'];
        
    }

    /**
     * Sets autoRenew; null unsets it, and it is not sent.
     *
     * @param bool|null $autoRenew
     *
     * @return $this
     */
    public function setAutoRenew(?bool $autoRenew): static
    {
        if ($autoRenew === null) {
            // unset: left out of what is sent
            $this->container['autoRenew'] = null;
            return $this;
        }
        $this->container['autoRenew'] = $autoRenew;

        return $this;
    }

    /**
     * Auto renewal period in months
     *
     * @return int|null
     */
    public function getAutoRenewPeriod(): ?int
    {
        
        return $this->container['autoRenewPeriod'];
        
    }

    /**
     * Sets autoRenewPeriod; null unsets it, and it is not sent.
     *
     * @param int|null $autoRenewPeriod Auto renewal period in months
     *
     * @return $this
     */
    public function setAutoRenewPeriod(?int $autoRenewPeriod): static
    {
        if ($autoRenewPeriod === null) {
            // unset: left out of what is sent
            $this->container['autoRenewPeriod'] = null;
            return $this;
        }
        if (($autoRenewPeriod < 1)) {
            throw new InvalidArgumentException('invalid value for $autoRenewPeriod of AutoUpdateDomainCommand, must be bigger than or equal to 1.');
        }

        $this->container['autoRenewPeriod'] = $autoRenewPeriod;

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


