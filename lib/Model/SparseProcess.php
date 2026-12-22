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
 * A process
 *
 * The shape a `fields` selection answers with: Process with every property optional. Only the guarantee differs - the properties, their types and their documentation are the same. Ask without `fields` to get a full Process and its guarantees back.
 */
class SparseProcess implements ModelInterface, JsonSerializable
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
    protected static string $openAPIModelName = 'SparseProcess';

    /**
     * Array of property to type mappings. Used for (de)serialization
     *
     * @var array<string, string>
     */
    protected static array $openAPITypes = [
        'reservation' => 'array<string,int>',
        'transaction' => 'array<string,int>',
        'refund' => 'array<string,int>',
        'command' => 'object',
        'id' => 'int',
        'user' => 'string',
        'customer' => 'string',
        'status' => '\RealtimeRegister\Model\ProcessStatus',
        'createdDate' => '\DateTime',
        'updatedDate' => '\DateTime',
        'startedDate' => '\DateTime',
        'type' => 'string',
        'identifier' => 'string',
        'action' => 'string',
        'resumeTypes' => '\RealtimeRegister\Model\ResumeType[]',
        'billables' => '\RealtimeRegister\Model\ProcessBillable[]',
        'error' => '\RealtimeRegister\Model\SrsError',
        'statusDetail' => 'string',
        'commandType' => 'string'
    ];

    /**
     * Array of property to format mappings. Used for (de)serialization
     *
     * @var array<string, string|null>
     */
    protected static array $openAPIFormats = [
        'reservation' => 'int64',
        'transaction' => 'int64',
        'refund' => 'int64',
        'command' => null,
        'id' => 'int64',
        'user' => null,
        'customer' => null,
        'status' => null,
        'createdDate' => 'date-time',
        'updatedDate' => 'date-time',
        'startedDate' => 'date-time',
        'type' => null,
        'identifier' => null,
        'action' => null,
        'resumeTypes' => null,
        'billables' => null,
        'error' => null,
        'statusDetail' => null,
        'commandType' => null
    ];

    /**
     * Array of nullable properties. Used for (de)serialization
     *
     * @var array<string, bool>
     */
    protected static array $openAPINullables = [
        'reservation' => false,
        'transaction' => false,
        'refund' => false,
        'command' => false,
        'id' => false,
        'user' => false,
        'customer' => false,
        'status' => false,
        'createdDate' => false,
        'updatedDate' => false,
        'startedDate' => false,
        'type' => false,
        'identifier' => false,
        'action' => false,
        'resumeTypes' => false,
        'billables' => false,
        'error' => false,
        'statusDetail' => false,
        'commandType' => false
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
        'reservation' => 'reservation',
        'transaction' => 'transaction',
        'refund' => 'refund',
        'command' => 'command',
        'id' => 'id',
        'user' => 'user',
        'customer' => 'customer',
        'status' => 'status',
        'createdDate' => 'createdDate',
        'updatedDate' => 'updatedDate',
        'startedDate' => 'startedDate',
        'type' => 'type',
        'identifier' => 'identifier',
        'action' => 'action',
        'resumeTypes' => 'resumeTypes',
        'billables' => 'billables',
        'error' => 'error',
        'statusDetail' => 'statusDetail',
        'commandType' => 'commandType'
    ];

    /**
     * Array of attributes to setter functions (for deserialization of responses)
     *
     * @var array<string, string>
     */
    protected static array $setters = [
        'reservation' => 'setReservation',
        'transaction' => 'setTransaction',
        'refund' => 'setRefund',
        'command' => 'setCommand',
        'id' => 'setId',
        'user' => 'setUser',
        'customer' => 'setCustomer',
        'status' => 'setStatus',
        'createdDate' => 'setCreatedDate',
        'updatedDate' => 'setUpdatedDate',
        'startedDate' => 'setStartedDate',
        'type' => 'setType',
        'identifier' => 'setIdentifier',
        'action' => 'setAction',
        'resumeTypes' => 'setResumeTypes',
        'billables' => 'setBillables',
        'error' => 'setError',
        'statusDetail' => 'setStatusDetail',
        'commandType' => 'setCommandType'
    ];

    /**
     * Array of attributes to getter functions (for serialization of requests)
     *
     * @var array<string, string>
     */
    protected static array $getters = [
        'reservation' => 'getReservation',
        'transaction' => 'getTransaction',
        'refund' => 'getRefund',
        'command' => 'getCommand',
        'id' => 'getId',
        'user' => 'getUser',
        'customer' => 'getCustomer',
        'status' => 'getStatus',
        'createdDate' => 'getCreatedDate',
        'updatedDate' => 'getUpdatedDate',
        'startedDate' => 'getStartedDate',
        'type' => 'getType',
        'identifier' => 'getIdentifier',
        'action' => 'getAction',
        'resumeTypes' => 'getResumeTypes',
        'billables' => 'getBillables',
        'error' => 'getError',
        'statusDetail' => 'getStatusDetail',
        'commandType' => 'getCommandType'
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
     * Pass what to set by name - `new SparseProcess(reservation: ...)` - and leave out what
     * stays unset: a property left unset is not sent, a getter of an unset one returns null
     * (or, for one the api always sends, throws a LogicException). Each value goes through
     * its setter, which checks it.
     *
     * @param array<string, mixed>|object|null $reservation Account reservation made for this process, map of currency and amount in cents
     * @param array<string, mixed>|object|null $transaction Account transaction made for this process, map of currency and amount in cents
     * @param array<string, mixed>|object|null $refund Account refund made for this process, map of currency and amount in cents
     * @param array<string, mixed>|object|null $command The content of the command used to start the process, its shape depends on the commandType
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
        array|object|null $command = null,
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
        // a property the caller did not set stays unset - never the spec's `default`, which
        // is what the api applies to a property it is not sent; the setter's doc names it
        $this->container['reservation'] ??= null;
        $this->container['transaction'] ??= null;
        $this->container['refund'] ??= null;
        $this->container['command'] ??= null;
        $this->container['id'] ??= null;
        $this->container['user'] ??= null;
        $this->container['customer'] ??= null;
        $this->container['status'] ??= null;
        $this->container['createdDate'] ??= null;
        $this->container['updatedDate'] ??= null;
        $this->container['startedDate'] ??= null;
        $this->container['type'] ??= null;
        $this->container['identifier'] ??= null;
        $this->container['action'] ??= null;
        $this->container['resumeTypes'] ??= null;
        $this->container['billables'] ??= null;
        $this->container['error'] ??= null;
        $this->container['statusDetail'] ??= null;
        $this->container['commandType'] ??= null;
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
     * Account reservation made for this process, map of currency and amount in cents
     *
     * @return array<string, mixed>|object|null
     */
    public function getReservation(): array|object|null
    {
        
        return $this->container['reservation'];
        
    }

    /**
     * Sets reservation; null unsets it, and it is not sent.
     *
     * @param array<string, mixed>|object|null $reservation Account reservation made for this process, map of currency and amount in cents
     *
     * @return $this
     */
    public function setReservation(array|object|null $reservation): static
    {
        if ($reservation === null) {
            // unset: left out of what is sent
            $this->container['reservation'] = null;
            return $this;
        }
        $this->container['reservation'] = $reservation;

        return $this;
    }

    /**
     * Account transaction made for this process, map of currency and amount in cents
     *
     * @return array<string, mixed>|object|null
     */
    public function getTransaction(): array|object|null
    {
        
        return $this->container['transaction'];
        
    }

    /**
     * Sets transaction; null unsets it, and it is not sent.
     *
     * @param array<string, mixed>|object|null $transaction Account transaction made for this process, map of currency and amount in cents
     *
     * @return $this
     */
    public function setTransaction(array|object|null $transaction): static
    {
        if ($transaction === null) {
            // unset: left out of what is sent
            $this->container['transaction'] = null;
            return $this;
        }
        $this->container['transaction'] = $transaction;

        return $this;
    }

    /**
     * Account refund made for this process, map of currency and amount in cents
     *
     * @return array<string, mixed>|object|null
     */
    public function getRefund(): array|object|null
    {
        
        return $this->container['refund'];
        
    }

    /**
     * Sets refund; null unsets it, and it is not sent.
     *
     * @param array<string, mixed>|object|null $refund Account refund made for this process, map of currency and amount in cents
     *
     * @return $this
     */
    public function setRefund(array|object|null $refund): static
    {
        if ($refund === null) {
            // unset: left out of what is sent
            $this->container['refund'] = null;
            return $this;
        }
        $this->container['refund'] = $refund;

        return $this;
    }

    /**
     * The content of the command used to start the process, its shape depends on the commandType
     *
     * @return array<string, mixed>|object|null
     */
    public function getCommand(): array|object|null
    {
        
        return $this->container['command'];
        
    }

    /**
     * Sets command; null unsets it, and it is not sent.
     *
     * @param array<string, mixed>|object|null $command The content of the command used to start the process, its shape depends on the commandType
     *
     * @return $this
     */
    public function setCommand(array|object|null $command): static
    {
        if ($command === null) {
            // unset: left out of what is sent
            $this->container['command'] = null;
            return $this;
        }
        $this->container['command'] = $command;

        return $this;
    }

    /**
     * The process ID
     *
     * @return int|null
     */
    public function getId(): ?int
    {
        
        return $this->container['id'];
        
    }

    /**
     * Sets id; null unsets it, and it is not sent.
     *
     * @param int|null $id The process ID
     *
     * @return $this
     */
    public function setId(?int $id): static
    {
        if ($id === null) {
            // unset: left out of what is sent
            $this->container['id'] = null;
            return $this;
        }
        $this->container['id'] = $id;

        return $this;
    }

    /**
     * The user that initiated the process, formatted as `{customerHandle}/{loginName}`
     *
     * @return string|null
     */
    public function getUser(): ?string
    {
        
        return $this->container['user'];
        
    }

    /**
     * Sets user; null unsets it, and it is not sent.
     *
     * @param string|null $user The user that initiated the process, formatted as `{customerHandle}/{loginName}`
     *
     * @return $this
     */
    public function setUser(?string $user): static
    {
        if ($user === null) {
            // unset: left out of what is sent
            $this->container['user'] = null;
            return $this;
        }
        $this->container['user'] = $user;

        return $this;
    }

    /**
     * The customer the process belongs to
     *
     * @return string|null
     */
    public function getCustomer(): ?string
    {
        
        return $this->container['customer'];
        
    }

    /**
     * Sets customer; null unsets it, and it is not sent.
     *
     * @param string|null $customer The customer the process belongs to
     *
     * @return $this
     */
    public function setCustomer(?string $customer): static
    {
        if ($customer === null) {
            // unset: left out of what is sent
            $this->container['customer'] = null;
            return $this;
        }
        if ((mb_strlen($customer) > 40)) {
            throw new InvalidArgumentException('invalid length for $customer of SparseProcess, must be smaller than or equal to 40.');
        }
        if ((mb_strlen($customer) < 3)) {
            throw new InvalidArgumentException('invalid length for $customer of SparseProcess, must be bigger than or equal to 3.');
        }

        $this->container['customer'] = $customer;

        return $this;
    }

    /**
     * Status of the process
     *
     * @return \RealtimeRegister\Model\ProcessStatus|null
     */
    public function getStatus(): ?\RealtimeRegister\Model\ProcessStatus
    {
        
        return $this->container['status'];
        
    }

    /**
     * Sets status; null unsets it, and it is not sent.
     *
     * @param \RealtimeRegister\Model\ProcessStatus|null $status Status of the process
     *
     * @return $this
     */
    public function setStatus(?\RealtimeRegister\Model\ProcessStatus $status): static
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
     * The date the process was created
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
     * @param \DateTimeInterface|null $createdDate The date the process was created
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
     * The date the process was last updated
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
     * @param \DateTimeInterface|null $updatedDate The date the process was last updated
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
     * The date the process was started
     *
     * @return \DateTimeImmutable|null
     */
    public function getStartedDate(): ?\DateTimeImmutable
    {
        
        return $this->container['startedDate'];
        
    }

    /**
     * Sets startedDate; null unsets it, and it is not sent.
     *
     * @param \DateTimeInterface|null $startedDate The date the process was started
     *
     * @return $this
     */
    public function setStartedDate(?\DateTimeInterface $startedDate): static
    {
        if ($startedDate === null) {
            // unset: left out of what is sent
            $this->container['startedDate'] = null;
            return $this;
        }
        // kept immutable: a caller's \DateTime changed later does not change this model
        $startedDate = $startedDate === null ? null : \DateTimeImmutable::createFromInterface($startedDate);
        $this->container['startedDate'] = $startedDate;

        return $this;
    }

    /**
     * The type of entity this process relates to, one of: `acme`, `billing`, `brand`, `brandTemplate`, `certificate`, `contact`, `contract`, `customer`, `dnstemplate`, `domain`, `host`, `notificationRule`, `notificationSchedule`, `process`, `registry-contact`, `role`, `sitelockAccount`, `sitelockSite`, `user`, `userrole`, `zone`
     *
     * @return string|null
     */
    public function getType(): ?string
    {
        
        return $this->container['type'];
        
    }

    /**
     * Sets type; null unsets it, and it is not sent.
     *
     * @param string|null $type The type of entity this process relates to, one of: `acme`, `billing`, `brand`, `brandTemplate`, `certificate`, `contact`, `contract`, `customer`, `dnstemplate`, `domain`, `host`, `notificationRule`, `notificationSchedule`, `process`, `registry-contact`, `role`, `sitelockAccount`, `sitelockSite`, `user`, `userrole`, `zone`
     *
     * @return $this
     */
    public function setType(?string $type): static
    {
        if ($type === null) {
            // unset: left out of what is sent
            $this->container['type'] = null;
            return $this;
        }
        $this->container['type'] = $type;

        return $this;
    }

    /**
     * The identifier of entity this process relates to (e.g. the domain name or contact handle)
     *
     * @return string|null
     */
    public function getIdentifier(): ?string
    {
        
        return $this->container['identifier'];
        
    }

    /**
     * Sets identifier; null unsets it, and it is not sent.
     *
     * @param string|null $identifier The identifier of entity this process relates to (e.g. the domain name or contact handle)
     *
     * @return $this
     */
    public function setIdentifier(?string $identifier): static
    {
        if ($identifier === null) {
            // unset: left out of what is sent
            $this->container['identifier'] = null;
            return $this;
        }
        $this->container['identifier'] = $identifier;

        return $this;
    }

    /**
     * The action performed on the entity this process relates to, one of: `activate`, `addwebauthn`, `autoDelete`, `autoRenew`, `autoUpdate`, `bulkPushTransfer`, `charge`, `create`, `createapikey`, `createhmackey`, `createrecoverykeys`, `credit`, `deactivate`, `deactivatemfa`, `deactivatetotp`, `delete`, `deleteapikey`, `deletewebauthn`, `deposit`, `import`, `incomingInternalTransfer`, `incomingTransfer`, `keyRollover`, `minimumDepositAmount`, `negativeBalance`, `negativeBalanceReached`, `outgoingInternalTransfer`, `outgoingTransfer`, `pushTransfer`, `refund`, `reissue`, `renew`, `request`, `resetPassword`, `restore`, `revoke`, `setuptotp`, `sign`, `split`, `sync`, `update`, `validate`, `watermarks`
     *
     * @return string|null
     */
    public function getAction(): ?string
    {
        
        return $this->container['action'];
        
    }

    /**
     * Sets action; null unsets it, and it is not sent.
     *
     * @param string|null $action The action performed on the entity this process relates to, one of: `activate`, `addwebauthn`, `autoDelete`, `autoRenew`, `autoUpdate`, `bulkPushTransfer`, `charge`, `create`, `createapikey`, `createhmackey`, `createrecoverykeys`, `credit`, `deactivate`, `deactivatemfa`, `deactivatetotp`, `delete`, `deleteapikey`, `deletewebauthn`, `deposit`, `import`, `incomingInternalTransfer`, `incomingTransfer`, `keyRollover`, `minimumDepositAmount`, `negativeBalance`, `negativeBalanceReached`, `outgoingInternalTransfer`, `outgoingTransfer`, `pushTransfer`, `refund`, `reissue`, `renew`, `request`, `resetPassword`, `restore`, `revoke`, `setuptotp`, `sign`, `split`, `sync`, `update`, `validate`, `watermarks`
     *
     * @return $this
     */
    public function setAction(?string $action): static
    {
        if ($action === null) {
            // unset: left out of what is sent
            $this->container['action'] = null;
            return $this;
        }
        $this->container['action'] = $action;

        return $this;
    }

    /**
     * The possible resume types for the process
     *
     * @return \RealtimeRegister\Model\ResumeType[]|null
     */
    public function getResumeTypes(): ?array
    {
        
        return $this->container['resumeTypes'];
        
    }

    /**
     * Sets resumeTypes; null unsets it, and it is not sent.
     *
     * @param \RealtimeRegister\Model\ResumeType[]|null $resumeTypes The possible resume types for the process
     *
     * @return $this
     */
    public function setResumeTypes(?array $resumeTypes): static
    {
        if ($resumeTypes === null) {
            // unset: left out of what is sent
            $this->container['resumeTypes'] = null;
            return $this;
        }

        $this->container['resumeTypes'] = $resumeTypes;

        return $this;
    }

    /**
     * The products billed in this process
     *
     * @return \RealtimeRegister\Model\ProcessBillable[]|null
     */
    public function getBillables(): ?array
    {
        
        return $this->container['billables'];
        
    }

    /**
     * Sets billables; null unsets it, and it is not sent.
     *
     * @param \RealtimeRegister\Model\ProcessBillable[]|null $billables The products billed in this process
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
     * The content of the error returned by the process
     *
     * @return \RealtimeRegister\Model\SrsError|null
     */
    public function getError(): ?\RealtimeRegister\Model\SrsError
    {
        
        return $this->container['error'];
        
    }

    /**
     * Sets error; null unsets it, and it is not sent.
     *
     * @param \RealtimeRegister\Model\SrsError|null $error The content of the error returned by the process
     *
     * @return $this
     */
    public function setError(?\RealtimeRegister\Model\SrsError $error): static
    {
        if ($error === null) {
            // unset: left out of what is sent
            $this->container['error'] = null;
            return $this;
        }
        $this->container['error'] = $error;

        return $this;
    }

    /**
     * Status detail of the process, a more detailed explanation why a process is in current status
     *
     * @return string|null
     */
    public function getStatusDetail(): ?string
    {
        
        return $this->container['statusDetail'];
        
    }

    /**
     * Sets statusDetail; null unsets it, and it is not sent.
     *
     * @param string|null $statusDetail Status detail of the process, a more detailed explanation why a process is in current status
     *
     * @return $this
     */
    public function setStatusDetail(?string $statusDetail): static
    {
        if ($statusDetail === null) {
            // unset: left out of what is sent
            $this->container['statusDetail'] = null;
            return $this;
        }
        $this->container['statusDetail'] = $statusDetail;

        return $this;
    }

    /**
     * The type of the command used to start the process, which determines the shape of the command
     *
     * @return string|null
     */
    public function getCommandType(): ?string
    {
        
        return $this->container['commandType'];
        
    }

    /**
     * Sets commandType; null unsets it, and it is not sent.
     *
     * @param string|null $commandType The type of the command used to start the process, which determines the shape of the command
     *
     * @return $this
     */
    public function setCommandType(?string $commandType): static
    {
        if ($commandType === null) {
            // unset: left out of what is sent
            $this->container['commandType'] = null;
            return $this;
        }
        $this->container['commandType'] = $commandType;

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


