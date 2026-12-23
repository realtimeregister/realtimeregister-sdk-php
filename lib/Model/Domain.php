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
 * A domain and its registration details.
 */
class Domain implements ModelInterface, JsonSerializable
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
    protected static string $openAPIModelName = 'Domain';

    /**
     * Array of property to type mappings. Used for (de)serialization
     *
     * @var array<string, string>
     */
    protected static array $openAPITypes = [
        'domainName' => 'string',
        'contacts' => '\RealtimeRegister\Model\DomainContact[]',
        'keyData' => '\RealtimeRegister\Model\KeyData[]',
        'dsData' => '\RealtimeRegister\Model\DsData[]',
        'roid' => 'string',
        'status' => '\RealtimeRegister\Model\DomainStatus[]',
        'authcode' => 'string',
        'createdDate' => '\DateTime',
        'lastWdrpNotificationDate' => '\DateTime',
        'lastErrpNotificationDate' => '\DateTime',
        'updatedDate' => '\DateTime',
        'expiryDate' => '\DateTime',
        'languageCode' => 'string',
        'autoRenew' => 'bool',
        'privacyContactId' => 'string',
        'autoRenewPeriod' => 'int',
        'premiumCategory' => 'string',
        'zone' => '\RealtimeRegister\Model\DomainZone',
        'registrant' => 'string',
        'ns' => 'string[]',
        'childHosts' => 'string[]',
        'registryAccount' => 'string',
        'registry' => 'string',
        'customer' => 'string',
        'privacyProtect' => 'bool',
        'premium' => 'bool',
        'gateway' => 'bool'
    ];

    /**
     * Array of property to format mappings. Used for (de)serialization
     *
     * @var array<string, string|null>
     */
    protected static array $openAPIFormats = [
        'domainName' => null,
        'contacts' => null,
        'keyData' => null,
        'dsData' => null,
        'roid' => null,
        'status' => null,
        'authcode' => null,
        'createdDate' => 'date-time',
        'lastWdrpNotificationDate' => 'date-time',
        'lastErrpNotificationDate' => 'date-time',
        'updatedDate' => 'date-time',
        'expiryDate' => 'date-time',
        'languageCode' => null,
        'autoRenew' => null,
        'privacyContactId' => null,
        'autoRenewPeriod' => 'int32',
        'premiumCategory' => null,
        'zone' => null,
        'registrant' => null,
        'ns' => null,
        'childHosts' => null,
        'registryAccount' => null,
        'registry' => null,
        'customer' => null,
        'privacyProtect' => null,
        'premium' => null,
        'gateway' => null
    ];

    /**
     * Array of nullable properties. Used for (de)serialization
     *
     * @var array<string, bool>
     */
    protected static array $openAPINullables = [
        'domainName' => false,
        'contacts' => false,
        'keyData' => false,
        'dsData' => false,
        'roid' => false,
        'status' => false,
        'authcode' => false,
        'createdDate' => false,
        'lastWdrpNotificationDate' => false,
        'lastErrpNotificationDate' => false,
        'updatedDate' => false,
        'expiryDate' => false,
        'languageCode' => false,
        'autoRenew' => false,
        'privacyContactId' => false,
        'autoRenewPeriod' => false,
        'premiumCategory' => false,
        'zone' => false,
        'registrant' => false,
        'ns' => false,
        'childHosts' => false,
        'registryAccount' => false,
        'registry' => false,
        'customer' => false,
        'privacyProtect' => false,
        'premium' => false,
        'gateway' => false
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
        'domainName',
        'status',
        'createdDate',
        'autoRenew',
        'autoRenewPeriod',
        'registrant',
        'registry',
        'customer',
        'privacyProtect',
        'premium',
        'gateway',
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
        'domainName' => 'domainName',
        'contacts' => 'contacts',
        'keyData' => 'keyData',
        'dsData' => 'dsData',
        'roid' => 'roid',
        'status' => 'status',
        'authcode' => 'authcode',
        'createdDate' => 'createdDate',
        'lastWdrpNotificationDate' => 'lastWdrpNotificationDate',
        'lastErrpNotificationDate' => 'lastErrpNotificationDate',
        'updatedDate' => 'updatedDate',
        'expiryDate' => 'expiryDate',
        'languageCode' => 'languageCode',
        'autoRenew' => 'autoRenew',
        'privacyContactId' => 'privacyContactId',
        'autoRenewPeriod' => 'autoRenewPeriod',
        'premiumCategory' => 'premiumCategory',
        'zone' => 'zone',
        'registrant' => 'registrant',
        'ns' => 'ns',
        'childHosts' => 'childHosts',
        'registryAccount' => 'registryAccount',
        'registry' => 'registry',
        'customer' => 'customer',
        'privacyProtect' => 'privacyProtect',
        'premium' => 'premium',
        'gateway' => 'gateway'
    ];

    /**
     * Array of attributes to setter functions (for deserialization of responses)
     *
     * @var array<string, string>
     */
    protected static array $setters = [
        'domainName' => 'setDomainName',
        'contacts' => 'setContacts',
        'keyData' => 'setKeyData',
        'dsData' => 'setDsData',
        'roid' => 'setRoid',
        'status' => 'setStatus',
        'authcode' => 'setAuthcode',
        'createdDate' => 'setCreatedDate',
        'lastWdrpNotificationDate' => 'setLastWdrpNotificationDate',
        'lastErrpNotificationDate' => 'setLastErrpNotificationDate',
        'updatedDate' => 'setUpdatedDate',
        'expiryDate' => 'setExpiryDate',
        'languageCode' => 'setLanguageCode',
        'autoRenew' => 'setAutoRenew',
        'privacyContactId' => 'setPrivacyContactId',
        'autoRenewPeriod' => 'setAutoRenewPeriod',
        'premiumCategory' => 'setPremiumCategory',
        'zone' => 'setZone',
        'registrant' => 'setRegistrant',
        'ns' => 'setNs',
        'childHosts' => 'setChildHosts',
        'registryAccount' => 'setRegistryAccount',
        'registry' => 'setRegistry',
        'customer' => 'setCustomer',
        'privacyProtect' => 'setPrivacyProtect',
        'premium' => 'setPremium',
        'gateway' => 'setGateway'
    ];

    /**
     * Array of attributes to getter functions (for serialization of requests)
     *
     * @var array<string, string>
     */
    protected static array $getters = [
        'domainName' => 'getDomainName',
        'contacts' => 'getContacts',
        'keyData' => 'getKeyData',
        'dsData' => 'getDsData',
        'roid' => 'getRoid',
        'status' => 'getStatus',
        'authcode' => 'getAuthcode',
        'createdDate' => 'getCreatedDate',
        'lastWdrpNotificationDate' => 'getLastWdrpNotificationDate',
        'lastErrpNotificationDate' => 'getLastErrpNotificationDate',
        'updatedDate' => 'getUpdatedDate',
        'expiryDate' => 'getExpiryDate',
        'languageCode' => 'getLanguageCode',
        'autoRenew' => 'getAutoRenew',
        'privacyContactId' => 'getPrivacyContactId',
        'autoRenewPeriod' => 'getAutoRenewPeriod',
        'premiumCategory' => 'getPremiumCategory',
        'zone' => 'getZone',
        'registrant' => 'getRegistrant',
        'ns' => 'getNs',
        'childHosts' => 'getChildHosts',
        'registryAccount' => 'getRegistryAccount',
        'registry' => 'getRegistry',
        'customer' => 'getCustomer',
        'privacyProtect' => 'getPrivacyProtect',
        'premium' => 'getPremium',
        'gateway' => 'getGateway'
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
     * Pass what to set by name - `new Domain(domainName: ...)` - and leave out what
     * stays unset: a property left unset is not sent, a getter of an unset one returns null
     * (or, for one the api always sends, throws a LogicException). Each value goes through
     * its setter, which checks it.
     *
     * @param string|null $domainName The domain name
     * @param \RealtimeRegister\Model\DomainContact[]|null $contacts Domain contacts and their role
     * @param \RealtimeRegister\Model\KeyData[]|null $keyData DNSSEC Key data for domain
     * @param \RealtimeRegister\Model\DsData[]|null $dsData DNSSEC DS data for domain
     * @param string|null $roid _Gateway_: The registry Repository Object Identifier
     * @param \RealtimeRegister\Model\DomainStatus[]|null $status The domain status
     * @param string|null $authcode The auth code of the domain name
     * @param \DateTimeInterface|null $createdDate The date the domain was created
     * @param \DateTimeInterface|null $lastWdrpNotificationDate _Gateway_: The last WDRP notification date
     * @param \DateTimeInterface|null $lastErrpNotificationDate _Gateway_: The last ERRP notification date
     * @param \DateTimeInterface|null $updatedDate The date the domain was last updated
     * @param \DateTimeInterface|null $expiryDate The expiry date of the domain name, absent when the registry did not provide one
     * @param string|null $languageCode For IDN domains, the TLD specific language code of the domain name
     * @param bool|null $autoRenew If set to False, the domain will not be auto renewed upon expiration
     * @param string|null $privacyContactId _Gateway_: The ID of the privacy contact at the registry for this domain when applicable
     * @param int|null $autoRenewPeriod Auto renewal period in months
     * @param string|null $premiumCategory _Gateway_: The premium category the domain is assigned to at the registry
     * @param \RealtimeRegister\Model\DomainZone|null $zone
     * @param string|null $registrant The handle of the registrant contact
     * @param string[]|null $ns List of name servers used by the domain name
     * @param string[]|null $childHosts List of child hosts created under the domain name
     * @param string|null $registryAccount _Gateway_: The registry account the domain name is in
     * @param string|null $registry The registry of the domain name
     * @param string|null $customer The customer handle
     * @param bool|null $privacyProtect Privacy protect enabled
     * @param bool|null $premium If set to True, the domain is a premium domain where extra fees apply
     * @param bool|null $gateway If set to True, the domain registered trough the gateway service
     */
    public function __construct(
        ?string $domainName = null,
        ?array $contacts = null,
        ?array $keyData = null,
        ?array $dsData = null,
        ?string $roid = null,
        ?array $status = null,
        ?string $authcode = null,
        ?\DateTimeInterface $createdDate = null,
        ?\DateTimeInterface $lastWdrpNotificationDate = null,
        ?\DateTimeInterface $lastErrpNotificationDate = null,
        ?\DateTimeInterface $updatedDate = null,
        ?\DateTimeInterface $expiryDate = null,
        ?string $languageCode = null,
        ?bool $autoRenew = null,
        ?string $privacyContactId = null,
        ?int $autoRenewPeriod = null,
        ?string $premiumCategory = null,
        ?\RealtimeRegister\Model\DomainZone $zone = null,
        ?string $registrant = null,
        ?array $ns = null,
        ?array $childHosts = null,
        ?string $registryAccount = null,
        ?string $registry = null,
        ?string $customer = null,
        ?bool $privacyProtect = null,
        ?bool $premium = null,
        ?bool $gateway = null,
    ) {
        // a property the caller did not set stays unset - never the spec's `default`, which
        // is what the api applies to a property it is not sent; the setter's doc names it
        $this->container['domainName'] ??= null;
        $this->container['contacts'] ??= null;
        $this->container['keyData'] ??= null;
        $this->container['dsData'] ??= null;
        $this->container['roid'] ??= null;
        $this->container['status'] ??= null;
        $this->container['authcode'] ??= null;
        $this->container['createdDate'] ??= null;
        $this->container['lastWdrpNotificationDate'] ??= null;
        $this->container['lastErrpNotificationDate'] ??= null;
        $this->container['updatedDate'] ??= null;
        $this->container['expiryDate'] ??= null;
        $this->container['languageCode'] ??= null;
        $this->container['autoRenew'] ??= null;
        $this->container['privacyContactId'] ??= null;
        $this->container['autoRenewPeriod'] ??= null;
        $this->container['premiumCategory'] ??= null;
        $this->container['zone'] ??= null;
        $this->container['registrant'] ??= null;
        $this->container['ns'] ??= null;
        $this->container['childHosts'] ??= null;
        $this->container['registryAccount'] ??= null;
        $this->container['registry'] ??= null;
        $this->container['customer'] ??= null;
        $this->container['privacyProtect'] ??= null;
        $this->container['premium'] ??= null;
        $this->container['gateway'] ??= null;
        if ($domainName !== null) {
            $this->setDomainName($domainName);
        }
        if ($contacts !== null) {
            $this->setContacts($contacts);
        }
        if ($keyData !== null) {
            $this->setKeyData($keyData);
        }
        if ($dsData !== null) {
            $this->setDsData($dsData);
        }
        if ($roid !== null) {
            $this->setRoid($roid);
        }
        if ($status !== null) {
            $this->setStatus($status);
        }
        if ($authcode !== null) {
            $this->setAuthcode($authcode);
        }
        if ($createdDate !== null) {
            $this->setCreatedDate($createdDate);
        }
        if ($lastWdrpNotificationDate !== null) {
            $this->setLastWdrpNotificationDate($lastWdrpNotificationDate);
        }
        if ($lastErrpNotificationDate !== null) {
            $this->setLastErrpNotificationDate($lastErrpNotificationDate);
        }
        if ($updatedDate !== null) {
            $this->setUpdatedDate($updatedDate);
        }
        if ($expiryDate !== null) {
            $this->setExpiryDate($expiryDate);
        }
        if ($languageCode !== null) {
            $this->setLanguageCode($languageCode);
        }
        if ($autoRenew !== null) {
            $this->setAutoRenew($autoRenew);
        }
        if ($privacyContactId !== null) {
            $this->setPrivacyContactId($privacyContactId);
        }
        if ($autoRenewPeriod !== null) {
            $this->setAutoRenewPeriod($autoRenewPeriod);
        }
        if ($premiumCategory !== null) {
            $this->setPremiumCategory($premiumCategory);
        }
        if ($zone !== null) {
            $this->setZone($zone);
        }
        if ($registrant !== null) {
            $this->setRegistrant($registrant);
        }
        if ($ns !== null) {
            $this->setNs($ns);
        }
        if ($childHosts !== null) {
            $this->setChildHosts($childHosts);
        }
        if ($registryAccount !== null) {
            $this->setRegistryAccount($registryAccount);
        }
        if ($registry !== null) {
            $this->setRegistry($registry);
        }
        if ($customer !== null) {
            $this->setCustomer($customer);
        }
        if ($privacyProtect !== null) {
            $this->setPrivacyProtect($privacyProtect);
        }
        if ($premium !== null) {
            $this->setPremium($premium);
        }
        if ($gateway !== null) {
            $this->setGateway($gateway);
        }
    }


    /**
     * The domain name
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
     * @param string $domainName The domain name
     *
     * @return $this
     */
    public function setDomainName(string $domainName): static
    {
        if ($domainName === null) {
            throw new InvalidArgumentException('domainName of ' . static::$openAPIModelName . ' cannot be null');
        }
        if ((mb_strlen($domainName) > 255)) {
            throw new InvalidArgumentException('invalid length for $domainName of Domain, must be smaller than or equal to 255.');
        }
        if ((mb_strlen($domainName) < 3)) {
            throw new InvalidArgumentException('invalid length for $domainName of Domain, must be bigger than or equal to 3.');
        }

        $this->container['domainName'] = $domainName;

        return $this;
    }

    /**
     * Domain contacts and their role
     *
     * @return \RealtimeRegister\Model\DomainContact[]|null
     */
    public function getContacts(): ?array
    {
        
        return $this->container['contacts'];
        
    }

    /**
     * Sets contacts; null unsets it, and it is not sent.
     *
     * @param \RealtimeRegister\Model\DomainContact[]|null $contacts Domain contacts and their role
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
     * DNSSEC Key data for domain
     *
     * @return \RealtimeRegister\Model\KeyData[]|null
     */
    public function getKeyData(): ?array
    {
        
        return $this->container['keyData'];
        
    }

    /**
     * Sets keyData; null unsets it, and it is not sent.
     *
     * @param \RealtimeRegister\Model\KeyData[]|null $keyData DNSSEC Key data for domain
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
     * DNSSEC DS data for domain
     *
     * @return \RealtimeRegister\Model\DsData[]|null
     */
    public function getDsData(): ?array
    {
        
        return $this->container['dsData'];
        
    }

    /**
     * Sets dsData; null unsets it, and it is not sent.
     *
     * @param \RealtimeRegister\Model\DsData[]|null $dsData DNSSEC DS data for domain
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
     * _Gateway_: The registry Repository Object Identifier
     *
     * @return string|null
     */
    public function getRoid(): ?string
    {
        
        return $this->container['roid'];
        
    }

    /**
     * Sets roid; null unsets it, and it is not sent.
     *
     * @param string|null $roid _Gateway_: The registry Repository Object Identifier
     *
     * @return $this
     */
    public function setRoid(?string $roid): static
    {
        if ($roid === null) {
            // unset: left out of what is sent
            $this->container['roid'] = null;
            return $this;
        }
        $this->container['roid'] = $roid;

        return $this;
    }

    /**
     * The domain status
     *
     * @return \RealtimeRegister\Model\DomainStatus[]
     * @throws \LogicException when the model holds no status, which only a model built
     *         without it can lack
     */
    public function getStatus(): array
    {
        
        return $this->container['status'] ?? throw new \LogicException(sprintf('this %s holds no status, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets status.
     *
     * @param \RealtimeRegister\Model\DomainStatus[] $status The domain status
     *
     * @return $this
     */
    public function setStatus(array $status): static
    {
        if ($status === null) {
            throw new InvalidArgumentException('status of ' . static::$openAPIModelName . ' cannot be null');
        }

        $this->container['status'] = $status;

        return $this;
    }

    /**
     * The auth code of the domain name
     *
     * @return string|null
     */
    public function getAuthcode(): ?string
    {
        
        return $this->container['authcode'];
        
    }

    /**
     * Sets authcode; null unsets it, and it is not sent.
     *
     * @param string|null $authcode The auth code of the domain name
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
     * The date the domain was created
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
     * @param \DateTimeInterface $createdDate The date the domain was created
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
     * _Gateway_: The last WDRP notification date
     *
     * @return \DateTimeImmutable|null
     */
    public function getLastWdrpNotificationDate(): ?\DateTimeImmutable
    {
        
        return $this->container['lastWdrpNotificationDate'];
        
    }

    /**
     * Sets lastWdrpNotificationDate; null unsets it, and it is not sent.
     *
     * @param \DateTimeInterface|null $lastWdrpNotificationDate _Gateway_: The last WDRP notification date
     *
     * @return $this
     */
    public function setLastWdrpNotificationDate(?\DateTimeInterface $lastWdrpNotificationDate): static
    {
        if ($lastWdrpNotificationDate === null) {
            // unset: left out of what is sent
            $this->container['lastWdrpNotificationDate'] = null;
            return $this;
        }
        // kept immutable: a caller's \DateTime changed later does not change this model
        $lastWdrpNotificationDate = $lastWdrpNotificationDate === null ? null : \DateTimeImmutable::createFromInterface($lastWdrpNotificationDate);
        $this->container['lastWdrpNotificationDate'] = $lastWdrpNotificationDate;

        return $this;
    }

    /**
     * _Gateway_: The last ERRP notification date
     *
     * @return \DateTimeImmutable|null
     */
    public function getLastErrpNotificationDate(): ?\DateTimeImmutable
    {
        
        return $this->container['lastErrpNotificationDate'];
        
    }

    /**
     * Sets lastErrpNotificationDate; null unsets it, and it is not sent.
     *
     * @param \DateTimeInterface|null $lastErrpNotificationDate _Gateway_: The last ERRP notification date
     *
     * @return $this
     */
    public function setLastErrpNotificationDate(?\DateTimeInterface $lastErrpNotificationDate): static
    {
        if ($lastErrpNotificationDate === null) {
            // unset: left out of what is sent
            $this->container['lastErrpNotificationDate'] = null;
            return $this;
        }
        // kept immutable: a caller's \DateTime changed later does not change this model
        $lastErrpNotificationDate = $lastErrpNotificationDate === null ? null : \DateTimeImmutable::createFromInterface($lastErrpNotificationDate);
        $this->container['lastErrpNotificationDate'] = $lastErrpNotificationDate;

        return $this;
    }

    /**
     * The date the domain was last updated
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
     * @param \DateTimeInterface|null $updatedDate The date the domain was last updated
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
     * The expiry date of the domain name, absent when the registry did not provide one
     *
     * @return \DateTimeImmutable|null
     */
    public function getExpiryDate(): ?\DateTimeImmutable
    {
        
        return $this->container['expiryDate'];
        
    }

    /**
     * Sets expiryDate; null unsets it, and it is not sent.
     *
     * @param \DateTimeInterface|null $expiryDate The expiry date of the domain name, absent when the registry did not provide one
     *
     * @return $this
     */
    public function setExpiryDate(?\DateTimeInterface $expiryDate): static
    {
        if ($expiryDate === null) {
            // unset: left out of what is sent
            $this->container['expiryDate'] = null;
            return $this;
        }
        // kept immutable: a caller's \DateTime changed later does not change this model
        $expiryDate = $expiryDate === null ? null : \DateTimeImmutable::createFromInterface($expiryDate);
        $this->container['expiryDate'] = $expiryDate;

        return $this;
    }

    /**
     * For IDN domains, the TLD specific language code of the domain name
     *
     * @return string|null
     */
    public function getLanguageCode(): ?string
    {
        
        return $this->container['languageCode'];
        
    }

    /**
     * Sets languageCode; null unsets it, and it is not sent.
     *
     * @param string|null $languageCode For IDN domains, the TLD specific language code of the domain name
     *
     * @return $this
     */
    public function setLanguageCode(?string $languageCode): static
    {
        if ($languageCode === null) {
            // unset: left out of what is sent
            $this->container['languageCode'] = null;
            return $this;
        }
        $this->container['languageCode'] = $languageCode;

        return $this;
    }

    /**
     * If set to False, the domain will not be auto renewed upon expiration
     *
     * @return bool
     * @throws \LogicException when the model holds no autoRenew, which only a model built
     *         without it can lack
     */
    public function getAutoRenew(): bool
    {
        
        return $this->container['autoRenew'] ?? throw new \LogicException(sprintf('this %s holds no autoRenew, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets autoRenew.
     *
     * @param bool $autoRenew If set to False, the domain will not be auto renewed upon expiration
     *
     * @return $this
     */
    public function setAutoRenew(bool $autoRenew): static
    {
        if ($autoRenew === null) {
            throw new InvalidArgumentException('autoRenew of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['autoRenew'] = $autoRenew;

        return $this;
    }

    /**
     * _Gateway_: The ID of the privacy contact at the registry for this domain when applicable
     *
     * @return string|null
     */
    public function getPrivacyContactId(): ?string
    {
        
        return $this->container['privacyContactId'];
        
    }

    /**
     * Sets privacyContactId; null unsets it, and it is not sent.
     *
     * @param string|null $privacyContactId _Gateway_: The ID of the privacy contact at the registry for this domain when applicable
     *
     * @return $this
     */
    public function setPrivacyContactId(?string $privacyContactId): static
    {
        if ($privacyContactId === null) {
            // unset: left out of what is sent
            $this->container['privacyContactId'] = null;
            return $this;
        }
        $this->container['privacyContactId'] = $privacyContactId;

        return $this;
    }

    /**
     * Auto renewal period in months
     *
     * @return int
     * @throws \LogicException when the model holds no autoRenewPeriod, which only a model built
     *         without it can lack
     */
    public function getAutoRenewPeriod(): int
    {
        
        return $this->container['autoRenewPeriod'] ?? throw new \LogicException(sprintf('this %s holds no autoRenewPeriod, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets autoRenewPeriod.
     *
     * @param int $autoRenewPeriod Auto renewal period in months
     *
     * @return $this
     */
    public function setAutoRenewPeriod(int $autoRenewPeriod): static
    {
        if ($autoRenewPeriod === null) {
            throw new InvalidArgumentException('autoRenewPeriod of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['autoRenewPeriod'] = $autoRenewPeriod;

        return $this;
    }

    /**
     * _Gateway_: The premium category the domain is assigned to at the registry
     *
     * @return string|null
     */
    public function getPremiumCategory(): ?string
    {
        
        return $this->container['premiumCategory'];
        
    }

    /**
     * Sets premiumCategory; null unsets it, and it is not sent.
     *
     * @param string|null $premiumCategory _Gateway_: The premium category the domain is assigned to at the registry
     *
     * @return $this
     */
    public function setPremiumCategory(?string $premiumCategory): static
    {
        if ($premiumCategory === null) {
            // unset: left out of what is sent
            $this->container['premiumCategory'] = null;
            return $this;
        }
        $this->container['premiumCategory'] = $premiumCategory;

        return $this;
    }

    /**
     * @return \RealtimeRegister\Model\DomainZone|null
     */
    public function getZone(): ?\RealtimeRegister\Model\DomainZone
    {
        
        return $this->container['zone'];
        
    }

    /**
     * Sets zone; null unsets it, and it is not sent.
     *
     * @param \RealtimeRegister\Model\DomainZone|null $zone
     *
     * @return $this
     */
    public function setZone(?\RealtimeRegister\Model\DomainZone $zone): static
    {
        if ($zone === null) {
            // unset: left out of what is sent
            $this->container['zone'] = null;
            return $this;
        }
        $this->container['zone'] = $zone;

        return $this;
    }

    /**
     * The handle of the registrant contact
     *
     * @return string
     * @throws \LogicException when the model holds no registrant, which only a model built
     *         without it can lack
     */
    public function getRegistrant(): string
    {
        
        return $this->container['registrant'] ?? throw new \LogicException(sprintf('this %s holds no registrant, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets registrant.
     *
     * @param string $registrant The handle of the registrant contact
     *
     * @return $this
     */
    public function setRegistrant(string $registrant): static
    {
        if ($registrant === null) {
            throw new InvalidArgumentException('registrant of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['registrant'] = $registrant;

        return $this;
    }

    /**
     * List of name servers used by the domain name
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
     * @param string[]|null $ns List of name servers used by the domain name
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
        $this->container['ns'] = $ns;

        return $this;
    }

    /**
     * List of child hosts created under the domain name
     *
     * @return string[]|null
     */
    public function getChildHosts(): ?array
    {
        
        return $this->container['childHosts'];
        
    }

    /**
     * Sets childHosts; null unsets it, and it is not sent.
     *
     * @param string[]|null $childHosts List of child hosts created under the domain name
     *
     * @return $this
     */
    public function setChildHosts(?array $childHosts): static
    {
        if ($childHosts === null) {
            // unset: left out of what is sent
            $this->container['childHosts'] = null;
            return $this;
        }

        $this->container['childHosts'] = $childHosts;

        return $this;
    }

    /**
     * _Gateway_: The registry account the domain name is in
     *
     * @return string|null
     */
    public function getRegistryAccount(): ?string
    {
        
        return $this->container['registryAccount'];
        
    }

    /**
     * Sets registryAccount; null unsets it, and it is not sent.
     *
     * @param string|null $registryAccount _Gateway_: The registry account the domain name is in
     *
     * @return $this
     */
    public function setRegistryAccount(?string $registryAccount): static
    {
        if ($registryAccount === null) {
            // unset: left out of what is sent
            $this->container['registryAccount'] = null;
            return $this;
        }
        $this->container['registryAccount'] = $registryAccount;

        return $this;
    }

    /**
     * The registry of the domain name
     *
     * @return string
     * @throws \LogicException when the model holds no registry, which only a model built
     *         without it can lack
     */
    public function getRegistry(): string
    {
        
        return $this->container['registry'] ?? throw new \LogicException(sprintf('this %s holds no registry, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets registry.
     *
     * @param string $registry The registry of the domain name
     *
     * @return $this
     */
    public function setRegistry(string $registry): static
    {
        if ($registry === null) {
            throw new InvalidArgumentException('registry of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['registry'] = $registry;

        return $this;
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
        $this->container['customer'] = $customer;

        return $this;
    }

    /**
     * Privacy protect enabled
     *
     * @return bool
     * @throws \LogicException when the model holds no privacyProtect, which only a model built
     *         without it can lack
     */
    public function getPrivacyProtect(): bool
    {
        
        return $this->container['privacyProtect'] ?? throw new \LogicException(sprintf('this %s holds no privacyProtect, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets privacyProtect.
     *
     * @param bool $privacyProtect Privacy protect enabled
     *
     * @return $this
     */
    public function setPrivacyProtect(bool $privacyProtect): static
    {
        if ($privacyProtect === null) {
            throw new InvalidArgumentException('privacyProtect of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['privacyProtect'] = $privacyProtect;

        return $this;
    }

    /**
     * If set to True, the domain is a premium domain where extra fees apply
     *
     * @return bool
     * @throws \LogicException when the model holds no premium, which only a model built
     *         without it can lack
     */
    public function getPremium(): bool
    {
        
        return $this->container['premium'] ?? throw new \LogicException(sprintf('this %s holds no premium, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets premium.
     *
     * @param bool $premium If set to True, the domain is a premium domain where extra fees apply
     *
     * @return $this
     */
    public function setPremium(bool $premium): static
    {
        if ($premium === null) {
            throw new InvalidArgumentException('premium of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['premium'] = $premium;

        return $this;
    }

    /**
     * If set to True, the domain registered trough the gateway service
     *
     * @return bool
     * @throws \LogicException when the model holds no gateway, which only a model built
     *         without it can lack
     */
    public function getGateway(): bool
    {
        
        return $this->container['gateway'] ?? throw new \LogicException(sprintf('this %s holds no gateway, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets gateway.
     *
     * @param bool $gateway If set to True, the domain registered trough the gateway service
     *
     * @return $this
     */
    public function setGateway(bool $gateway): static
    {
        if ($gateway === null) {
            throw new InvalidArgumentException('gateway of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['gateway'] = $gateway;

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


