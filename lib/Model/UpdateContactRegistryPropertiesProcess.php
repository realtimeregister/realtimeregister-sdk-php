<?php
/**
 * Realtime Register api client for php - api version 2.18.0.
 *
 * Generated from the api's OpenAPI document; a change made here is lost when it is generated again.
 */

namespace RealtimeRegister\Model;

use InvalidArgumentException;
use ReturnTypeWillChange;
use RealtimeRegister\ObjectSerializer;

/**
 * A process started with a UpdateContactRegistryPropertiesCommand
 */
class UpdateContactRegistryPropertiesProcess extends Process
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
    protected static string $openAPIModelName = 'UpdateContactRegistryPropertiesProcess';

    /**
     * Array of property to type mappings. Used for (de)serialization
     *
     * @var array<string, string>
     */
    protected static array $openAPITypes = [
        'command' => '\RealtimeRegister\Model\UpdateContactRegistryPropertiesCommand'
    ];

    /**
     * Array of property to format mappings. Used for (de)serialization
     *
     * @var array<string, string|null>
     */
    protected static array $openAPIFormats = [
        'command' => null
    ];

    /**
     * Array of nullable properties. Used for (de)serialization
     *
     * @var array<string, bool>
     */
    protected static array $openAPINullables = [
        'command' => false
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
        return self::$openAPITypes + parent::openAPITypes();
    }

    /**
     * {@inheritdoc}
     *
     * @internal
     */
    public static function openAPIFormats(): array
    {
        return self::$openAPIFormats + parent::openAPIFormats();
    }

    /**
     * Array of nullable properties
     *
     * @return array<string, bool>
     */
    protected static function openAPINullables(): array
    {
        return self::$openAPINullables + parent::openAPINullables();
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
        'command',
    ];

    /**
     * The properties the api always sends, the inherited ones included.
     *
     * @return string[]
     */
    protected static function openAPIRequired(): array
    {
        return array_values(array_unique(array_merge(parent::openAPIRequired(), self::$openAPIRequired)));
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
        'command' => 'command'
    ];

    /**
     * Array of attributes to setter functions (for deserialization of responses)
     *
     * @var array<string, string>
     */
    protected static array $setters = [
        'command' => 'setCommand'
    ];

    /**
     * Array of attributes to getter functions (for serialization of requests)
     *
     * @var array<string, string>
     */
    protected static array $getters = [
        'command' => 'getCommand'
    ];

    /**
     * {@inheritdoc}
     *
     * @internal
     */
    public static function attributeMap(): array
    {
        return parent::attributeMap() + self::$attributeMap;
    }

    /**
     * {@inheritdoc}
     *
     * @internal
     */
    public static function setters(): array
    {
        return parent::setters() + self::$setters;
    }

    /**
     * {@inheritdoc}
     *
     * @internal
     */
    public static function getters(): array
    {
        return parent::getters() + self::$getters;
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
     * Pass what to set by name - `new UpdateContactRegistryPropertiesProcess(reservation: ...)` - and leave out what
     * stays unset: a property left unset is not sent, a getter of an unset one returns null
     * (or, for one the api always sends, throws a LogicException). Each value goes through
     * its setter, which checks it.
     *
     * @param array<string, mixed>|object|null $reservation Account reservation made for this process, map of currency and amount in cents
     * @param array<string, mixed>|object|null $transaction Account transaction made for this process, map of currency and amount in cents
     * @param array<string, mixed>|object|null $refund Account refund made for this process, map of currency and amount in cents
     * @param \RealtimeRegister\Model\UpdateContactRegistryPropertiesCommand|null $command
     * @param int|null $id The process ID
     * @param string|null $user The user that initiated the process, formatted as `{customerHandle}/{loginName}`
     * @param string|null $customer The customer the process belongs to
     * @param \RealtimeRegister\Model\ProcessStatus|null $status Status of the process
     * @param \DateTimeInterface|null $createdDate The date the process was created
     * @param \DateTimeInterface|null $updatedDate The date the process was last updated
     * @param \DateTimeInterface|null $startedDate The date the process was started
     * @param string|null $type The type of entity this process relates to, one of: `acme`, `billing`, `brand`, `brandTemplate`, `certificate`, `contact`, `contract`, `customer`, `dnstemplate`, `domain`, `host`, `notificationRule`, `notificationSchedule`, `process`, `registry-contact`, `role`, `sitelockAccount`, `sitelockSite`, `user`, `userrole`, `zone`
     * @param string|null $identifier The identifier of entity this process relates to (e.g. the domain name or contact handle)
     * @param string|null $action The action performed on the entity this process relates to, one of: `activate`, `addwebauthn`, `autoDelete`, `autoRenew`, `autoUpdate`, `bulkPushTransfer`, `charge`, `create`, `createapikey`, `createhmackey`, `createrecoverykeys`, `credit`, `deactivate`, `deactivatemfa`, `deactivatetotp`, `delete`, `deleteapikey`, `deletewebauthn`, `deposit`, `import`, `incomingInternalTransfer`, `incomingTransfer`, `keyRollover`, `minimumDepositAmount`, `negativeBalance`, `negativeBalanceReached`, `outgoingInternalTransfer`, `outgoingTransfer`, `pushTransfer`, `refund`, `reissue`, `renew`, `request`, `resetPassword`, `restore`, `revoke`, `setuptotp`, `sign`, `split`, `sync`, `update`, `validate`, `watermarks`
     * @param \RealtimeRegister\Model\ResumeType[]|null $resumeTypes The possible resume types for the process
     * @param \RealtimeRegister\Model\ProcessBillable[]|null $billables The products billed in this process
     * @param \RealtimeRegister\Model\SrsError|null $error The content of the error returned by the process
     * @param string|null $statusDetail Status detail of the process, a more detailed explanation why a process is in current status
     * @param string|null $commandType The type of the command used to start the process, which determines the shape of the command
     */
    public function __construct(
        array|object|null $reservation = null,
        array|object|null $transaction = null,
        array|object|null $refund = null,
        mixed $command = null,
        ?int $id = null,
        ?string $user = null,
        ?string $customer = null,
        ?\RealtimeRegister\Model\ProcessStatus $status = null,
        ?\DateTimeInterface $createdDate = null,
        ?\DateTimeInterface $updatedDate = null,
        ?\DateTimeInterface $startedDate = null,
        ?string $type = null,
        ?string $identifier = null,
        ?string $action = null,
        ?array $resumeTypes = null,
        ?array $billables = null,
        ?\RealtimeRegister\Model\SrsError $error = null,
        ?string $statusDetail = null,
        ?string $commandType = null,
    ) {
        parent::__construct();
        // a property the caller did not set stays unset - never the spec's `default`, which
        // is what the api applies to a property it is not sent; the setter's doc names it
        $this->container['command'] ??= null;
        if ($reservation !== null) {
            $this->setReservation($reservation);
        }
        if ($transaction !== null) {
            $this->setTransaction($transaction);
        }
        if ($refund !== null) {
            $this->setRefund($refund);
        }
        if ($command !== null) {
            $this->setCommand($command);
        }
        if ($id !== null) {
            $this->setId($id);
        }
        if ($user !== null) {
            $this->setUser($user);
        }
        if ($customer !== null) {
            $this->setCustomer($customer);
        }
        if ($status !== null) {
            $this->setStatus($status);
        }
        if ($createdDate !== null) {
            $this->setCreatedDate($createdDate);
        }
        if ($updatedDate !== null) {
            $this->setUpdatedDate($updatedDate);
        }
        if ($startedDate !== null) {
            $this->setStartedDate($startedDate);
        }
        if ($type !== null) {
            $this->setType($type);
        }
        if ($identifier !== null) {
            $this->setIdentifier($identifier);
        }
        if ($action !== null) {
            $this->setAction($action);
        }
        if ($resumeTypes !== null) {
            $this->setResumeTypes($resumeTypes);
        }
        if ($billables !== null) {
            $this->setBillables($billables);
        }
        if ($error !== null) {
            $this->setError($error);
        }
        if ($statusDetail !== null) {
            $this->setStatusDetail($statusDetail);
        }
        if ($commandType !== null) {
            $this->setCommandType($commandType);
        }
    }


    /**
     * @return \RealtimeRegister\Model\UpdateContactRegistryPropertiesCommand
     * @throws \LogicException when the model holds no command, which only a model built
     *         without it can lack
     */
    public function getCommand(): \RealtimeRegister\Model\UpdateContactRegistryPropertiesCommand
    {
        
        return $this->container['command'] ?? throw new \LogicException(sprintf('this %s holds no command, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets command.
     *
     * @param \RealtimeRegister\Model\UpdateContactRegistryPropertiesCommand $command
     *
     * @return $this
     */
    public function setCommand(mixed $command): static
    {
        // it narrows the type the parent declares, and php does not let an override narrow
        // a parameter type: the parameter keeps the parent's breadth and this checks the type
        if ($command !== null && !($command instanceof \RealtimeRegister\Model\UpdateContactRegistryPropertiesCommand)) {
            throw new InvalidArgumentException(sprintf('command of %s is a \RealtimeRegister\Model\UpdateContactRegistryPropertiesCommand, not %s', static::$openAPIModelName, get_debug_type($command)));
        }
        if ($command === null) {
            throw new InvalidArgumentException('command of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['command'] = $command;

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


