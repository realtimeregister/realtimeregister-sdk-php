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
 * The fields listCertificates filters on, one field handle per field. A handle makes the conditions the listing's `filter` takes, with a method per operator its type allows; conditions on the same field may repeat.
 *
 * The filter of `listCertificates`: each method is the field handle of one field, and the
 * conditions it makes go into that listing's `$filter` and no other's, e.g.
 * `filter: [CertificateFilter::id()->isNull()]`. For a name only known as text, use
 * field($name).
 */
final class CertificateFilter
{
    private function __construct()
    {
    }

    /**
     * `id`, an integer. The listing can also order by it.
     *
     * Values are int.
     *
     * @return NumberField<CertificateFilter>
     */
    public static function id(): NumberField
    {
        return new NumberField('id', self::class);
    }

    /**
     * `domainName`, a string. The listing can also order by it.
     *
     * @return TextField<CertificateFilter>
     */
    public static function domainName(): TextField
    {
        return new TextField('domainName', self::class);
    }

    /**
     * `validationType`, an enum value. The listing can also order by it.
     *
     * Values are \RealtimeRegister\Model\SslValidationType (its cases).
     *
     * @return EnumField<CertificateFilter>
     */
    public static function validationType(): EnumField
    {
        return new EnumField('validationType', self::class);
    }

    /**
     * `certificateType`, an enum value. The listing can also order by it.
     *
     * Values are \RealtimeRegister\Model\CertificateType (its cases).
     *
     * @return EnumField<CertificateFilter>
     */
    public static function certificateType(): EnumField
    {
        return new EnumField('certificateType', self::class);
    }

    /**
     * `product`, a string. The listing can also order by it.
     *
     * @return TextField<CertificateFilter>
     */
    public static function product(): TextField
    {
        return new TextField('product', self::class);
    }

    /**
     * `organization`, a string. The listing can also order by it.
     *
     * @return TextField<CertificateFilter>
     */
    public static function organization(): TextField
    {
        return new TextField('organization', self::class);
    }

    /**
     * `department`, a string. The listing can also order by it.
     *
     * @return TextField<CertificateFilter>
     */
    public static function department(): TextField
    {
        return new TextField('department', self::class);
    }

    /**
     * `providerId`, a string. The listing can also order by it.
     *
     * @return TextField<CertificateFilter>
     */
    public static function providerId(): TextField
    {
        return new TextField('providerId', self::class);
    }

    /**
     * `postalCode`, a string. The listing can also order by it.
     *
     * @return TextField<CertificateFilter>
     */
    public static function postalCode(): TextField
    {
        return new TextField('postalCode', self::class);
    }

    /**
     * `city`, a string. The listing can also order by it.
     *
     * @return TextField<CertificateFilter>
     */
    public static function city(): TextField
    {
        return new TextField('city', self::class);
    }

    /**
     * `state`, a string. The listing can also order by it.
     *
     * @return TextField<CertificateFilter>
     */
    public static function state(): TextField
    {
        return new TextField('state', self::class);
    }

    /**
     * `country`, a string. The listing can also order by it.
     *
     * @return TextField<CertificateFilter>
     */
    public static function country(): TextField
    {
        return new TextField('country', self::class);
    }

    /**
     * `startDate`, a timestamp. The listing can also order by it.
     *
     * @return TimeField<CertificateFilter>
     */
    public static function startDate(): TimeField
    {
        return new TimeField('startDate', self::class);
    }

    /**
     * `expiryDate`, a timestamp. The listing can also order by it.
     *
     * @return TimeField<CertificateFilter>
     */
    public static function expiryDate(): TimeField
    {
        return new TimeField('expiryDate', self::class);
    }

    /**
     * `subscriptionEndDate`, a timestamp. The listing can also order by it.
     *
     * @return TimeField<CertificateFilter>
     */
    public static function subscriptionEndDate(): TimeField
    {
        return new TimeField('subscriptionEndDate', self::class);
    }

    /**
     * `contact`, a string. The listing can also order by it.
     *
     * @return TextField<CertificateFilter>
     */
    public static function contact(): TextField
    {
        return new TextField('contact', self::class);
    }

    /**
     * `coc`, a string. The listing can also order by it.
     *
     * @return TextField<CertificateFilter>
     */
    public static function coc(): TextField
    {
        return new TextField('coc', self::class);
    }

    /**
     * `status`, an enum value. The listing can also order by it.
     *
     * Values are \RealtimeRegister\Model\CertificateStatus (its cases).
     *
     * @return EnumField<CertificateFilter>
     */
    public static function status(): EnumField
    {
        return new EnumField('status', self::class);
    }

    /**
     * `publicKeyAlgorithm`, an enum value. The listing can also order by it.
     *
     * Values are \RealtimeRegister\Model\PublicKeyAlgorithm (its cases).
     *
     * @return EnumField<CertificateFilter>
     */
    public static function publicKeyAlgorithm(): EnumField
    {
        return new EnumField('publicKeyAlgorithm', self::class);
    }

    /**
     * `publicKeySize`, an integer. The listing can also order by it.
     *
     * Values are int.
     *
     * @return NumberField<CertificateFilter>
     */
    public static function publicKeySize(): NumberField
    {
        return new NumberField('publicKeySize', self::class);
    }

    /**
     * `fingerprint`, a string. The listing can also order by it.
     *
     * @return TextField<CertificateFilter>
     */
    public static function fingerprint(): TextField
    {
        return new TextField('fingerprint', self::class);
    }

    /**
     * `process`, an integer. The listing can also order by it.
     *
     * Values are int.
     *
     * @return NumberField<CertificateFilter>
     */
    public static function process(): NumberField
    {
        return new NumberField('process', self::class);
    }

    /**
     * `addressLine`, a list of values, each a string. A condition on a list matches an entity when any of its values matches; `ne` and `not_in` match when none does.
     *
     * @return TextField<CertificateFilter>
     */
    public static function addressLine(): TextField
    {
        return new TextField('addressLine', self::class);
    }

    /**
     * `san`, a list of values, each a string. A condition on a list matches an entity when any of its values matches; `ne` and `not_in` match when none does.
     *
     * @return TextField<CertificateFilter>
     */
    public static function san(): TextField
    {
        return new TextField('san', self::class);
    }

    /**
     * A text handle for a field name only known as text. Next to a string its methods take an
     * int, float, bool or \DateTimeInterface, formatted the way the typed handles do.
     *
     * @return TextField<CertificateFilter>
     * @throws \InvalidArgumentException when $name is not ASCII letters only, which is all the
     *     filter parameter can carry
     */
    public static function field(string $name): TextField
    {
        return new TextField($name, self::class);
    }
}

