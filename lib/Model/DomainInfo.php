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
 * A domain as known at the registry
 */
class DomainInfo implements ModelInterface, JsonSerializable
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
    protected static string $openAPIModelName = 'DomainInfo';

    /**
     * Array of property to type mappings. Used for (de)serialization
     *
     * @var array<string, string>
     */
    protected static array $openAPITypes = [
        'domainName' => 'string',
        'period' => 'int',
        'ns' => '\RealtimeRegister\Model\HostInfo[]',
        'childHosts' => '\RealtimeRegister\Model\HostInfo[]',
        'registryDomainId' => 'string',
        'createdDate' => '\DateTime',
        'expiryDate' => '\DateTime',
        'updatedDate' => '\DateTime',
        'transferDate' => '\DateTime',
        'lastOutgoingTransferDate' => '\DateTime',
        'lastIncomingTransferDate' => '\DateTime',
        'redemptionPeriodEndDate' => '\DateTime',
        'pendingDeletePeriodEndDate' => '\DateTime',
        'autoRenewGracePeriodEndDate' => '\DateTime',
        'renewGracePeriodEndDate' => '\DateTime',
        'addGracePeriodEndDate' => '\DateTime',
        'transferGracePeriodEndDate' => '\DateTime',
        'transferProhibitedPeriodEndDate' => '\DateTime',
        'registrar' => 'string',
        'lastRegistrar' => 'string',
        'status' => '\RealtimeRegister\Model\DomainStatus[]',
        'languageCode' => 'string',
        'autoRenew' => 'bool',
        'authCodeValidEndDate' => '\DateTime',
        'autoRenewPeriod' => 'int',
        'domainContacts' => '\RealtimeRegister\Model\DomainContactInfo[]',
        'registrant' => '\RealtimeRegister\Model\ContactInfo',
        'authcode' => 'string',
        'keyData' => '\RealtimeRegister\Model\KeyDataInfo[]'
    ];

    /**
     * Array of property to format mappings. Used for (de)serialization
     *
     * @var array<string, string|null>
     */
    protected static array $openAPIFormats = [
        'domainName' => null,
        'period' => 'int32',
        'ns' => null,
        'childHosts' => null,
        'registryDomainId' => null,
        'createdDate' => 'date-time',
        'expiryDate' => 'date-time',
        'updatedDate' => 'date-time',
        'transferDate' => 'date-time',
        'lastOutgoingTransferDate' => 'date-time',
        'lastIncomingTransferDate' => 'date-time',
        'redemptionPeriodEndDate' => 'date-time',
        'pendingDeletePeriodEndDate' => 'date-time',
        'autoRenewGracePeriodEndDate' => 'date-time',
        'renewGracePeriodEndDate' => 'date-time',
        'addGracePeriodEndDate' => 'date-time',
        'transferGracePeriodEndDate' => 'date-time',
        'transferProhibitedPeriodEndDate' => 'date-time',
        'registrar' => null,
        'lastRegistrar' => null,
        'status' => null,
        'languageCode' => null,
        'autoRenew' => null,
        'authCodeValidEndDate' => 'date-time',
        'autoRenewPeriod' => 'int32',
        'domainContacts' => null,
        'registrant' => null,
        'authcode' => null,
        'keyData' => null
    ];

    /**
     * Array of nullable properties. Used for (de)serialization
     *
     * @var array<string, bool>
     */
    protected static array $openAPINullables = [
        'domainName' => false,
        'period' => false,
        'ns' => false,
        'childHosts' => false,
        'registryDomainId' => false,
        'createdDate' => false,
        'expiryDate' => false,
        'updatedDate' => false,
        'transferDate' => false,
        'lastOutgoingTransferDate' => false,
        'lastIncomingTransferDate' => false,
        'redemptionPeriodEndDate' => false,
        'pendingDeletePeriodEndDate' => false,
        'autoRenewGracePeriodEndDate' => false,
        'renewGracePeriodEndDate' => false,
        'addGracePeriodEndDate' => false,
        'transferGracePeriodEndDate' => false,
        'transferProhibitedPeriodEndDate' => false,
        'registrar' => false,
        'lastRegistrar' => false,
        'status' => false,
        'languageCode' => false,
        'autoRenew' => false,
        'authCodeValidEndDate' => false,
        'autoRenewPeriod' => false,
        'domainContacts' => false,
        'registrant' => false,
        'authcode' => false,
        'keyData' => false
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
        'period' => 'period',
        'ns' => 'ns',
        'childHosts' => 'childHosts',
        'registryDomainId' => 'registryDomainId',
        'createdDate' => 'createdDate',
        'expiryDate' => 'expiryDate',
        'updatedDate' => 'updatedDate',
        'transferDate' => 'transferDate',
        'lastOutgoingTransferDate' => 'lastOutgoingTransferDate',
        'lastIncomingTransferDate' => 'lastIncomingTransferDate',
        'redemptionPeriodEndDate' => 'redemptionPeriodEndDate',
        'pendingDeletePeriodEndDate' => 'pendingDeletePeriodEndDate',
        'autoRenewGracePeriodEndDate' => 'autoRenewGracePeriodEndDate',
        'renewGracePeriodEndDate' => 'renewGracePeriodEndDate',
        'addGracePeriodEndDate' => 'addGracePeriodEndDate',
        'transferGracePeriodEndDate' => 'transferGracePeriodEndDate',
        'transferProhibitedPeriodEndDate' => 'transferProhibitedPeriodEndDate',
        'registrar' => 'registrar',
        'lastRegistrar' => 'lastRegistrar',
        'status' => 'status',
        'languageCode' => 'languageCode',
        'autoRenew' => 'autoRenew',
        'authCodeValidEndDate' => 'authCodeValidEndDate',
        'autoRenewPeriod' => 'autoRenewPeriod',
        'domainContacts' => 'domainContacts',
        'registrant' => 'registrant',
        'authcode' => 'authcode',
        'keyData' => 'keyData'
    ];

    /**
     * Array of attributes to setter functions (for deserialization of responses)
     *
     * @var array<string, string>
     */
    protected static array $setters = [
        'domainName' => 'setDomainName',
        'period' => 'setPeriod',
        'ns' => 'setNs',
        'childHosts' => 'setChildHosts',
        'registryDomainId' => 'setRegistryDomainId',
        'createdDate' => 'setCreatedDate',
        'expiryDate' => 'setExpiryDate',
        'updatedDate' => 'setUpdatedDate',
        'transferDate' => 'setTransferDate',
        'lastOutgoingTransferDate' => 'setLastOutgoingTransferDate',
        'lastIncomingTransferDate' => 'setLastIncomingTransferDate',
        'redemptionPeriodEndDate' => 'setRedemptionPeriodEndDate',
        'pendingDeletePeriodEndDate' => 'setPendingDeletePeriodEndDate',
        'autoRenewGracePeriodEndDate' => 'setAutoRenewGracePeriodEndDate',
        'renewGracePeriodEndDate' => 'setRenewGracePeriodEndDate',
        'addGracePeriodEndDate' => 'setAddGracePeriodEndDate',
        'transferGracePeriodEndDate' => 'setTransferGracePeriodEndDate',
        'transferProhibitedPeriodEndDate' => 'setTransferProhibitedPeriodEndDate',
        'registrar' => 'setRegistrar',
        'lastRegistrar' => 'setLastRegistrar',
        'status' => 'setStatus',
        'languageCode' => 'setLanguageCode',
        'autoRenew' => 'setAutoRenew',
        'authCodeValidEndDate' => 'setAuthCodeValidEndDate',
        'autoRenewPeriod' => 'setAutoRenewPeriod',
        'domainContacts' => 'setDomainContacts',
        'registrant' => 'setRegistrant',
        'authcode' => 'setAuthcode',
        'keyData' => 'setKeyData'
    ];

    /**
     * Array of attributes to getter functions (for serialization of requests)
     *
     * @var array<string, string>
     */
    protected static array $getters = [
        'domainName' => 'getDomainName',
        'period' => 'getPeriod',
        'ns' => 'getNs',
        'childHosts' => 'getChildHosts',
        'registryDomainId' => 'getRegistryDomainId',
        'createdDate' => 'getCreatedDate',
        'expiryDate' => 'getExpiryDate',
        'updatedDate' => 'getUpdatedDate',
        'transferDate' => 'getTransferDate',
        'lastOutgoingTransferDate' => 'getLastOutgoingTransferDate',
        'lastIncomingTransferDate' => 'getLastIncomingTransferDate',
        'redemptionPeriodEndDate' => 'getRedemptionPeriodEndDate',
        'pendingDeletePeriodEndDate' => 'getPendingDeletePeriodEndDate',
        'autoRenewGracePeriodEndDate' => 'getAutoRenewGracePeriodEndDate',
        'renewGracePeriodEndDate' => 'getRenewGracePeriodEndDate',
        'addGracePeriodEndDate' => 'getAddGracePeriodEndDate',
        'transferGracePeriodEndDate' => 'getTransferGracePeriodEndDate',
        'transferProhibitedPeriodEndDate' => 'getTransferProhibitedPeriodEndDate',
        'registrar' => 'getRegistrar',
        'lastRegistrar' => 'getLastRegistrar',
        'status' => 'getStatus',
        'languageCode' => 'getLanguageCode',
        'autoRenew' => 'getAutoRenew',
        'authCodeValidEndDate' => 'getAuthCodeValidEndDate',
        'autoRenewPeriod' => 'getAutoRenewPeriod',
        'domainContacts' => 'getDomainContacts',
        'registrant' => 'getRegistrant',
        'authcode' => 'getAuthcode',
        'keyData' => 'getKeyData'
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
     * Pass what to set by name - `new DomainInfo(domainName: ...)` - and leave out what
     * stays unset: a property left unset is not sent, a getter of an unset one returns null
     * (or, for one the api always sends, throws a LogicException). Each value goes through
     * its setter, which checks it.
     *
     * @param string|null $domainName Domain name
     * @param int|null $period The registration period of the domain in months
     * @param \RealtimeRegister\Model\HostInfo[]|null $ns Name servers
     * @param \RealtimeRegister\Model\HostInfo[]|null $childHosts Child hosts, some registries do not list all child hosts if there are many
     * @param string|null $registryDomainId Domain id at registry
     * @param \DateTimeInterface|null $createdDate Created date
     * @param \DateTimeInterface|null $expiryDate Expiry date
     * @param \DateTimeInterface|null $updatedDate Updated date
     * @param \DateTimeInterface|null $transferDate Transfer date
     * @param \DateTimeInterface|null $lastOutgoingTransferDate Last outgoing transfer date
     * @param \DateTimeInterface|null $lastIncomingTransferDate Last incoming transfer date
     * @param \DateTimeInterface|null $redemptionPeriodEndDate Redemption period end date
     * @param \DateTimeInterface|null $pendingDeletePeriodEndDate Pending delete period end date
     * @param \DateTimeInterface|null $autoRenewGracePeriodEndDate Auto renew grace period end date
     * @param \DateTimeInterface|null $renewGracePeriodEndDate Renew grace period end date
     * @param \DateTimeInterface|null $addGracePeriodEndDate Add grace period end date
     * @param \DateTimeInterface|null $transferGracePeriodEndDate Transfer grace period end date
     * @param \DateTimeInterface|null $transferProhibitedPeriodEndDate Transfer prohibited period end date
     * @param string|null $registrar Registrar which domain is registered with.
     * @param string|null $lastRegistrar Previous registrar which domain used to be registered with.
     * @param \RealtimeRegister\Model\DomainStatus[]|null $status The status of a domain
     * @param string|null $languageCode Languagecode of domain
     * @param bool|null $autoRenew Whether domain is being automatically renewed.
     * @param \DateTimeInterface|null $authCodeValidEndDate Authcode validity end date
     * @param int|null $autoRenewPeriod Auto renewal period in months
     * @param \RealtimeRegister\Model\DomainContactInfo[]|null $domainContacts Domain contacts
     * @param \RealtimeRegister\Model\ContactInfo|null $registrant Registrant contact
     * @param string|null $authcode Authcode of domain. When a invalid auth code is supplied but it is possible to query the domain we will do that, except when type=AUTHCODE on the request. This means the supplied auth code is only valid when the response contains the same auth code.
     * @param \RealtimeRegister\Model\KeyDataInfo[]|null $keyData Key data
     */
    public function __construct(
        ?string $domainName = null,
        ?int $period = null,
        ?array $ns = null,
        ?array $childHosts = null,
        ?string $registryDomainId = null,
        ?\DateTimeInterface $createdDate = null,
        ?\DateTimeInterface $expiryDate = null,
        ?\DateTimeInterface $updatedDate = null,
        ?\DateTimeInterface $transferDate = null,
        ?\DateTimeInterface $lastOutgoingTransferDate = null,
        ?\DateTimeInterface $lastIncomingTransferDate = null,
        ?\DateTimeInterface $redemptionPeriodEndDate = null,
        ?\DateTimeInterface $pendingDeletePeriodEndDate = null,
        ?\DateTimeInterface $autoRenewGracePeriodEndDate = null,
        ?\DateTimeInterface $renewGracePeriodEndDate = null,
        ?\DateTimeInterface $addGracePeriodEndDate = null,
        ?\DateTimeInterface $transferGracePeriodEndDate = null,
        ?\DateTimeInterface $transferProhibitedPeriodEndDate = null,
        ?string $registrar = null,
        ?string $lastRegistrar = null,
        ?array $status = null,
        ?string $languageCode = null,
        ?bool $autoRenew = null,
        ?\DateTimeInterface $authCodeValidEndDate = null,
        ?int $autoRenewPeriod = null,
        ?array $domainContacts = null,
        ?\RealtimeRegister\Model\ContactInfo $registrant = null,
        ?string $authcode = null,
        ?array $keyData = null,
    ) {
        // a property the caller did not set stays unset - never the spec's `default`, which
        // is what the api applies to a property it is not sent; the setter's doc names it
        $this->container['domainName'] ??= null;
        $this->container['period'] ??= null;
        $this->container['ns'] ??= null;
        $this->container['childHosts'] ??= null;
        $this->container['registryDomainId'] ??= null;
        $this->container['createdDate'] ??= null;
        $this->container['expiryDate'] ??= null;
        $this->container['updatedDate'] ??= null;
        $this->container['transferDate'] ??= null;
        $this->container['lastOutgoingTransferDate'] ??= null;
        $this->container['lastIncomingTransferDate'] ??= null;
        $this->container['redemptionPeriodEndDate'] ??= null;
        $this->container['pendingDeletePeriodEndDate'] ??= null;
        $this->container['autoRenewGracePeriodEndDate'] ??= null;
        $this->container['renewGracePeriodEndDate'] ??= null;
        $this->container['addGracePeriodEndDate'] ??= null;
        $this->container['transferGracePeriodEndDate'] ??= null;
        $this->container['transferProhibitedPeriodEndDate'] ??= null;
        $this->container['registrar'] ??= null;
        $this->container['lastRegistrar'] ??= null;
        $this->container['status'] ??= null;
        $this->container['languageCode'] ??= null;
        $this->container['autoRenew'] ??= null;
        $this->container['authCodeValidEndDate'] ??= null;
        $this->container['autoRenewPeriod'] ??= null;
        $this->container['domainContacts'] ??= null;
        $this->container['registrant'] ??= null;
        $this->container['authcode'] ??= null;
        $this->container['keyData'] ??= null;
        if ($domainName !== null) {
            $this->setDomainName($domainName);
        }
        if ($period !== null) {
            $this->setPeriod($period);
        }
        if ($ns !== null) {
            $this->setNs($ns);
        }
        if ($childHosts !== null) {
            $this->setChildHosts($childHosts);
        }
        if ($registryDomainId !== null) {
            $this->setRegistryDomainId($registryDomainId);
        }
        if ($createdDate !== null) {
            $this->setCreatedDate($createdDate);
        }
        if ($expiryDate !== null) {
            $this->setExpiryDate($expiryDate);
        }
        if ($updatedDate !== null) {
            $this->setUpdatedDate($updatedDate);
        }
        if ($transferDate !== null) {
            $this->setTransferDate($transferDate);
        }
        if ($lastOutgoingTransferDate !== null) {
            $this->setLastOutgoingTransferDate($lastOutgoingTransferDate);
        }
        if ($lastIncomingTransferDate !== null) {
            $this->setLastIncomingTransferDate($lastIncomingTransferDate);
        }
        if ($redemptionPeriodEndDate !== null) {
            $this->setRedemptionPeriodEndDate($redemptionPeriodEndDate);
        }
        if ($pendingDeletePeriodEndDate !== null) {
            $this->setPendingDeletePeriodEndDate($pendingDeletePeriodEndDate);
        }
        if ($autoRenewGracePeriodEndDate !== null) {
            $this->setAutoRenewGracePeriodEndDate($autoRenewGracePeriodEndDate);
        }
        if ($renewGracePeriodEndDate !== null) {
            $this->setRenewGracePeriodEndDate($renewGracePeriodEndDate);
        }
        if ($addGracePeriodEndDate !== null) {
            $this->setAddGracePeriodEndDate($addGracePeriodEndDate);
        }
        if ($transferGracePeriodEndDate !== null) {
            $this->setTransferGracePeriodEndDate($transferGracePeriodEndDate);
        }
        if ($transferProhibitedPeriodEndDate !== null) {
            $this->setTransferProhibitedPeriodEndDate($transferProhibitedPeriodEndDate);
        }
        if ($registrar !== null) {
            $this->setRegistrar($registrar);
        }
        if ($lastRegistrar !== null) {
            $this->setLastRegistrar($lastRegistrar);
        }
        if ($status !== null) {
            $this->setStatus($status);
        }
        if ($languageCode !== null) {
            $this->setLanguageCode($languageCode);
        }
        if ($autoRenew !== null) {
            $this->setAutoRenew($autoRenew);
        }
        if ($authCodeValidEndDate !== null) {
            $this->setAuthCodeValidEndDate($authCodeValidEndDate);
        }
        if ($autoRenewPeriod !== null) {
            $this->setAutoRenewPeriod($autoRenewPeriod);
        }
        if ($domainContacts !== null) {
            $this->setDomainContacts($domainContacts);
        }
        if ($registrant !== null) {
            $this->setRegistrant($registrant);
        }
        if ($authcode !== null) {
            $this->setAuthcode($authcode);
        }
        if ($keyData !== null) {
            $this->setKeyData($keyData);
        }
    }


    /**
     * Domain name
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
     * @param string $domainName Domain name
     *
     * @return $this
     */
    public function setDomainName(string $domainName): static
    {
        if ($domainName === null) {
            throw new InvalidArgumentException('domainName of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['domainName'] = $domainName;

        return $this;
    }

    /**
     * The registration period of the domain in months
     *
     * @return int|null
     */
    public function getPeriod(): ?int
    {
        
        return $this->container['period'];
        
    }

    /**
     * Sets period; null unsets it, and it is not sent.
     *
     * @param int|null $period The registration period of the domain in months
     *
     * @return $this
     */
    public function setPeriod(?int $period): static
    {
        if ($period === null) {
            // unset: left out of what is sent
            $this->container['period'] = null;
            return $this;
        }
        $this->container['period'] = $period;

        return $this;
    }

    /**
     * Name servers
     *
     * @return \RealtimeRegister\Model\HostInfo[]|null
     */
    public function getNs(): ?array
    {
        
        return $this->container['ns'];
        
    }

    /**
     * Sets ns; null unsets it, and it is not sent.
     *
     * @param \RealtimeRegister\Model\HostInfo[]|null $ns Name servers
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
     * Child hosts, some registries do not list all child hosts if there are many
     *
     * @return \RealtimeRegister\Model\HostInfo[]|null
     */
    public function getChildHosts(): ?array
    {
        
        return $this->container['childHosts'];
        
    }

    /**
     * Sets childHosts; null unsets it, and it is not sent.
     *
     * @param \RealtimeRegister\Model\HostInfo[]|null $childHosts Child hosts, some registries do not list all child hosts if there are many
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
     * Domain id at registry
     *
     * @return string|null
     */
    public function getRegistryDomainId(): ?string
    {
        
        return $this->container['registryDomainId'];
        
    }

    /**
     * Sets registryDomainId; null unsets it, and it is not sent.
     *
     * @param string|null $registryDomainId Domain id at registry
     *
     * @return $this
     */
    public function setRegistryDomainId(?string $registryDomainId): static
    {
        if ($registryDomainId === null) {
            // unset: left out of what is sent
            $this->container['registryDomainId'] = null;
            return $this;
        }
        $this->container['registryDomainId'] = $registryDomainId;

        return $this;
    }

    /**
     * Created date
     *
     * @return \DateTimeImmutable|null
     */
    public function getCreatedDate(): ?\DateTimeImmutable
    {
        
        return $this->container['createdDate'];
        
    }

    /**
     * Sets createdDate; null unsets it, and it is not sent.
     *
     * @param \DateTimeInterface|null $createdDate Created date
     *
     * @return $this
     */
    public function setCreatedDate(?\DateTimeInterface $createdDate): static
    {
        if ($createdDate === null) {
            // unset: left out of what is sent
            $this->container['createdDate'] = null;
            return $this;
        }
        // kept immutable: a caller's \DateTime changed later does not change this model
        $createdDate = $createdDate === null ? null : \DateTimeImmutable::createFromInterface($createdDate);
        $this->container['createdDate'] = $createdDate;

        return $this;
    }

    /**
     * Expiry date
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
     * @param \DateTimeInterface|null $expiryDate Expiry date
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
     * Updated date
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
     * @param \DateTimeInterface|null $updatedDate Updated date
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
     * Transfer date
     *
     * @return \DateTimeImmutable|null
     */
    public function getTransferDate(): ?\DateTimeImmutable
    {
        
        return $this->container['transferDate'];
        
    }

    /**
     * Sets transferDate; null unsets it, and it is not sent.
     *
     * @param \DateTimeInterface|null $transferDate Transfer date
     *
     * @return $this
     */
    public function setTransferDate(?\DateTimeInterface $transferDate): static
    {
        if ($transferDate === null) {
            // unset: left out of what is sent
            $this->container['transferDate'] = null;
            return $this;
        }
        // kept immutable: a caller's \DateTime changed later does not change this model
        $transferDate = $transferDate === null ? null : \DateTimeImmutable::createFromInterface($transferDate);
        $this->container['transferDate'] = $transferDate;

        return $this;
    }

    /**
     * Last outgoing transfer date
     *
     * @return \DateTimeImmutable|null
     */
    public function getLastOutgoingTransferDate(): ?\DateTimeImmutable
    {
        
        return $this->container['lastOutgoingTransferDate'];
        
    }

    /**
     * Sets lastOutgoingTransferDate; null unsets it, and it is not sent.
     *
     * @param \DateTimeInterface|null $lastOutgoingTransferDate Last outgoing transfer date
     *
     * @return $this
     */
    public function setLastOutgoingTransferDate(?\DateTimeInterface $lastOutgoingTransferDate): static
    {
        if ($lastOutgoingTransferDate === null) {
            // unset: left out of what is sent
            $this->container['lastOutgoingTransferDate'] = null;
            return $this;
        }
        // kept immutable: a caller's \DateTime changed later does not change this model
        $lastOutgoingTransferDate = $lastOutgoingTransferDate === null ? null : \DateTimeImmutable::createFromInterface($lastOutgoingTransferDate);
        $this->container['lastOutgoingTransferDate'] = $lastOutgoingTransferDate;

        return $this;
    }

    /**
     * Last incoming transfer date
     *
     * @return \DateTimeImmutable|null
     */
    public function getLastIncomingTransferDate(): ?\DateTimeImmutable
    {
        
        return $this->container['lastIncomingTransferDate'];
        
    }

    /**
     * Sets lastIncomingTransferDate; null unsets it, and it is not sent.
     *
     * @param \DateTimeInterface|null $lastIncomingTransferDate Last incoming transfer date
     *
     * @return $this
     */
    public function setLastIncomingTransferDate(?\DateTimeInterface $lastIncomingTransferDate): static
    {
        if ($lastIncomingTransferDate === null) {
            // unset: left out of what is sent
            $this->container['lastIncomingTransferDate'] = null;
            return $this;
        }
        // kept immutable: a caller's \DateTime changed later does not change this model
        $lastIncomingTransferDate = $lastIncomingTransferDate === null ? null : \DateTimeImmutable::createFromInterface($lastIncomingTransferDate);
        $this->container['lastIncomingTransferDate'] = $lastIncomingTransferDate;

        return $this;
    }

    /**
     * Redemption period end date
     *
     * @return \DateTimeImmutable|null
     */
    public function getRedemptionPeriodEndDate(): ?\DateTimeImmutable
    {
        
        return $this->container['redemptionPeriodEndDate'];
        
    }

    /**
     * Sets redemptionPeriodEndDate; null unsets it, and it is not sent.
     *
     * @param \DateTimeInterface|null $redemptionPeriodEndDate Redemption period end date
     *
     * @return $this
     */
    public function setRedemptionPeriodEndDate(?\DateTimeInterface $redemptionPeriodEndDate): static
    {
        if ($redemptionPeriodEndDate === null) {
            // unset: left out of what is sent
            $this->container['redemptionPeriodEndDate'] = null;
            return $this;
        }
        // kept immutable: a caller's \DateTime changed later does not change this model
        $redemptionPeriodEndDate = $redemptionPeriodEndDate === null ? null : \DateTimeImmutable::createFromInterface($redemptionPeriodEndDate);
        $this->container['redemptionPeriodEndDate'] = $redemptionPeriodEndDate;

        return $this;
    }

    /**
     * Pending delete period end date
     *
     * @return \DateTimeImmutable|null
     */
    public function getPendingDeletePeriodEndDate(): ?\DateTimeImmutable
    {
        
        return $this->container['pendingDeletePeriodEndDate'];
        
    }

    /**
     * Sets pendingDeletePeriodEndDate; null unsets it, and it is not sent.
     *
     * @param \DateTimeInterface|null $pendingDeletePeriodEndDate Pending delete period end date
     *
     * @return $this
     */
    public function setPendingDeletePeriodEndDate(?\DateTimeInterface $pendingDeletePeriodEndDate): static
    {
        if ($pendingDeletePeriodEndDate === null) {
            // unset: left out of what is sent
            $this->container['pendingDeletePeriodEndDate'] = null;
            return $this;
        }
        // kept immutable: a caller's \DateTime changed later does not change this model
        $pendingDeletePeriodEndDate = $pendingDeletePeriodEndDate === null ? null : \DateTimeImmutable::createFromInterface($pendingDeletePeriodEndDate);
        $this->container['pendingDeletePeriodEndDate'] = $pendingDeletePeriodEndDate;

        return $this;
    }

    /**
     * Auto renew grace period end date
     *
     * @return \DateTimeImmutable|null
     */
    public function getAutoRenewGracePeriodEndDate(): ?\DateTimeImmutable
    {
        
        return $this->container['autoRenewGracePeriodEndDate'];
        
    }

    /**
     * Sets autoRenewGracePeriodEndDate; null unsets it, and it is not sent.
     *
     * @param \DateTimeInterface|null $autoRenewGracePeriodEndDate Auto renew grace period end date
     *
     * @return $this
     */
    public function setAutoRenewGracePeriodEndDate(?\DateTimeInterface $autoRenewGracePeriodEndDate): static
    {
        if ($autoRenewGracePeriodEndDate === null) {
            // unset: left out of what is sent
            $this->container['autoRenewGracePeriodEndDate'] = null;
            return $this;
        }
        // kept immutable: a caller's \DateTime changed later does not change this model
        $autoRenewGracePeriodEndDate = $autoRenewGracePeriodEndDate === null ? null : \DateTimeImmutable::createFromInterface($autoRenewGracePeriodEndDate);
        $this->container['autoRenewGracePeriodEndDate'] = $autoRenewGracePeriodEndDate;

        return $this;
    }

    /**
     * Renew grace period end date
     *
     * @return \DateTimeImmutable|null
     */
    public function getRenewGracePeriodEndDate(): ?\DateTimeImmutable
    {
        
        return $this->container['renewGracePeriodEndDate'];
        
    }

    /**
     * Sets renewGracePeriodEndDate; null unsets it, and it is not sent.
     *
     * @param \DateTimeInterface|null $renewGracePeriodEndDate Renew grace period end date
     *
     * @return $this
     */
    public function setRenewGracePeriodEndDate(?\DateTimeInterface $renewGracePeriodEndDate): static
    {
        if ($renewGracePeriodEndDate === null) {
            // unset: left out of what is sent
            $this->container['renewGracePeriodEndDate'] = null;
            return $this;
        }
        // kept immutable: a caller's \DateTime changed later does not change this model
        $renewGracePeriodEndDate = $renewGracePeriodEndDate === null ? null : \DateTimeImmutable::createFromInterface($renewGracePeriodEndDate);
        $this->container['renewGracePeriodEndDate'] = $renewGracePeriodEndDate;

        return $this;
    }

    /**
     * Add grace period end date
     *
     * @return \DateTimeImmutable|null
     */
    public function getAddGracePeriodEndDate(): ?\DateTimeImmutable
    {
        
        return $this->container['addGracePeriodEndDate'];
        
    }

    /**
     * Sets addGracePeriodEndDate; null unsets it, and it is not sent.
     *
     * @param \DateTimeInterface|null $addGracePeriodEndDate Add grace period end date
     *
     * @return $this
     */
    public function setAddGracePeriodEndDate(?\DateTimeInterface $addGracePeriodEndDate): static
    {
        if ($addGracePeriodEndDate === null) {
            // unset: left out of what is sent
            $this->container['addGracePeriodEndDate'] = null;
            return $this;
        }
        // kept immutable: a caller's \DateTime changed later does not change this model
        $addGracePeriodEndDate = $addGracePeriodEndDate === null ? null : \DateTimeImmutable::createFromInterface($addGracePeriodEndDate);
        $this->container['addGracePeriodEndDate'] = $addGracePeriodEndDate;

        return $this;
    }

    /**
     * Transfer grace period end date
     *
     * @return \DateTimeImmutable|null
     */
    public function getTransferGracePeriodEndDate(): ?\DateTimeImmutable
    {
        
        return $this->container['transferGracePeriodEndDate'];
        
    }

    /**
     * Sets transferGracePeriodEndDate; null unsets it, and it is not sent.
     *
     * @param \DateTimeInterface|null $transferGracePeriodEndDate Transfer grace period end date
     *
     * @return $this
     */
    public function setTransferGracePeriodEndDate(?\DateTimeInterface $transferGracePeriodEndDate): static
    {
        if ($transferGracePeriodEndDate === null) {
            // unset: left out of what is sent
            $this->container['transferGracePeriodEndDate'] = null;
            return $this;
        }
        // kept immutable: a caller's \DateTime changed later does not change this model
        $transferGracePeriodEndDate = $transferGracePeriodEndDate === null ? null : \DateTimeImmutable::createFromInterface($transferGracePeriodEndDate);
        $this->container['transferGracePeriodEndDate'] = $transferGracePeriodEndDate;

        return $this;
    }

    /**
     * Transfer prohibited period end date
     *
     * @return \DateTimeImmutable|null
     */
    public function getTransferProhibitedPeriodEndDate(): ?\DateTimeImmutable
    {
        
        return $this->container['transferProhibitedPeriodEndDate'];
        
    }

    /**
     * Sets transferProhibitedPeriodEndDate; null unsets it, and it is not sent.
     *
     * @param \DateTimeInterface|null $transferProhibitedPeriodEndDate Transfer prohibited period end date
     *
     * @return $this
     */
    public function setTransferProhibitedPeriodEndDate(?\DateTimeInterface $transferProhibitedPeriodEndDate): static
    {
        if ($transferProhibitedPeriodEndDate === null) {
            // unset: left out of what is sent
            $this->container['transferProhibitedPeriodEndDate'] = null;
            return $this;
        }
        // kept immutable: a caller's \DateTime changed later does not change this model
        $transferProhibitedPeriodEndDate = $transferProhibitedPeriodEndDate === null ? null : \DateTimeImmutable::createFromInterface($transferProhibitedPeriodEndDate);
        $this->container['transferProhibitedPeriodEndDate'] = $transferProhibitedPeriodEndDate;

        return $this;
    }

    /**
     * Registrar which domain is registered with.
     *
     * @return string|null
     */
    public function getRegistrar(): ?string
    {
        
        return $this->container['registrar'];
        
    }

    /**
     * Sets registrar; null unsets it, and it is not sent.
     *
     * @param string|null $registrar Registrar which domain is registered with.
     *
     * @return $this
     */
    public function setRegistrar(?string $registrar): static
    {
        if ($registrar === null) {
            // unset: left out of what is sent
            $this->container['registrar'] = null;
            return $this;
        }
        $this->container['registrar'] = $registrar;

        return $this;
    }

    /**
     * Previous registrar which domain used to be registered with.
     *
     * @return string|null
     */
    public function getLastRegistrar(): ?string
    {
        
        return $this->container['lastRegistrar'];
        
    }

    /**
     * Sets lastRegistrar; null unsets it, and it is not sent.
     *
     * @param string|null $lastRegistrar Previous registrar which domain used to be registered with.
     *
     * @return $this
     */
    public function setLastRegistrar(?string $lastRegistrar): static
    {
        if ($lastRegistrar === null) {
            // unset: left out of what is sent
            $this->container['lastRegistrar'] = null;
            return $this;
        }
        $this->container['lastRegistrar'] = $lastRegistrar;

        return $this;
    }

    /**
     * The status of a domain
     *
     * @return \RealtimeRegister\Model\DomainStatus[]|null
     */
    public function getStatus(): ?array
    {
        
        return $this->container['status'];
        
    }

    /**
     * Sets status; null unsets it, and it is not sent.
     *
     * @param \RealtimeRegister\Model\DomainStatus[]|null $status The status of a domain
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

        $this->container['status'] = $status;

        return $this;
    }

    /**
     * Languagecode of domain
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
     * @param string|null $languageCode Languagecode of domain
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
     * Whether domain is being automatically renewed.
     *
     * @return bool|null
     */
    public function getAutoRenew(): ?bool
    {
        
        return $this->container['autoRenew'];
        
    }

    /**
     * Sets autoRenew; null unsets it, and it is not sent.
     *
     * @param bool|null $autoRenew Whether domain is being automatically renewed.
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
     * Authcode validity end date
     *
     * @return \DateTimeImmutable|null
     */
    public function getAuthCodeValidEndDate(): ?\DateTimeImmutable
    {
        
        return $this->container['authCodeValidEndDate'];
        
    }

    /**
     * Sets authCodeValidEndDate; null unsets it, and it is not sent.
     *
     * @param \DateTimeInterface|null $authCodeValidEndDate Authcode validity end date
     *
     * @return $this
     */
    public function setAuthCodeValidEndDate(?\DateTimeInterface $authCodeValidEndDate): static
    {
        if ($authCodeValidEndDate === null) {
            // unset: left out of what is sent
            $this->container['authCodeValidEndDate'] = null;
            return $this;
        }
        // kept immutable: a caller's \DateTime changed later does not change this model
        $authCodeValidEndDate = $authCodeValidEndDate === null ? null : \DateTimeImmutable::createFromInterface($authCodeValidEndDate);
        $this->container['authCodeValidEndDate'] = $authCodeValidEndDate;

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
        $this->container['autoRenewPeriod'] = $autoRenewPeriod;

        return $this;
    }

    /**
     * Domain contacts
     *
     * @return \RealtimeRegister\Model\DomainContactInfo[]|null
     */
    public function getDomainContacts(): ?array
    {
        
        return $this->container['domainContacts'];
        
    }

    /**
     * Sets domainContacts; null unsets it, and it is not sent.
     *
     * @param \RealtimeRegister\Model\DomainContactInfo[]|null $domainContacts Domain contacts
     *
     * @return $this
     */
    public function setDomainContacts(?array $domainContacts): static
    {
        if ($domainContacts === null) {
            // unset: left out of what is sent
            $this->container['domainContacts'] = null;
            return $this;
        }

        $this->container['domainContacts'] = $domainContacts;

        return $this;
    }

    /**
     * Registrant contact
     *
     * @return \RealtimeRegister\Model\ContactInfo|null
     */
    public function getRegistrant(): ?\RealtimeRegister\Model\ContactInfo
    {
        
        return $this->container['registrant'];
        
    }

    /**
     * Sets registrant; null unsets it, and it is not sent.
     *
     * @param \RealtimeRegister\Model\ContactInfo|null $registrant Registrant contact
     *
     * @return $this
     */
    public function setRegistrant(?\RealtimeRegister\Model\ContactInfo $registrant): static
    {
        if ($registrant === null) {
            // unset: left out of what is sent
            $this->container['registrant'] = null;
            return $this;
        }
        $this->container['registrant'] = $registrant;

        return $this;
    }

    /**
     * Authcode of domain. When a invalid auth code is supplied but it is possible to query the domain we will do that, except when type=AUTHCODE on the request. This means the supplied auth code is only valid when the response contains the same auth code.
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
     * @param string|null $authcode Authcode of domain. When a invalid auth code is supplied but it is possible to query the domain we will do that, except when type=AUTHCODE on the request. This means the supplied auth code is only valid when the response contains the same auth code.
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
     * Key data
     *
     * @return \RealtimeRegister\Model\KeyDataInfo[]|null
     */
    public function getKeyData(): ?array
    {
        
        return $this->container['keyData'];
        
    }

    /**
     * Sets keyData; null unsets it, and it is not sent.
     *
     * @param \RealtimeRegister\Model\KeyDataInfo[]|null $keyData Key data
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


