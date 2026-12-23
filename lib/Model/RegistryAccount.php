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
 * A registry account
 */
class RegistryAccount implements ModelInterface, JsonSerializable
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
    protected static string $openAPIModelName = 'RegistryAccount';

    /**
     * Array of property to type mappings. Used for (de)serialization
     *
     * @var array<string, string>
     */
    protected static array $openAPITypes = [
        'name' => 'string',
        'loginName' => 'string',
        'sendWdrpNotifications' => 'bool',
        'sendErrpNotifications' => 'bool',
        'showRdapReseller' => 'bool',
        'tlds' => 'string[]',
        'ianaId' => 'int',
        'registrarIdentifier' => 'string',
        'registrarSignature' => 'string',
        'renamedHostDomain' => 'string',
        'validationCategory' => 'string',
        'registrantChangeApprovalRequired' => 'bool',
        'registrantChangeTransferLock' => 'bool',
        'allowDesignatedAgent' => '\RealtimeRegister\Model\ApprovalType',
        'owner' => 'string',
        'registry' => 'string'
    ];

    /**
     * Array of property to format mappings. Used for (de)serialization
     *
     * @var array<string, string|null>
     */
    protected static array $openAPIFormats = [
        'name' => null,
        'loginName' => null,
        'sendWdrpNotifications' => null,
        'sendErrpNotifications' => null,
        'showRdapReseller' => null,
        'tlds' => null,
        'ianaId' => 'int32',
        'registrarIdentifier' => null,
        'registrarSignature' => null,
        'renamedHostDomain' => null,
        'validationCategory' => null,
        'registrantChangeApprovalRequired' => null,
        'registrantChangeTransferLock' => null,
        'allowDesignatedAgent' => null,
        'owner' => null,
        'registry' => null
    ];

    /**
     * Array of nullable properties. Used for (de)serialization
     *
     * @var array<string, bool>
     */
    protected static array $openAPINullables = [
        'name' => false,
        'loginName' => false,
        'sendWdrpNotifications' => false,
        'sendErrpNotifications' => false,
        'showRdapReseller' => false,
        'tlds' => false,
        'ianaId' => false,
        'registrarIdentifier' => false,
        'registrarSignature' => false,
        'renamedHostDomain' => false,
        'validationCategory' => false,
        'registrantChangeApprovalRequired' => false,
        'registrantChangeTransferLock' => false,
        'allowDesignatedAgent' => false,
        'owner' => false,
        'registry' => false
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
        'name',
        'loginName',
        'sendWdrpNotifications',
        'sendErrpNotifications',
        'showRdapReseller',
        'registrantChangeApprovalRequired',
        'registrantChangeTransferLock',
        'allowDesignatedAgent',
        'owner',
        'registry',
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
        'name' => 'name',
        'loginName' => 'loginName',
        'sendWdrpNotifications' => 'sendWdrpNotifications',
        'sendErrpNotifications' => 'sendErrpNotifications',
        'showRdapReseller' => 'showRdapReseller',
        'tlds' => 'tlds',
        'ianaId' => 'ianaId',
        'registrarIdentifier' => 'registrarIdentifier',
        'registrarSignature' => 'registrarSignature',
        'renamedHostDomain' => 'renamedHostDomain',
        'validationCategory' => 'validationCategory',
        'registrantChangeApprovalRequired' => 'registrantChangeApprovalRequired',
        'registrantChangeTransferLock' => 'registrantChangeTransferLock',
        'allowDesignatedAgent' => 'allowDesignatedAgent',
        'owner' => 'owner',
        'registry' => 'registry'
    ];

    /**
     * Array of attributes to setter functions (for deserialization of responses)
     *
     * @var array<string, string>
     */
    protected static array $setters = [
        'name' => 'setName',
        'loginName' => 'setLoginName',
        'sendWdrpNotifications' => 'setSendWdrpNotifications',
        'sendErrpNotifications' => 'setSendErrpNotifications',
        'showRdapReseller' => 'setShowRdapReseller',
        'tlds' => 'setTlds',
        'ianaId' => 'setIanaId',
        'registrarIdentifier' => 'setRegistrarIdentifier',
        'registrarSignature' => 'setRegistrarSignature',
        'renamedHostDomain' => 'setRenamedHostDomain',
        'validationCategory' => 'setValidationCategory',
        'registrantChangeApprovalRequired' => 'setRegistrantChangeApprovalRequired',
        'registrantChangeTransferLock' => 'setRegistrantChangeTransferLock',
        'allowDesignatedAgent' => 'setAllowDesignatedAgent',
        'owner' => 'setOwner',
        'registry' => 'setRegistry'
    ];

    /**
     * Array of attributes to getter functions (for serialization of requests)
     *
     * @var array<string, string>
     */
    protected static array $getters = [
        'name' => 'getName',
        'loginName' => 'getLoginName',
        'sendWdrpNotifications' => 'getSendWdrpNotifications',
        'sendErrpNotifications' => 'getSendErrpNotifications',
        'showRdapReseller' => 'getShowRdapReseller',
        'tlds' => 'getTlds',
        'ianaId' => 'getIanaId',
        'registrarIdentifier' => 'getRegistrarIdentifier',
        'registrarSignature' => 'getRegistrarSignature',
        'renamedHostDomain' => 'getRenamedHostDomain',
        'validationCategory' => 'getValidationCategory',
        'registrantChangeApprovalRequired' => 'getRegistrantChangeApprovalRequired',
        'registrantChangeTransferLock' => 'getRegistrantChangeTransferLock',
        'allowDesignatedAgent' => 'getAllowDesignatedAgent',
        'owner' => 'getOwner',
        'registry' => 'getRegistry'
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
     * Pass what to set by name - `new RegistryAccount(name: ...)` - and leave out what
     * stays unset: a property left unset is not sent, a getter of an unset one returns null
     * (or, for one the api always sends, throws a LogicException). Each value goes through
     * its setter, which checks it.
     *
     * @param string|null $name The company name on the accreditation
     * @param string|null $loginName The login name to the registry
     * @param bool|null $sendWdrpNotifications Whether or not WDRP or equivalent notifications are enabled
     * @param bool|null $sendErrpNotifications Whether or not ERRP or equivalent notifications are enabled
     * @param bool|null $showRdapReseller Whether or not the reseller is shown in RDAP responses
     * @param string[]|null $tlds The TLDs activated on this account
     * @param int|null $ianaId IANA ID of the registrar, only for gTLD registries
     * @param string|null $registrarIdentifier Identifier of the registrar at the registry, when different from the loginName
     * @param string|null $registrarSignature Signatory of the registrar on restore reports
     * @param string|null $renamedHostDomain Domain to be used for host renaming during auto delete
     * @param string|null $validationCategory The required validation category
     * @param bool|null $registrantChangeApprovalRequired Whether or not the IRTP-C change of registrant process is active
     * @param bool|null $registrantChangeTransferLock Whether or not the IRTP-C 60 day transfer lock after change of registrant is applied
     * @param \RealtimeRegister\Model\ApprovalType|null $allowDesignatedAgent The allowed usage of designated agent
     * @param string|null $owner The customer handle
     * @param string|null $registry The registry
     */
    public function __construct(
        ?string $name = null,
        ?string $loginName = null,
        ?bool $sendWdrpNotifications = null,
        ?bool $sendErrpNotifications = null,
        ?bool $showRdapReseller = null,
        ?array $tlds = null,
        ?int $ianaId = null,
        ?string $registrarIdentifier = null,
        ?string $registrarSignature = null,
        ?string $renamedHostDomain = null,
        ?string $validationCategory = null,
        ?bool $registrantChangeApprovalRequired = null,
        ?bool $registrantChangeTransferLock = null,
        ?\RealtimeRegister\Model\ApprovalType $allowDesignatedAgent = null,
        ?string $owner = null,
        ?string $registry = null,
    ) {
        // a property the caller did not set stays unset - never the spec's `default`, which
        // is what the api applies to a property it is not sent; the setter's doc names it
        $this->container['name'] ??= null;
        $this->container['loginName'] ??= null;
        $this->container['sendWdrpNotifications'] ??= null;
        $this->container['sendErrpNotifications'] ??= null;
        $this->container['showRdapReseller'] ??= null;
        $this->container['tlds'] ??= null;
        $this->container['ianaId'] ??= null;
        $this->container['registrarIdentifier'] ??= null;
        $this->container['registrarSignature'] ??= null;
        $this->container['renamedHostDomain'] ??= null;
        $this->container['validationCategory'] ??= null;
        $this->container['registrantChangeApprovalRequired'] ??= null;
        $this->container['registrantChangeTransferLock'] ??= null;
        $this->container['allowDesignatedAgent'] ??= null;
        $this->container['owner'] ??= null;
        $this->container['registry'] ??= null;
        if ($name !== null) {
            $this->setName($name);
        }
        if ($loginName !== null) {
            $this->setLoginName($loginName);
        }
        if ($sendWdrpNotifications !== null) {
            $this->setSendWdrpNotifications($sendWdrpNotifications);
        }
        if ($sendErrpNotifications !== null) {
            $this->setSendErrpNotifications($sendErrpNotifications);
        }
        if ($showRdapReseller !== null) {
            $this->setShowRdapReseller($showRdapReseller);
        }
        if ($tlds !== null) {
            $this->setTlds($tlds);
        }
        if ($ianaId !== null) {
            $this->setIanaId($ianaId);
        }
        if ($registrarIdentifier !== null) {
            $this->setRegistrarIdentifier($registrarIdentifier);
        }
        if ($registrarSignature !== null) {
            $this->setRegistrarSignature($registrarSignature);
        }
        if ($renamedHostDomain !== null) {
            $this->setRenamedHostDomain($renamedHostDomain);
        }
        if ($validationCategory !== null) {
            $this->setValidationCategory($validationCategory);
        }
        if ($registrantChangeApprovalRequired !== null) {
            $this->setRegistrantChangeApprovalRequired($registrantChangeApprovalRequired);
        }
        if ($registrantChangeTransferLock !== null) {
            $this->setRegistrantChangeTransferLock($registrantChangeTransferLock);
        }
        if ($allowDesignatedAgent !== null) {
            $this->setAllowDesignatedAgent($allowDesignatedAgent);
        }
        if ($owner !== null) {
            $this->setOwner($owner);
        }
        if ($registry !== null) {
            $this->setRegistry($registry);
        }
    }


    /**
     * The company name on the accreditation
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
     * @param string $name The company name on the accreditation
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
     * The login name to the registry
     *
     * @return string
     * @throws \LogicException when the model holds no loginName, which only a model built
     *         without it can lack
     */
    public function getLoginName(): string
    {
        
        return $this->container['loginName'] ?? throw new \LogicException(sprintf('this %s holds no loginName, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets loginName.
     *
     * @param string $loginName The login name to the registry
     *
     * @return $this
     */
    public function setLoginName(string $loginName): static
    {
        if ($loginName === null) {
            throw new InvalidArgumentException('loginName of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['loginName'] = $loginName;

        return $this;
    }

    /**
     * Whether or not WDRP or equivalent notifications are enabled
     *
     * @return bool
     * @throws \LogicException when the model holds no sendWdrpNotifications, which only a model built
     *         without it can lack
     */
    public function getSendWdrpNotifications(): bool
    {
        
        return $this->container['sendWdrpNotifications'] ?? throw new \LogicException(sprintf('this %s holds no sendWdrpNotifications, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets sendWdrpNotifications.
     *
     * @param bool $sendWdrpNotifications Whether or not WDRP or equivalent notifications are enabled
     *
     * @return $this
     */
    public function setSendWdrpNotifications(bool $sendWdrpNotifications): static
    {
        if ($sendWdrpNotifications === null) {
            throw new InvalidArgumentException('sendWdrpNotifications of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['sendWdrpNotifications'] = $sendWdrpNotifications;

        return $this;
    }

    /**
     * Whether or not ERRP or equivalent notifications are enabled
     *
     * @return bool
     * @throws \LogicException when the model holds no sendErrpNotifications, which only a model built
     *         without it can lack
     */
    public function getSendErrpNotifications(): bool
    {
        
        return $this->container['sendErrpNotifications'] ?? throw new \LogicException(sprintf('this %s holds no sendErrpNotifications, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets sendErrpNotifications.
     *
     * @param bool $sendErrpNotifications Whether or not ERRP or equivalent notifications are enabled
     *
     * @return $this
     */
    public function setSendErrpNotifications(bool $sendErrpNotifications): static
    {
        if ($sendErrpNotifications === null) {
            throw new InvalidArgumentException('sendErrpNotifications of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['sendErrpNotifications'] = $sendErrpNotifications;

        return $this;
    }

    /**
     * Whether or not the reseller is shown in RDAP responses
     *
     * @return bool
     * @throws \LogicException when the model holds no showRdapReseller, which only a model built
     *         without it can lack
     */
    public function getShowRdapReseller(): bool
    {
        
        return $this->container['showRdapReseller'] ?? throw new \LogicException(sprintf('this %s holds no showRdapReseller, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets showRdapReseller.
     *
     * @param bool $showRdapReseller Whether or not the reseller is shown in RDAP responses
     *
     * @return $this
     */
    public function setShowRdapReseller(bool $showRdapReseller): static
    {
        if ($showRdapReseller === null) {
            throw new InvalidArgumentException('showRdapReseller of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['showRdapReseller'] = $showRdapReseller;

        return $this;
    }

    /**
     * The TLDs activated on this account
     *
     * @return string[]|null
     */
    public function getTlds(): ?array
    {
        
        return $this->container['tlds'];
        
    }

    /**
     * Sets tlds; null unsets it, and it is not sent.
     *
     * @param string[]|null $tlds The TLDs activated on this account
     *
     * @return $this
     */
    public function setTlds(?array $tlds): static
    {
        if ($tlds === null) {
            // unset: left out of what is sent
            $this->container['tlds'] = null;
            return $this;
        }
        $this->container['tlds'] = $tlds;

        return $this;
    }

    /**
     * IANA ID of the registrar, only for gTLD registries
     *
     * @return int|null
     */
    public function getIanaId(): ?int
    {
        
        return $this->container['ianaId'];
        
    }

    /**
     * Sets ianaId; null unsets it, and it is not sent.
     *
     * @param int|null $ianaId IANA ID of the registrar, only for gTLD registries
     *
     * @return $this
     */
    public function setIanaId(?int $ianaId): static
    {
        if ($ianaId === null) {
            // unset: left out of what is sent
            $this->container['ianaId'] = null;
            return $this;
        }
        $this->container['ianaId'] = $ianaId;

        return $this;
    }

    /**
     * Identifier of the registrar at the registry, when different from the loginName
     *
     * @return string|null
     */
    public function getRegistrarIdentifier(): ?string
    {
        
        return $this->container['registrarIdentifier'];
        
    }

    /**
     * Sets registrarIdentifier; null unsets it, and it is not sent.
     *
     * @param string|null $registrarIdentifier Identifier of the registrar at the registry, when different from the loginName
     *
     * @return $this
     */
    public function setRegistrarIdentifier(?string $registrarIdentifier): static
    {
        if ($registrarIdentifier === null) {
            // unset: left out of what is sent
            $this->container['registrarIdentifier'] = null;
            return $this;
        }
        $this->container['registrarIdentifier'] = $registrarIdentifier;

        return $this;
    }

    /**
     * Signatory of the registrar on restore reports
     *
     * @return string|null
     */
    public function getRegistrarSignature(): ?string
    {
        
        return $this->container['registrarSignature'];
        
    }

    /**
     * Sets registrarSignature; null unsets it, and it is not sent.
     *
     * @param string|null $registrarSignature Signatory of the registrar on restore reports
     *
     * @return $this
     */
    public function setRegistrarSignature(?string $registrarSignature): static
    {
        if ($registrarSignature === null) {
            // unset: left out of what is sent
            $this->container['registrarSignature'] = null;
            return $this;
        }
        $this->container['registrarSignature'] = $registrarSignature;

        return $this;
    }

    /**
     * Domain to be used for host renaming during auto delete
     *
     * @return string|null
     */
    public function getRenamedHostDomain(): ?string
    {
        
        return $this->container['renamedHostDomain'];
        
    }

    /**
     * Sets renamedHostDomain; null unsets it, and it is not sent.
     *
     * @param string|null $renamedHostDomain Domain to be used for host renaming during auto delete
     *
     * @return $this
     */
    public function setRenamedHostDomain(?string $renamedHostDomain): static
    {
        if ($renamedHostDomain === null) {
            // unset: left out of what is sent
            $this->container['renamedHostDomain'] = null;
            return $this;
        }
        $this->container['renamedHostDomain'] = $renamedHostDomain;

        return $this;
    }

    /**
     * The required validation category
     *
     * @return string|null
     */
    public function getValidationCategory(): ?string
    {
        
        return $this->container['validationCategory'];
        
    }

    /**
     * Sets validationCategory; null unsets it, and it is not sent.
     *
     * @param string|null $validationCategory The required validation category
     *
     * @return $this
     */
    public function setValidationCategory(?string $validationCategory): static
    {
        if ($validationCategory === null) {
            // unset: left out of what is sent
            $this->container['validationCategory'] = null;
            return $this;
        }
        $this->container['validationCategory'] = $validationCategory;

        return $this;
    }

    /**
     * Whether or not the IRTP-C change of registrant process is active
     *
     * @return bool
     * @throws \LogicException when the model holds no registrantChangeApprovalRequired, which only a model built
     *         without it can lack
     */
    public function getRegistrantChangeApprovalRequired(): bool
    {
        
        return $this->container['registrantChangeApprovalRequired'] ?? throw new \LogicException(sprintf('this %s holds no registrantChangeApprovalRequired, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets registrantChangeApprovalRequired.
     *
     * @param bool $registrantChangeApprovalRequired Whether or not the IRTP-C change of registrant process is active
     *
     * @return $this
     */
    public function setRegistrantChangeApprovalRequired(bool $registrantChangeApprovalRequired): static
    {
        if ($registrantChangeApprovalRequired === null) {
            throw new InvalidArgumentException('registrantChangeApprovalRequired of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['registrantChangeApprovalRequired'] = $registrantChangeApprovalRequired;

        return $this;
    }

    /**
     * Whether or not the IRTP-C 60 day transfer lock after change of registrant is applied
     *
     * @return bool
     * @throws \LogicException when the model holds no registrantChangeTransferLock, which only a model built
     *         without it can lack
     */
    public function getRegistrantChangeTransferLock(): bool
    {
        
        return $this->container['registrantChangeTransferLock'] ?? throw new \LogicException(sprintf('this %s holds no registrantChangeTransferLock, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets registrantChangeTransferLock.
     *
     * @param bool $registrantChangeTransferLock Whether or not the IRTP-C 60 day transfer lock after change of registrant is applied
     *
     * @return $this
     */
    public function setRegistrantChangeTransferLock(bool $registrantChangeTransferLock): static
    {
        if ($registrantChangeTransferLock === null) {
            throw new InvalidArgumentException('registrantChangeTransferLock of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['registrantChangeTransferLock'] = $registrantChangeTransferLock;

        return $this;
    }

    /**
     * The allowed usage of designated agent
     *
     * @return \RealtimeRegister\Model\ApprovalType
     * @throws \LogicException when the model holds no allowDesignatedAgent, which only a model built
     *         without it can lack
     */
    public function getAllowDesignatedAgent(): \RealtimeRegister\Model\ApprovalType
    {
        
        return $this->container['allowDesignatedAgent'] ?? throw new \LogicException(sprintf('this %s holds no allowDesignatedAgent, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets allowDesignatedAgent.
     *
     * @param \RealtimeRegister\Model\ApprovalType $allowDesignatedAgent The allowed usage of designated agent
     *
     * @return $this
     */
    public function setAllowDesignatedAgent(\RealtimeRegister\Model\ApprovalType $allowDesignatedAgent): static
    {
        if ($allowDesignatedAgent === null) {
            throw new InvalidArgumentException('allowDesignatedAgent of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['allowDesignatedAgent'] = $allowDesignatedAgent;

        return $this;
    }

    /**
     * The customer handle
     *
     * @return string
     * @throws \LogicException when the model holds no owner, which only a model built
     *         without it can lack
     */
    public function getOwner(): string
    {
        
        return $this->container['owner'] ?? throw new \LogicException(sprintf('this %s holds no owner, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets owner.
     *
     * @param string $owner The customer handle
     *
     * @return $this
     */
    public function setOwner(string $owner): static
    {
        if ($owner === null) {
            throw new InvalidArgumentException('owner of ' . static::$openAPIModelName . ' cannot be null');
        }
        if ((mb_strlen($owner) > 40)) {
            throw new InvalidArgumentException('invalid length for $owner of RegistryAccount, must be smaller than or equal to 40.');
        }
        if ((mb_strlen($owner) < 3)) {
            throw new InvalidArgumentException('invalid length for $owner of RegistryAccount, must be bigger than or equal to 3.');
        }

        $this->container['owner'] = $owner;

        return $this;
    }

    /**
     * The registry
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
     * @param string $registry The registry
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


