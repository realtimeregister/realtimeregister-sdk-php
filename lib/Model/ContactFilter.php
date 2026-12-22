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
 * The fields listContacts filters on, one field handle per field. A handle makes the conditions the listing's `filter` takes, with a method per operator its type allows; conditions on the same field may repeat.
 *
 * The filter of `listContacts`: each method is the field handle of one field, and the
 * conditions it makes go into that listing's `$filter` and no other's, e.g.
 * `filter: [ContactFilter::addressLine()->isNull()]`. For a name only known as text, use
 * field($name).
 */
final class ContactFilter
{
    private function __construct()
    {
    }

    /**
     * `addressLine`, a list of values, each a string. A condition on a list matches an entity when any of its values matches; `ne` and `not_in` match when none does.
     *
     * @return TextField<ContactFilter>
     */
    public static function addressLine(): TextField
    {
        return new TextField('addressLine', self::class);
    }

    /**
     * `handle`, a string. The listing can also order by it.
     *
     * @return TextField<ContactFilter>
     */
    public static function handle(): TextField
    {
        return new TextField('handle', self::class);
    }

    /**
     * `organization`, a string. The listing can also order by it.
     *
     * @return TextField<ContactFilter>
     */
    public static function organization(): TextField
    {
        return new TextField('organization', self::class);
    }

    /**
     * `name`, a string. The listing can also order by it.
     *
     * @return TextField<ContactFilter>
     */
    public static function name(): TextField
    {
        return new TextField('name', self::class);
    }

    /**
     * `postalCode`, a string. The listing can also order by it.
     *
     * @return TextField<ContactFilter>
     */
    public static function postalCode(): TextField
    {
        return new TextField('postalCode', self::class);
    }

    /**
     * `city`, a string. The listing can also order by it.
     *
     * @return TextField<ContactFilter>
     */
    public static function city(): TextField
    {
        return new TextField('city', self::class);
    }

    /**
     * `state`, a string. The listing can also order by it.
     *
     * @return TextField<ContactFilter>
     */
    public static function state(): TextField
    {
        return new TextField('state', self::class);
    }

    /**
     * `country`, a string. The listing can also order by it.
     *
     * @return TextField<ContactFilter>
     */
    public static function country(): TextField
    {
        return new TextField('country', self::class);
    }

    /**
     * `registries`, a string.
     *
     * @return TextField<ContactFilter>
     */
    public static function registries(): TextField
    {
        return new TextField('registries', self::class);
    }

    /**
     * `email`, a string. The listing can also order by it.
     *
     * @return TextField<ContactFilter>
     */
    public static function email(): TextField
    {
        return new TextField('email', self::class);
    }

    /**
     * `voice`, a string. The listing can also order by it.
     *
     * @return TextField<ContactFilter>
     */
    public static function voice(): TextField
    {
        return new TextField('voice', self::class);
    }

    /**
     * `fax`, a string. The listing can also order by it.
     *
     * @return TextField<ContactFilter>
     */
    public static function fax(): TextField
    {
        return new TextField('fax', self::class);
    }

    /**
     * `brand`, a string. The listing can also order by it.
     *
     * @return TextField<ContactFilter>
     */
    public static function brand(): TextField
    {
        return new TextField('brand', self::class);
    }

    /**
     * `validation`, a string.
     *
     * @return TextField<ContactFilter>
     */
    public static function validation(): TextField
    {
        return new TextField('validation', self::class);
    }

    /**
     * `createdDate`, a timestamp. The listing can also order by it.
     *
     * @return TimeField<ContactFilter>
     */
    public static function createdDate(): TimeField
    {
        return new TimeField('createdDate', self::class);
    }

    /**
     * `updatedDate`, a timestamp. The listing can also order by it.
     *
     * @return TimeField<ContactFilter>
     */
    public static function updatedDate(): TimeField
    {
        return new TimeField('updatedDate', self::class);
    }

    /**
     * `disclosedFields`, a list of values, each an enum value. A condition on a list matches an entity when any of its values matches; `ne` and `not_in` match when none does.
     *
     * Values are \RealtimeRegister\Model\DisclosedField (its cases).
     *
     * @return EnumField<ContactFilter>
     */
    public static function disclosedFields(): EnumField
    {
        return new EnumField('disclosedFields', self::class);
    }

    /**
     * `verificationClaims`, a list of values, each an enum value. A condition on a list matches an entity when any of its values matches; `ne` and `not_in` match when none does.
     *
     * Values are \RealtimeRegister\Model\ContactVerificationClaim (its cases).
     *
     * @return EnumField<ContactFilter>
     */
    public static function verificationClaims(): EnumField
    {
        return new EnumField('verificationClaims', self::class);
    }

    /**
     * `verificationSource`, a string.
     *
     * @return TextField<ContactFilter>
     */
    public static function verificationSource(): TextField
    {
        return new TextField('verificationSource', self::class);
    }

    /**
     * `verificationDate`, a timestamp.
     *
     * @return TimeField<ContactFilter>
     */
    public static function verificationDate(): TimeField
    {
        return new TimeField('verificationDate', self::class);
    }

    /**
     * `verificationMethod`, an enum value.
     *
     * Values are \RealtimeRegister\Model\ContactVerificationMethod (its cases).
     *
     * @return EnumField<ContactFilter>
     */
    public static function verificationMethod(): EnumField
    {
        return new EnumField('verificationMethod', self::class);
    }

    /**
     * `verificationProof`, an enum value.
     *
     * Values are \RealtimeRegister\Model\ContactVerificationProof (its cases).
     *
     * @return EnumField<ContactFilter>
     */
    public static function verificationProof(): EnumField
    {
        return new EnumField('verificationProof', self::class);
    }

    /**
     * `verificationExternalId`, a string.
     *
     * @return TextField<ContactFilter>
     */
    public static function verificationExternalId(): TextField
    {
        return new TextField('verificationExternalId', self::class);
    }

    /**
     * A text handle for a field name only known as text. Next to a string its methods take an
     * int, float, bool or \DateTimeInterface, formatted the way the typed handles do.
     *
     * @return TextField<ContactFilter>
     * @throws \InvalidArgumentException when $name is not ASCII letters only, which is all the
     *     filter parameter can carry
     */
    public static function field(string $name): TextField
    {
        return new TextField($name, self::class);
    }
}

