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
 * The payload of a DomainExpiryReportNotification
 */
class DomainExpiryNotificationPayload extends NotificationPayload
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
    protected static string $openAPIModelName = 'DomainExpiryNotificationPayload';

    /**
     * Array of property to type mappings. Used for (de)serialization
     *
     * @var array<string, string>
     */
    protected static array $openAPITypes = [
        'renewDomains' => 'array<string,\DateTime>',
        'renewQuotes' => 'array<string,\RealtimeRegister\Model\Quote>',
        'expireDomains' => 'array<string,\DateTime>',
        'renewalWindows' => 'array<string,\DateTime>',
        'premiumDomains' => 'string[]',
        'currentCredit' => 'array<string,int>',
        'estimatedCredit' => 'array<string,int>',
        'totalInPrimaryCurrency' => 'array<string,int>',
        'creditCritical' => 'bool',
        'quoteTotal' => 'array<string,int>'
    ];

    /**
     * Array of property to format mappings. Used for (de)serialization
     *
     * @var array<string, string|null>
     */
    protected static array $openAPIFormats = [
        'renewDomains' => 'date-time',
        'renewQuotes' => null,
        'expireDomains' => 'date-time',
        'renewalWindows' => 'date-time',
        'premiumDomains' => null,
        'currentCredit' => 'int64',
        'estimatedCredit' => 'int64',
        'totalInPrimaryCurrency' => 'int64',
        'creditCritical' => null,
        'quoteTotal' => 'int64'
    ];

    /**
     * Array of nullable properties. Used for (de)serialization
     *
     * @var array<string, bool>
     */
    protected static array $openAPINullables = [
        'renewDomains' => false,
        'renewQuotes' => false,
        'expireDomains' => false,
        'renewalWindows' => false,
        'premiumDomains' => false,
        'currentCredit' => false,
        'estimatedCredit' => false,
        'totalInPrimaryCurrency' => true,
        'creditCritical' => false,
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
        'renewDomains' => 'renewDomains',
        'renewQuotes' => 'renewQuotes',
        'expireDomains' => 'expireDomains',
        'renewalWindows' => 'renewalWindows',
        'premiumDomains' => 'premiumDomains',
        'currentCredit' => 'currentCredit',
        'estimatedCredit' => 'estimatedCredit',
        'totalInPrimaryCurrency' => 'totalInPrimaryCurrency',
        'creditCritical' => 'creditCritical',
        'quoteTotal' => 'quoteTotal'
    ];

    /**
     * Array of attributes to setter functions (for deserialization of responses)
     *
     * @var array<string, string>
     */
    protected static array $setters = [
        'renewDomains' => 'setRenewDomains',
        'renewQuotes' => 'setRenewQuotes',
        'expireDomains' => 'setExpireDomains',
        'renewalWindows' => 'setRenewalWindows',
        'premiumDomains' => 'setPremiumDomains',
        'currentCredit' => 'setCurrentCredit',
        'estimatedCredit' => 'setEstimatedCredit',
        'totalInPrimaryCurrency' => 'setTotalInPrimaryCurrency',
        'creditCritical' => 'setCreditCritical',
        'quoteTotal' => 'setQuoteTotal'
    ];

    /**
     * Array of attributes to getter functions (for serialization of requests)
     *
     * @var array<string, string>
     */
    protected static array $getters = [
        'renewDomains' => 'getRenewDomains',
        'renewQuotes' => 'getRenewQuotes',
        'expireDomains' => 'getExpireDomains',
        'renewalWindows' => 'getRenewalWindows',
        'premiumDomains' => 'getPremiumDomains',
        'currentCredit' => 'getCurrentCredit',
        'estimatedCredit' => 'getEstimatedCredit',
        'totalInPrimaryCurrency' => 'getTotalInPrimaryCurrency',
        'creditCritical' => 'getCreditCritical',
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
     * Pass what to set by name - `new DomainExpiryNotificationPayload(data: ...)` - and leave out what
     * stays unset: a property left unset is not sent, a getter of an unset one returns null
     * (or, for one the api always sends, throws a LogicException). Each value goes through
     * its setter, which checks it.
     *
     * @param array<string, mixed>|object|null $data Additional data of the notification, by name
     * @param array<string, mixed>|object|null $renewDomains The domains that will be renewed automatically: their expiry date, by domain name
     * @param array<string, mixed>|object|null $renewQuotes The renewal quote of each domain that will be renewed, by domain name
     * @param array<string, mixed>|object|null $expireDomains The domains that will expire: their expiry date, by domain name
     * @param array<string, mixed>|object|null $renewalWindows The date before which each domain that will expire has to be renewed (its expiry date minus the expiry date offset of its registry), by domain name
     * @param string[]|null $premiumDomains The premium domains in the report
     * @param array<string, mixed>|object|null $currentCredit The current balance of each account of the customer, in cents, by currency
     * @param array<string, mixed>|object|null $estimatedCredit The estimated balance of each account of the customer at the end of the reporting period, in cents, by currency
     * @param array<string, mixed>|object|null $totalInPrimaryCurrency The total of the renewal quotes in the primary currency of the customer: a single entry, the amount in cents by currency. Null when the customer has no primary currency.
     * @param bool|null $creditCritical Whether the estimated balance is too low to cover the renewals
     * @param array<string, mixed>|object|null $quoteTotal The total of the renewal quotes, in cents, by currency
     */
    public function __construct(
        array|object|null $data = null,
        array|object|null $renewDomains = null,
        array|object|null $renewQuotes = null,
        array|object|null $expireDomains = null,
        array|object|null $renewalWindows = null,
        ?array $premiumDomains = null,
        array|object|null $currentCredit = null,
        array|object|null $estimatedCredit = null,
        array|object|null $totalInPrimaryCurrency = null,
        ?bool $creditCritical = null,
        array|object|null $quoteTotal = null,
    ) {
        parent::__construct();
        // a property the caller did not set stays unset - never the spec's `default`, which
        // is what the api applies to a property it is not sent; the setter's doc names it
        $this->container['renewDomains'] ??= null;
        $this->container['renewQuotes'] ??= null;
        $this->container['expireDomains'] ??= null;
        $this->container['renewalWindows'] ??= null;
        $this->container['premiumDomains'] ??= null;
        $this->container['currentCredit'] ??= null;
        $this->container['estimatedCredit'] ??= null;
        $this->container['totalInPrimaryCurrency'] ??= null;
        $this->container['creditCritical'] ??= null;
        $this->container['quoteTotal'] ??= null;
        if ($data !== null) {
            $this->setData($data);
        }
        if ($renewDomains !== null) {
            $this->setRenewDomains($renewDomains);
        }
        if ($renewQuotes !== null) {
            $this->setRenewQuotes($renewQuotes);
        }
        if ($expireDomains !== null) {
            $this->setExpireDomains($expireDomains);
        }
        if ($renewalWindows !== null) {
            $this->setRenewalWindows($renewalWindows);
        }
        if ($premiumDomains !== null) {
            $this->setPremiumDomains($premiumDomains);
        }
        if ($currentCredit !== null) {
            $this->setCurrentCredit($currentCredit);
        }
        if ($estimatedCredit !== null) {
            $this->setEstimatedCredit($estimatedCredit);
        }
        if ($totalInPrimaryCurrency !== null) {
            $this->setTotalInPrimaryCurrency($totalInPrimaryCurrency);
        }
        if ($creditCritical !== null) {
            $this->setCreditCritical($creditCritical);
        }
        if ($quoteTotal !== null) {
            $this->setQuoteTotal($quoteTotal);
        }
    }


    /**
     * The domains that will be renewed automatically: their expiry date, by domain name
     *
     * @return array<string, mixed>|object|null
     */
    public function getRenewDomains(): array|object|null
    {
        
        return $this->container['renewDomains'];
        
    }

    /**
     * Sets renewDomains; null unsets it, and it is not sent.
     *
     * @param array<string, mixed>|object|null $renewDomains The domains that will be renewed automatically: their expiry date, by domain name
     *
     * @return $this
     */
    public function setRenewDomains(array|object|null $renewDomains): static
    {
        if ($renewDomains === null) {
            // unset: left out of what is sent
            $this->container['renewDomains'] = null;
            return $this;
        }
        $this->container['renewDomains'] = $renewDomains;

        return $this;
    }

    /**
     * The renewal quote of each domain that will be renewed, by domain name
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
     * @param array<string, mixed>|object|null $renewQuotes The renewal quote of each domain that will be renewed, by domain name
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
     * The domains that will expire: their expiry date, by domain name
     *
     * @return array<string, mixed>|object|null
     */
    public function getExpireDomains(): array|object|null
    {
        
        return $this->container['expireDomains'];
        
    }

    /**
     * Sets expireDomains; null unsets it, and it is not sent.
     *
     * @param array<string, mixed>|object|null $expireDomains The domains that will expire: their expiry date, by domain name
     *
     * @return $this
     */
    public function setExpireDomains(array|object|null $expireDomains): static
    {
        if ($expireDomains === null) {
            // unset: left out of what is sent
            $this->container['expireDomains'] = null;
            return $this;
        }
        $this->container['expireDomains'] = $expireDomains;

        return $this;
    }

    /**
     * The date before which each domain that will expire has to be renewed (its expiry date minus the expiry date offset of its registry), by domain name
     *
     * @return array<string, mixed>|object|null
     */
    public function getRenewalWindows(): array|object|null
    {
        
        return $this->container['renewalWindows'];
        
    }

    /**
     * Sets renewalWindows; null unsets it, and it is not sent.
     *
     * @param array<string, mixed>|object|null $renewalWindows The date before which each domain that will expire has to be renewed (its expiry date minus the expiry date offset of its registry), by domain name
     *
     * @return $this
     */
    public function setRenewalWindows(array|object|null $renewalWindows): static
    {
        if ($renewalWindows === null) {
            // unset: left out of what is sent
            $this->container['renewalWindows'] = null;
            return $this;
        }
        $this->container['renewalWindows'] = $renewalWindows;

        return $this;
    }

    /**
     * The premium domains in the report
     *
     * @return string[]|null
     */
    public function getPremiumDomains(): ?array
    {
        
        return $this->container['premiumDomains'];
        
    }

    /**
     * Sets premiumDomains; null unsets it, and it is not sent.
     *
     * @param string[]|null $premiumDomains The premium domains in the report
     *
     * @return $this
     */
    public function setPremiumDomains(?array $premiumDomains): static
    {
        if ($premiumDomains === null) {
            // unset: left out of what is sent
            $this->container['premiumDomains'] = null;
            return $this;
        }

        $this->container['premiumDomains'] = $premiumDomains;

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
     * The estimated balance of each account of the customer at the end of the reporting period, in cents, by currency
     *
     * @return array<string, mixed>|object|null
     */
    public function getEstimatedCredit(): array|object|null
    {
        
        return $this->container['estimatedCredit'];
        
    }

    /**
     * Sets estimatedCredit; null unsets it, and it is not sent.
     *
     * @param array<string, mixed>|object|null $estimatedCredit The estimated balance of each account of the customer at the end of the reporting period, in cents, by currency
     *
     * @return $this
     */
    public function setEstimatedCredit(array|object|null $estimatedCredit): static
    {
        if ($estimatedCredit === null) {
            // unset: left out of what is sent
            $this->container['estimatedCredit'] = null;
            return $this;
        }
        $this->container['estimatedCredit'] = $estimatedCredit;

        return $this;
    }

    /**
     * The total of the renewal quotes in the primary currency of the customer: a single entry, the amount in cents by currency. Null when the customer has no primary currency.
     *
     * @return array<string, mixed>|object|null
     */
    public function getTotalInPrimaryCurrency(): array|object|null
    {
        
        return $this->container['totalInPrimaryCurrency'];
        
    }

    /**
     * Sets totalInPrimaryCurrency.
     *
     * @param array<string, mixed>|object|null|null $totalInPrimaryCurrency The total of the renewal quotes in the primary currency of the customer: a single entry, the amount in cents by currency. Null when the customer has no primary currency.
     *
     * @return $this
     */
    public function setTotalInPrimaryCurrency(array|object|null $totalInPrimaryCurrency): static
    {
        if (is_null($totalInPrimaryCurrency)) {
            array_push($this->openAPINullablesSetToNull, 'totalInPrimaryCurrency');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('totalInPrimaryCurrency', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['totalInPrimaryCurrency'] = $totalInPrimaryCurrency;

        return $this;
    }

    /**
     * Whether the estimated balance is too low to cover the renewals
     *
     * @return bool|null
     */
    public function getCreditCritical(): ?bool
    {
        
        return $this->container['creditCritical'];
        
    }

    /**
     * Sets creditCritical; null unsets it, and it is not sent.
     *
     * @param bool|null $creditCritical Whether the estimated balance is too low to cover the renewals
     *
     * @return $this
     */
    public function setCreditCritical(?bool $creditCritical): static
    {
        if ($creditCritical === null) {
            // unset: left out of what is sent
            $this->container['creditCritical'] = null;
            return $this;
        }
        $this->container['creditCritical'] = $creditCritical;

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


