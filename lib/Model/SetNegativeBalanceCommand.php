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
 * The command of a billing negativeBalance process.
 */
class SetNegativeBalanceCommand implements ModelInterface, JsonSerializable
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
    protected static string $openAPIModelName = 'SetNegativeBalanceCommand';

    /**
     * Array of property to type mappings. Used for (de)serialization
     *
     * @var array<string, string>
     */
    protected static array $openAPITypes = [
        'minimumMarkup' => 'int',
        'limit' => 'int',
        'softLimit' => 'int',
        'accountLock' => 'int',
        'currency' => 'string',
        'markup' => 'array<string,float>'
    ];

    /**
     * Array of property to format mappings. Used for (de)serialization
     *
     * @var array<string, string|null>
     */
    protected static array $openAPIFormats = [
        'minimumMarkup' => 'int64',
        'limit' => 'int64',
        'softLimit' => 'int64',
        'accountLock' => 'int32',
        'currency' => null,
        'markup' => null
    ];

    /**
     * Array of nullable properties. Used for (de)serialization
     *
     * @var array<string, bool>
     */
    protected static array $openAPINullables = [
        'minimumMarkup' => false,
        'limit' => false,
        'softLimit' => false,
        'accountLock' => false,
        'currency' => false,
        'markup' => false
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
        'minimumMarkup',
        'limit',
        'softLimit',
        'accountLock',
        'currency',
        'markup',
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
        'minimumMarkup' => 'minimumMarkup',
        'limit' => 'limit',
        'softLimit' => 'softLimit',
        'accountLock' => 'accountLock',
        'currency' => 'currency',
        'markup' => 'markup'
    ];

    /**
     * Array of attributes to setter functions (for deserialization of responses)
     *
     * @var array<string, string>
     */
    protected static array $setters = [
        'minimumMarkup' => 'setMinimumMarkup',
        'limit' => 'setLimit',
        'softLimit' => 'setSoftLimit',
        'accountLock' => 'setAccountLock',
        'currency' => 'setCurrency',
        'markup' => 'setMarkup'
    ];

    /**
     * Array of attributes to getter functions (for serialization of requests)
     *
     * @var array<string, string>
     */
    protected static array $getters = [
        'minimumMarkup' => 'getMinimumMarkup',
        'limit' => 'getLimit',
        'softLimit' => 'getSoftLimit',
        'accountLock' => 'getAccountLock',
        'currency' => 'getCurrency',
        'markup' => 'getMarkup'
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
     * Pass what to set by name - `new SetNegativeBalanceCommand(minimumMarkup: ...)` - and leave out what
     * stays unset: a property left unset is not sent, a getter of an unset one returns null
     * (or, for one the api always sends, throws a LogicException). Each value goes through
     * its setter, which checks it.
     *
     * @param int|null $minimumMarkup The minimum markup on a negative balance, in cents
     * @param int|null $limit The negative balance limit, in cents
     * @param int|null $softLimit The soft negative balance limit, in cents
     * @param int|null $accountLock
     * @param string|null $currency
     * @param array<string, mixed>|object|null $markup
     */
    public function __construct(
        ?int $minimumMarkup = null,
        ?int $limit = null,
        ?int $softLimit = null,
        ?int $accountLock = null,
        ?string $currency = null,
        array|object|null $markup = null,
    ) {
        // a property the caller did not set stays unset - never the spec's `default`, which
        // is what the api applies to a property it is not sent; the setter's doc names it
        $this->container['minimumMarkup'] ??= null;
        $this->container['limit'] ??= null;
        $this->container['softLimit'] ??= null;
        $this->container['accountLock'] ??= null;
        $this->container['currency'] ??= null;
        $this->container['markup'] ??= null;
        if ($minimumMarkup !== null) {
            $this->setMinimumMarkup($minimumMarkup);
        }
        if ($limit !== null) {
            $this->setLimit($limit);
        }
        if ($softLimit !== null) {
            $this->setSoftLimit($softLimit);
        }
        if ($accountLock !== null) {
            $this->setAccountLock($accountLock);
        }
        if ($currency !== null) {
            $this->setCurrency($currency);
        }
        if ($markup !== null) {
            $this->setMarkup($markup);
        }
    }


    /**
     * The minimum markup on a negative balance, in cents
     *
     * @return int
     * @throws \LogicException when the model holds no minimumMarkup, which only a model built
     *         without it can lack
     */
    public function getMinimumMarkup(): int
    {
        
        return $this->container['minimumMarkup'] ?? throw new \LogicException(sprintf('this %s holds no minimumMarkup, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets minimumMarkup.
     *
     * @param int $minimumMarkup The minimum markup on a negative balance, in cents
     *
     * @return $this
     */
    public function setMinimumMarkup(int $minimumMarkup): static
    {
        if ($minimumMarkup === null) {
            throw new InvalidArgumentException('minimumMarkup of ' . static::$openAPIModelName . ' cannot be null');
        }
        if (($minimumMarkup < 0)) {
            throw new InvalidArgumentException('invalid value for $minimumMarkup of SetNegativeBalanceCommand, must be bigger than or equal to 0.');
        }

        $this->container['minimumMarkup'] = $minimumMarkup;

        return $this;
    }

    /**
     * The negative balance limit, in cents
     *
     * @return int
     * @throws \LogicException when the model holds no limit, which only a model built
     *         without it can lack
     */
    public function getLimit(): int
    {
        
        return $this->container['limit'] ?? throw new \LogicException(sprintf('this %s holds no limit, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets limit.
     *
     * @param int $limit The negative balance limit, in cents
     *
     * @return $this
     */
    public function setLimit(int $limit): static
    {
        if ($limit === null) {
            throw new InvalidArgumentException('limit of ' . static::$openAPIModelName . ' cannot be null');
        }
        if (($limit < 0)) {
            throw new InvalidArgumentException('invalid value for $limit of SetNegativeBalanceCommand, must be bigger than or equal to 0.');
        }

        $this->container['limit'] = $limit;

        return $this;
    }

    /**
     * The soft negative balance limit, in cents
     *
     * @return int
     * @throws \LogicException when the model holds no softLimit, which only a model built
     *         without it can lack
     */
    public function getSoftLimit(): int
    {
        
        return $this->container['softLimit'] ?? throw new \LogicException(sprintf('this %s holds no softLimit, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets softLimit.
     *
     * @param int $softLimit The soft negative balance limit, in cents
     *
     * @return $this
     */
    public function setSoftLimit(int $softLimit): static
    {
        if ($softLimit === null) {
            throw new InvalidArgumentException('softLimit of ' . static::$openAPIModelName . ' cannot be null');
        }
        if (($softLimit < 0)) {
            throw new InvalidArgumentException('invalid value for $softLimit of SetNegativeBalanceCommand, must be bigger than or equal to 0.');
        }

        $this->container['softLimit'] = $softLimit;

        return $this;
    }

    /**
     * @return int
     * @throws \LogicException when the model holds no accountLock, which only a model built
     *         without it can lack
     */
    public function getAccountLock(): int
    {
        
        return $this->container['accountLock'] ?? throw new \LogicException(sprintf('this %s holds no accountLock, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets accountLock.
     *
     * @param int $accountLock
     *
     * @return $this
     */
    public function setAccountLock(int $accountLock): static
    {
        if ($accountLock === null) {
            throw new InvalidArgumentException('accountLock of ' . static::$openAPIModelName . ' cannot be null');
        }
        if (($accountLock < 1)) {
            throw new InvalidArgumentException('invalid value for $accountLock of SetNegativeBalanceCommand, must be bigger than or equal to 1.');
        }

        $this->container['accountLock'] = $accountLock;

        return $this;
    }

    /**
     * @return string
     * @throws \LogicException when the model holds no currency, which only a model built
     *         without it can lack
     */
    public function getCurrency(): string
    {
        
        return $this->container['currency'] ?? throw new \LogicException(sprintf('this %s holds no currency, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets currency.
     *
     * @param string $currency
     *
     * @return $this
     */
    public function setCurrency(string $currency): static
    {
        if ($currency === null) {
            throw new InvalidArgumentException('currency of ' . static::$openAPIModelName . ' cannot be null');
        }
        $this->container['currency'] = $currency;

        return $this;
    }

    /**
     * @return array<string, mixed>|object
     * @throws \LogicException when the model holds no markup, which only a model built
     *         without it can lack
     */
    public function getMarkup(): array|object
    {
        
        return $this->container['markup'] ?? throw new \LogicException(sprintf('this %s holds no markup, which it requires', static::$openAPIModelName));
        
        
    }

    /**
     * Sets markup.
     *
     * @param array<string, mixed>|object $markup
     *
     * @return $this
     */
    public function setMarkup(array|object|null $markup): static
    {
        if ($markup === null) {
            throw new InvalidArgumentException('markup of ' . static::$openAPIModelName . ' cannot be null');
        }

        if ((count($markup) < 1)) {
            throw new InvalidArgumentException('invalid length for $markup of SetNegativeBalanceCommand, number of items must be greater than or equal to 1.');
        }
        $this->container['markup'] = $markup;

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


