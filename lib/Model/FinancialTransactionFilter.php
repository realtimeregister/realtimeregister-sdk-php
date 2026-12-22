<?php
/**
 * Realtime Register api client for php - api version 2.18.0.
 *
 * Generated from the api's OpenAPI document; a change made here is lost when it is generated again.
 */

namespace RealtimeRegister\Model;

use \RealtimeRegister\Filter\BooleanField;
use \RealtimeRegister\Filter\EnumField;
use \RealtimeRegister\Filter\NumberField;
use \RealtimeRegister\Filter\TextField;
use \RealtimeRegister\Filter\TimeField;

/**
 * The fields listFinancialTransactions filters on, one field handle per field. A handle makes the conditions the listing's `filter` takes, with a method per operator its type allows; conditions on the same field may repeat.
 *
 * The filter of `listFinancialTransactions`: each method is the field handle of one field, and the
 * conditions it makes go into that listing's `$filter` and no other's, e.g.
 * `filter: [FinancialTransactionFilter::id()->isNull()]`. For a name only known as text, use
 * field($name).
 */
final class FinancialTransactionFilter
{
    private function __construct()
    {
    }

    /**
     * `id`, an integer. The listing can also order by it.
     *
     * Values are int.
     *
     * @return NumberField<FinancialTransactionFilter>
     */
    public static function id(): NumberField
    {
        return new NumberField('id', self::class);
    }

    /**
     * `date`, a timestamp. The listing can also order by it.
     *
     * @return TimeField<FinancialTransactionFilter>
     */
    public static function date(): TimeField
    {
        return new TimeField('date', self::class);
    }

    /**
     * `amount`, an integer. The listing can also order by it.
     *
     * Values are int.
     *
     * @return NumberField<FinancialTransactionFilter>
     */
    public static function amount(): NumberField
    {
        return new NumberField('amount', self::class);
    }

    /**
     * `processId`, an integer. The listing can also order by it.
     *
     * Values are int.
     *
     * @return NumberField<FinancialTransactionFilter>
     */
    public static function processId(): NumberField
    {
        return new NumberField('processId', self::class);
    }

    /**
     * `processType`, a string. The listing can also order by it.
     *
     * @return TextField<FinancialTransactionFilter>
     */
    public static function processType(): TextField
    {
        return new TextField('processType', self::class);
    }

    /**
     * `processAction`, a string. The listing can also order by it.
     *
     * @return TextField<FinancialTransactionFilter>
     */
    public static function processAction(): TextField
    {
        return new TextField('processAction', self::class);
    }

    /**
     * `processIdentifier`, a string. The listing can also order by it.
     *
     * @return TextField<FinancialTransactionFilter>
     */
    public static function processIdentifier(): TextField
    {
        return new TextField('processIdentifier', self::class);
    }

    /**
     * `billableAmount`, a list of values, each an integer. A condition on a list matches an entity when any of its values matches; `ne` and `not_in` match when none does.
     *
     * Values are int.
     *
     * @return NumberField<FinancialTransactionFilter>
     */
    public static function billableAmount(): NumberField
    {
        return new NumberField('billableAmount', self::class);
    }

    /**
     * `billableProduct`, a string.
     *
     * @return TextField<FinancialTransactionFilter>
     */
    public static function billableProduct(): TextField
    {
        return new TextField('billableProduct', self::class);
    }

    /**
     * `billableAction`, a string.
     *
     * @return TextField<FinancialTransactionFilter>
     */
    public static function billableAction(): TextField
    {
        return new TextField('billableAction', self::class);
    }

    /**
     * `billableProviderName`, a string.
     *
     * @return TextField<FinancialTransactionFilter>
     */
    public static function billableProviderName(): TextField
    {
        return new TextField('billableProviderName', self::class);
    }

    /**
     * `currency`, a string. The listing can also order by it.
     *
     * @return TextField<FinancialTransactionFilter>
     */
    public static function currency(): TextField
    {
        return new TextField('currency', self::class);
    }

    /**
     * A text handle for a field name only known as text. Next to a string its methods take an
     * int, float, bool or \DateTimeInterface, formatted the way the typed handles do.
     *
     * @return TextField<FinancialTransactionFilter>
     * @throws \InvalidArgumentException when $name is not ASCII letters only, which is all the
     *     filter parameter can carry
     */
    public static function field(string $name): TextField
    {
        return new TextField($name, self::class);
    }
}

