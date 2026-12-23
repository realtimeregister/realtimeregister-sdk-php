<?php
/**
 * Realtime Register api client for php - api version 2.18.1.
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
 * The fields listRegistryAccounts filters on, one field handle per field. A handle makes the conditions the listing's `filter` takes, with a method per operator its type allows; conditions on the same field may repeat.
 *
 * The filter of `listRegistryAccounts`: each method is the field handle of one field, and the
 * conditions it makes go into that listing's `$filter` and no other's, e.g.
 * `filter: [RegistryAccountFilter::registry()->isNull()]`. For a name only known as text, use
 * field($name).
 */
final class RegistryAccountFilter
{
    private function __construct()
    {
    }

    /**
     * `registry`, a string. The listing can also order by it.
     *
     * @return TextField<RegistryAccountFilter>
     */
    public static function registry(): TextField
    {
        return new TextField('registry', self::class);
    }

    /**
     * `name`, a string. The listing can also order by it.
     *
     * @return TextField<RegistryAccountFilter>
     */
    public static function name(): TextField
    {
        return new TextField('name', self::class);
    }

    /**
     * `loginName`, a string. The listing can also order by it.
     *
     * @return TextField<RegistryAccountFilter>
     */
    public static function loginName(): TextField
    {
        return new TextField('loginName', self::class);
    }

    /**
     * `sendWdrpNotifications`, a boolean. The listing can also order by it.
     *
     * @return BooleanField<RegistryAccountFilter>
     */
    public static function sendWdrpNotifications(): BooleanField
    {
        return new BooleanField('sendWdrpNotifications', self::class);
    }

    /**
     * `sendErrpNotifications`, a boolean. The listing can also order by it.
     *
     * @return BooleanField<RegistryAccountFilter>
     */
    public static function sendErrpNotifications(): BooleanField
    {
        return new BooleanField('sendErrpNotifications', self::class);
    }

    /**
     * `showRdapReseller`, a boolean. The listing can also order by it.
     *
     * @return BooleanField<RegistryAccountFilter>
     */
    public static function showRdapReseller(): BooleanField
    {
        return new BooleanField('showRdapReseller', self::class);
    }

    /**
     * `ianaId`, an integer. The listing can also order by it.
     *
     * Values are int.
     *
     * @return NumberField<RegistryAccountFilter>
     */
    public static function ianaId(): NumberField
    {
        return new NumberField('ianaId', self::class);
    }

    /**
     * `registrarIdentifier`, a string. The listing can also order by it.
     *
     * @return TextField<RegistryAccountFilter>
     */
    public static function registrarIdentifier(): TextField
    {
        return new TextField('registrarIdentifier', self::class);
    }

    /**
     * `registrarSignature`, a string. The listing can also order by it.
     *
     * @return TextField<RegistryAccountFilter>
     */
    public static function registrarSignature(): TextField
    {
        return new TextField('registrarSignature', self::class);
    }

    /**
     * `renamedHostDomain`, a string. The listing can also order by it.
     *
     * @return TextField<RegistryAccountFilter>
     */
    public static function renamedHostDomain(): TextField
    {
        return new TextField('renamedHostDomain', self::class);
    }

    /**
     * `validationCategory`, a string. The listing can also order by it.
     *
     * @return TextField<RegistryAccountFilter>
     */
    public static function validationCategory(): TextField
    {
        return new TextField('validationCategory', self::class);
    }

    /**
     * `registrantChangeApprovalRequired`, a boolean. The listing can also order by it.
     *
     * @return BooleanField<RegistryAccountFilter>
     */
    public static function registrantChangeApprovalRequired(): BooleanField
    {
        return new BooleanField('registrantChangeApprovalRequired', self::class);
    }

    /**
     * `registrantChangeTransferLock`, a boolean. The listing can also order by it.
     *
     * @return BooleanField<RegistryAccountFilter>
     */
    public static function registrantChangeTransferLock(): BooleanField
    {
        return new BooleanField('registrantChangeTransferLock', self::class);
    }

    /**
     * `allowDesignatedAgent`, an enum value. The listing can also order by it.
     *
     * Values are \RealtimeRegister\Model\ApprovalType (its cases).
     *
     * @return EnumField<RegistryAccountFilter>
     */
    public static function allowDesignatedAgent(): EnumField
    {
        return new EnumField('allowDesignatedAgent', self::class);
    }

    /**
     * `owner`, a string. The listing can also order by it.
     *
     * @return TextField<RegistryAccountFilter>
     */
    public static function owner(): TextField
    {
        return new TextField('owner', self::class);
    }

    /**
     * `tlds`, a list of values, each a string. A condition on a list matches an entity when any of its values matches; `ne` and `not_in` match when none does.
     *
     * @return TextField<RegistryAccountFilter>
     */
    public static function tlds(): TextField
    {
        return new TextField('tlds', self::class);
    }

    /**
     * A text handle for a field name only known as text. Next to a string its methods take an
     * int, float, bool or \DateTimeInterface, formatted the way the typed handles do.
     *
     * @return TextField<RegistryAccountFilter>
     * @throws \InvalidArgumentException when $name is not ASCII letters only, which is all the
     *     filter parameter can carry
     */
    public static function field(string $name): TextField
    {
        return new TextField($name, self::class);
    }
}

