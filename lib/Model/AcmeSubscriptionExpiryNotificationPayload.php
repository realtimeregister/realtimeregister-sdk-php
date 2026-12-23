<?php
/**
 * Realtime Register api client for php - api version 2.18.1.
 *
 * Generated from the api's OpenAPI document; a change made here is lost when it is generated again.
 */

namespace RealtimeRegister\Model;

use InvalidArgumentException;
use ReturnTypeWillChange;
use RealtimeRegister\ObjectSerializer;

/**
 * The payload of an AcmeSubscriptionExpiryReportNotification
 */
class AcmeSubscriptionExpiryNotificationPayload extends NotificationPayload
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
    protected static string $openAPIModelName = 'AcmeSubscriptionExpiryNotificationPayload';

    /**
     * Array of property to type mappings. Used for (de)serialization
     *
     * @var array<string, string>
     */
    protected static array $openAPITypes = [
        'renewSubscriptions' => '\RealtimeRegister\Model\AcmeSubscriptionPayload[]',
        'renewQuotes' => 'array<string,\RealtimeRegister\Model\Quote>',
        'expireSubscriptions' => '\RealtimeRegister\Model\AcmeSubscriptionPayload[]',
        'currentCredit' => 'array<string,int>',
        'quoteTotal' => 'array<string,int>'
    ];

    /**
     * Array of property to format mappings. Used for (de)serialization
     *
     * @var array<string, string|null>
     */
    protected static array $openAPIFormats = [
        'renewSubscriptions' => null,
        'renewQuotes' => null,
        'expireSubscriptions' => null,
        'currentCredit' => 'int64',
        'quoteTotal' => 'int64'
    ];

    /**
     * Array of nullable properties. Used for (de)serialization
     *
     * @var array<string, bool>
     */
    protected static array $openAPINullables = [
        'renewSubscriptions' => false,
        'renewQuotes' => false,
        'expireSubscriptions' => false,
        'currentCredit' => false,
        'quoteTotal' => false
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
        'renewSubscriptions' => 'renewSubscriptions',
        'renewQuotes' => 'renewQuotes',
        'expireSubscriptions' => 'expireSubscriptions',
        'currentCredit' => 'currentCredit',
        'quoteTotal' => 'quoteTotal'
    ];

    /**
     * Array of attributes to setter functions (for deserialization of responses)
     *
     * @var array<string, string>
     */
    protected static array $setters = [
        'renewSubscriptions' => 'setRenewSubscriptions',
        'renewQuotes' => 'setRenewQuotes',
        'expireSubscriptions' => 'setExpireSubscriptions',
        'currentCredit' => 'setCurrentCredit',
        'quoteTotal' => 'setQuoteTotal'
    ];

    /**
     * Array of attributes to getter functions (for serialization of requests)
     *
     * @var array<string, string>
     */
    protected static array $getters = [
        'renewSubscriptions' => 'getRenewSubscriptions',
        'renewQuotes' => 'getRenewQuotes',
        'expireSubscriptions' => 'getExpireSubscriptions',
        'currentCredit' => 'getCurrentCredit',
        'quoteTotal' => 'getQuoteTotal'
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
     * Pass what to set by name - `new AcmeSubscriptionExpiryNotificationPayload(data: ...)` - and leave out what
     * stays unset: a property left unset is not sent, a getter of an unset one returns null
     * (or, for one the api always sends, throws a LogicException). Each value goes through
     * its setter, which checks it.
     *
     * @param array<string, mixed>|object|null $data Additional data of the notification, by name
     * @param \RealtimeRegister\Model\AcmeSubscriptionPayload[]|null $renewSubscriptions The subscriptions that will be renewed automatically
     * @param array<string, mixed>|object|null $renewQuotes The renewal quote of each subscription that will be renewed, by subscription ID
     * @param \RealtimeRegister\Model\AcmeSubscriptionPayload[]|null $expireSubscriptions The subscriptions that will expire
     * @param array<string, mixed>|object|null $currentCredit The current balance of each account of the customer, in cents, by currency
     * @param array<string, mixed>|object|null $quoteTotal The total of the renewal quotes, in cents, by currency
     */
    public function __construct(
        array|object|null $data = null,
        ?array $renewSubscriptions = null,
        array|object|null $renewQuotes = null,
        ?array $expireSubscriptions = null,
        array|object|null $currentCredit = null,
        array|object|null $quoteTotal = null,
    ) {
        parent::__construct();
        // a property the caller did not set stays unset - never the spec's `default`, which
        // is what the api applies to a property it is not sent; the setter's doc names it
        $this->container['renewSubscriptions'] ??= null;
        $this->container['renewQuotes'] ??= null;
        $this->container['expireSubscriptions'] ??= null;
        $this->container['currentCredit'] ??= null;
        $this->container['quoteTotal'] ??= null;
        if ($data !== null) {
            $this->setData($data);
        }
        if ($renewSubscriptions !== null) {
            $this->setRenewSubscriptions($renewSubscriptions);
        }
        if ($renewQuotes !== null) {
            $this->setRenewQuotes($renewQuotes);
        }
        if ($expireSubscriptions !== null) {
            $this->setExpireSubscriptions($expireSubscriptions);
        }
        if ($currentCredit !== null) {
            $this->setCurrentCredit($currentCredit);
        }
        if ($quoteTotal !== null) {
            $this->setQuoteTotal($quoteTotal);
        }
    }


    /**
     * The subscriptions that will be renewed automatically
     *
     * @return \RealtimeRegister\Model\AcmeSubscriptionPayload[]|null
     */
    public function getRenewSubscriptions(): ?array
    {
        
        return $this->container['renewSubscriptions'];
        
    }

    /**
     * Sets renewSubscriptions; null unsets it, and it is not sent.
     *
     * @param \RealtimeRegister\Model\AcmeSubscriptionPayload[]|null $renewSubscriptions The subscriptions that will be renewed automatically
     *
     * @return $this
     */
    public function setRenewSubscriptions(?array $renewSubscriptions): static
    {
        if ($renewSubscriptions === null) {
            // unset: left out of what is sent
            $this->container['renewSubscriptions'] = null;
            return $this;
        }
        $this->container['renewSubscriptions'] = $renewSubscriptions;

        return $this;
    }

    /**
     * The renewal quote of each subscription that will be renewed, by subscription ID
     *
     * @return array<string, mixed>|object|null
     */
    public function getRenewQuotes(): array|object|null
    {
        
        return $this->container['renewQuotes'];
        
    }

    /**
     * Sets renewQuotes; null unsets it, and it is not sent.
     *
     * @param array<string, mixed>|object|null $renewQuotes The renewal quote of each subscription that will be renewed, by subscription ID
     *
     * @return $this
     */
    public function setRenewQuotes(array|object|null $renewQuotes): static
    {
        if ($renewQuotes === null) {
            // unset: left out of what is sent
            $this->container['renewQuotes'] = null;
            return $this;
        }
        $this->container['renewQuotes'] = $renewQuotes;

        return $this;
    }

    /**
     * The subscriptions that will expire
     *
     * @return \RealtimeRegister\Model\AcmeSubscriptionPayload[]|null
     */
    public function getExpireSubscriptions(): ?array
    {
        
        return $this->container['expireSubscriptions'];
        
    }

    /**
     * Sets expireSubscriptions; null unsets it, and it is not sent.
     *
     * @param \RealtimeRegister\Model\AcmeSubscriptionPayload[]|null $expireSubscriptions The subscriptions that will expire
     *
     * @return $this
     */
    public function setExpireSubscriptions(?array $expireSubscriptions): static
    {
        if ($expireSubscriptions === null) {
            // unset: left out of what is sent
            $this->container['expireSubscriptions'] = null;
            return $this;
        }
        $this->container['expireSubscriptions'] = $expireSubscriptions;

        return $this;
    }

    /**
     * The current balance of each account of the customer, in cents, by currency
     *
     * @return array<string, mixed>|object|null
     */
    public function getCurrentCredit(): array|object|null
    {
        
        return $this->container['currentCredit'];
        
    }

    /**
     * Sets currentCredit; null unsets it, and it is not sent.
     *
     * @param array<string, mixed>|object|null $currentCredit The current balance of each account of the customer, in cents, by currency
     *
     * @return $this
     */
    public function setCurrentCredit(array|object|null $currentCredit): static
    {
        if ($currentCredit === null) {
            // unset: left out of what is sent
            $this->container['currentCredit'] = null;
            return $this;
        }
        $this->container['currentCredit'] = $currentCredit;

        return $this;
    }

    /**
     * The total of the renewal quotes, in cents, by currency
     *
     * @return array<string, mixed>|object|null
     */
    public function getQuoteTotal(): array|object|null
    {
        
        return $this->container['quoteTotal'];
        
    }

    /**
     * Sets quoteTotal; null unsets it, and it is not sent.
     *
     * @param array<string, mixed>|object|null $quoteTotal The total of the renewal quotes, in cents, by currency
     *
     * @return $this
     */
    public function setQuoteTotal(array|object|null $quoteTotal): static
    {
        if ($quoteTotal === null) {
            // unset: left out of what is sent
            $this->container['quoteTotal'] = null;
            return $this;
        }
        $this->container['quoteTotal'] = $quoteTotal;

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


