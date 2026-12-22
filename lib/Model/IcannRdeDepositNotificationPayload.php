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
 * The payload of an IcannRdeDepositNotification
 */
class IcannRdeDepositNotificationPayload extends NotificationPayload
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
    protected static string $openAPIModelName = 'IcannRdeDepositNotificationPayload';

    /**
     * Array of property to type mappings. Used for (de)serialization
     *
     * @var array<string, string>
     */
    protected static array $openAPITypes = [
        'error' => 'object',
        'status' => 'string',
        'ianaId' => 'int',
        'startDate' => '\DateTime',
        'endDate' => '\DateTime',
        'domainCountPerTld' => 'array<string,int>',
        'maxDomainId' => 'int',
        'incremental' => 'bool',
        'files' => 'array<string,int>',
        'domainCount' => 'int',
        'contactCount' => 'int'
    ];

    /**
     * Array of property to format mappings. Used for (de)serialization
     *
     * @var array<string, string|null>
     */
    protected static array $openAPIFormats = [
        'error' => null,
        'status' => null,
        'ianaId' => 'int32',
        'startDate' => 'date-time',
        'endDate' => 'date-time',
        'domainCountPerTld' => 'int32',
        'maxDomainId' => 'int64',
        'incremental' => null,
        'files' => 'int64',
        'domainCount' => 'int32',
        'contactCount' => 'int32'
    ];

    /**
     * Array of nullable properties. Used for (de)serialization
     *
     * @var array<string, bool>
     */
    protected static array $openAPINullables = [
        'error' => false,
        'status' => false,
        'ianaId' => false,
        'startDate' => false,
        'endDate' => false,
        'domainCountPerTld' => false,
        'maxDomainId' => false,
        'incremental' => false,
        'files' => false,
        'domainCount' => false,
        'contactCount' => false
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
        'error' => 'error',
        'status' => 'status',
        'ianaId' => 'ianaId',
        'startDate' => 'startDate',
        'endDate' => 'endDate',
        'domainCountPerTld' => 'domainCountPerTld',
        'maxDomainId' => 'maxDomainId',
        'incremental' => 'incremental',
        'files' => 'files',
        'domainCount' => 'domainCount',
        'contactCount' => 'contactCount'
    ];

    /**
     * Array of attributes to setter functions (for deserialization of responses)
     *
     * @var array<string, string>
     */
    protected static array $setters = [
        'error' => 'setError',
        'status' => 'setStatus',
        'ianaId' => 'setIanaId',
        'startDate' => 'setStartDate',
        'endDate' => 'setEndDate',
        'domainCountPerTld' => 'setDomainCountPerTld',
        'maxDomainId' => 'setMaxDomainId',
        'incremental' => 'setIncremental',
        'files' => 'setFiles',
        'domainCount' => 'setDomainCount',
        'contactCount' => 'setContactCount'
    ];

    /**
     * Array of attributes to getter functions (for serialization of requests)
     *
     * @var array<string, string>
     */
    protected static array $getters = [
        'error' => 'getError',
        'status' => 'getStatus',
        'ianaId' => 'getIanaId',
        'startDate' => 'getStartDate',
        'endDate' => 'getEndDate',
        'domainCountPerTld' => 'getDomainCountPerTld',
        'maxDomainId' => 'getMaxDomainId',
        'incremental' => 'getIncremental',
        'files' => 'getFiles',
        'domainCount' => 'getDomainCount',
        'contactCount' => 'getContactCount'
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
     * Pass what to set by name - `new IcannRdeDepositNotificationPayload(data: ...)` - and leave out what
     * stays unset: a property left unset is not sent, a getter of an unset one returns null
     * (or, for one the api always sends, throws a LogicException). Each value goes through
     * its setter, which checks it.
     *
     * @param array<string, mixed>|object|null $data Additional data of the notification, by name
     * @param array<string, mixed>|object|null $error The Java exception the deposit failed with, as serialised, including its stack trace
     * @param string|null $status The status of the deposit
     * @param int|null $ianaId The IANA ID of the registrar
     * @param \DateTimeInterface|null $startDate The start of the deposit
     * @param \DateTimeInterface|null $endDate The end of the deposit
     * @param array<string, mixed>|object|null $domainCountPerTld The number of domains in the deposit, by TLD
     * @param int|null $maxDomainId The highest domain ID in the deposit
     * @param bool|null $incremental Whether the deposit is incremental
     * @param array<string, mixed>|object|null $files The files of the deposit: their size in bytes, by file name
     * @param int|null $domainCount The number of domains in the deposit
     * @param int|null $contactCount The number of contacts in the deposit
     */
    public function __construct(
        array|object|null $data = null,
        array|object|null $error = null,
        ?string $status = null,
        ?int $ianaId = null,
        ?\DateTimeInterface $startDate = null,
        ?\DateTimeInterface $endDate = null,
        array|object|null $domainCountPerTld = null,
        ?int $maxDomainId = null,
        ?bool $incremental = null,
        array|object|null $files = null,
        ?int $domainCount = null,
        ?int $contactCount = null,
    ) {
        parent::__construct();
        // a property the caller did not set stays unset - never the spec's `default`, which
        // is what the api applies to a property it is not sent; the setter's doc names it
        $this->container['error'] ??= null;
        $this->container['status'] ??= null;
        $this->container['ianaId'] ??= null;
        $this->container['startDate'] ??= null;
        $this->container['endDate'] ??= null;
        $this->container['domainCountPerTld'] ??= null;
        $this->container['maxDomainId'] ??= null;
        $this->container['incremental'] ??= null;
        $this->container['files'] ??= null;
        $this->container['domainCount'] ??= null;
        $this->container['contactCount'] ??= null;
        if ($data !== null) {
            $this->setData($data);
        }
        if ($error !== null) {
            $this->setError($error);
        }
        if ($status !== null) {
            $this->setStatus($status);
        }
        if ($ianaId !== null) {
            $this->setIanaId($ianaId);
        }
        if ($startDate !== null) {
            $this->setStartDate($startDate);
        }
        if ($endDate !== null) {
            $this->setEndDate($endDate);
        }
        if ($domainCountPerTld !== null) {
            $this->setDomainCountPerTld($domainCountPerTld);
        }
        if ($maxDomainId !== null) {
            $this->setMaxDomainId($maxDomainId);
        }
        if ($incremental !== null) {
            $this->setIncremental($incremental);
        }
        if ($files !== null) {
            $this->setFiles($files);
        }
        if ($domainCount !== null) {
            $this->setDomainCount($domainCount);
        }
        if ($contactCount !== null) {
            $this->setContactCount($contactCount);
        }
    }


    /**
     * The Java exception the deposit failed with, as serialised, including its stack trace
     *
     * @return array<string, mixed>|object|null
     */
    public function getError(): array|object|null
    {
        
        return $this->container['error'];
        
    }

    /**
     * Sets error; null unsets it, and it is not sent.
     *
     * @param array<string, mixed>|object|null $error The Java exception the deposit failed with, as serialised, including its stack trace
     *
     * @return $this
     */
    public function setError(array|object|null $error): static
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
     * The status of the deposit
     *
     * @return string|null
     */
    public function getStatus(): ?string
    {
        
        return $this->container['status'];
        
    }

    /**
     * Sets status; null unsets it, and it is not sent.
     *
     * @param string|null $status The status of the deposit
     *
     * @return $this
     */
    public function setStatus(?string $status): static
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
     * The IANA ID of the registrar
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
     * @param int|null $ianaId The IANA ID of the registrar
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
     * The start of the deposit
     *
     * @return \DateTimeImmutable|null
     */
    public function getStartDate(): ?\DateTimeImmutable
    {
        
        return $this->container['startDate'];
        
    }

    /**
     * Sets startDate; null unsets it, and it is not sent.
     *
     * @param \DateTimeInterface|null $startDate The start of the deposit
     *
     * @return $this
     */
    public function setStartDate(?\DateTimeInterface $startDate): static
    {
        if ($startDate === null) {
            // unset: left out of what is sent
            $this->container['startDate'] = null;
            return $this;
        }
        // kept immutable: a caller's \DateTime changed later does not change this model
        $startDate = $startDate === null ? null : \DateTimeImmutable::createFromInterface($startDate);
        $this->container['startDate'] = $startDate;

        return $this;
    }

    /**
     * The end of the deposit
     *
     * @return \DateTimeImmutable|null
     */
    public function getEndDate(): ?\DateTimeImmutable
    {
        
        return $this->container['endDate'];
        
    }

    /**
     * Sets endDate; null unsets it, and it is not sent.
     *
     * @param \DateTimeInterface|null $endDate The end of the deposit
     *
     * @return $this
     */
    public function setEndDate(?\DateTimeInterface $endDate): static
    {
        if ($endDate === null) {
            // unset: left out of what is sent
            $this->container['endDate'] = null;
            return $this;
        }
        // kept immutable: a caller's \DateTime changed later does not change this model
        $endDate = $endDate === null ? null : \DateTimeImmutable::createFromInterface($endDate);
        $this->container['endDate'] = $endDate;

        return $this;
    }

    /**
     * The number of domains in the deposit, by TLD
     *
     * @return array<string, mixed>|object|null
     */
    public function getDomainCountPerTld(): array|object|null
    {
        
        return $this->container['domainCountPerTld'];
        
    }

    /**
     * Sets domainCountPerTld; null unsets it, and it is not sent.
     *
     * @param array<string, mixed>|object|null $domainCountPerTld The number of domains in the deposit, by TLD
     *
     * @return $this
     */
    public function setDomainCountPerTld(array|object|null $domainCountPerTld): static
    {
        if ($domainCountPerTld === null) {
            // unset: left out of what is sent
            $this->container['domainCountPerTld'] = null;
            return $this;
        }
        $this->container['domainCountPerTld'] = $domainCountPerTld;

        return $this;
    }

    /**
     * The highest domain ID in the deposit
     *
     * @return int|null
     */
    public function getMaxDomainId(): ?int
    {
        
        return $this->container['maxDomainId'];
        
    }

    /**
     * Sets maxDomainId; null unsets it, and it is not sent.
     *
     * @param int|null $maxDomainId The highest domain ID in the deposit
     *
     * @return $this
     */
    public function setMaxDomainId(?int $maxDomainId): static
    {
        if ($maxDomainId === null) {
            // unset: left out of what is sent
            $this->container['maxDomainId'] = null;
            return $this;
        }
        $this->container['maxDomainId'] = $maxDomainId;

        return $this;
    }

    /**
     * Whether the deposit is incremental
     *
     * @return bool|null
     */
    public function getIncremental(): ?bool
    {
        
        return $this->container['incremental'];
        
    }

    /**
     * Sets incremental; null unsets it, and it is not sent.
     *
     * @param bool|null $incremental Whether the deposit is incremental
     *
     * @return $this
     */
    public function setIncremental(?bool $incremental): static
    {
        if ($incremental === null) {
            // unset: left out of what is sent
            $this->container['incremental'] = null;
            return $this;
        }
        $this->container['incremental'] = $incremental;

        return $this;
    }

    /**
     * The files of the deposit: their size in bytes, by file name
     *
     * @return array<string, mixed>|object|null
     */
    public function getFiles(): array|object|null
    {
        
        return $this->container['files'];
        
    }

    /**
     * Sets files; null unsets it, and it is not sent.
     *
     * @param array<string, mixed>|object|null $files The files of the deposit: their size in bytes, by file name
     *
     * @return $this
     */
    public function setFiles(array|object|null $files): static
    {
        if ($files === null) {
            // unset: left out of what is sent
            $this->container['files'] = null;
            return $this;
        }
        $this->container['files'] = $files;

        return $this;
    }

    /**
     * The number of domains in the deposit
     *
     * @return int|null
     */
    public function getDomainCount(): ?int
    {
        
        return $this->container['domainCount'];
        
    }

    /**
     * Sets domainCount; null unsets it, and it is not sent.
     *
     * @param int|null $domainCount The number of domains in the deposit
     *
     * @return $this
     */
    public function setDomainCount(?int $domainCount): static
    {
        if ($domainCount === null) {
            // unset: left out of what is sent
            $this->container['domainCount'] = null;
            return $this;
        }
        $this->container['domainCount'] = $domainCount;

        return $this;
    }

    /**
     * The number of contacts in the deposit
     *
     * @return int|null
     */
    public function getContactCount(): ?int
    {
        
        return $this->container['contactCount'];
        
    }

    /**
     * Sets contactCount; null unsets it, and it is not sent.
     *
     * @param int|null $contactCount The number of contacts in the deposit
     *
     * @return $this
     */
    public function setContactCount(?int $contactCount): static
    {
        if ($contactCount === null) {
            // unset: left out of what is sent
            $this->container['contactCount'] = null;
            return $this;
        }
        $this->container['contactCount'] = $contactCount;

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


