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
 * The fields listBrands filters on, one field handle per field. A handle makes the conditions the listing's `filter` takes, with a method per operator its type allows; conditions on the same field may repeat.
 *
 * The filter of `listBrands`: each method is the field handle of one field, and the
 * conditions it makes go into that listing's `$filter` and no other's, e.g.
 * `filter: [BrandFilter::handle()->isNull()]`. For a name only known as text, use
 * field($name).
 */
final class BrandFilter
{
    private function __construct()
    {
    }

    /**
     * `handle`, a string. The listing can also order by it.
     *
     * @return TextField<BrandFilter>
     */
    public static function handle(): TextField
    {
        return new TextField('handle', self::class);
    }

    /**
     * `locale`, an enum value. One of `en-US`, `nl-NL`, `ko-KR`, `tr-TR`, `it-IT`, `fr-FR`, `uk-UA`, `da-DK`, `es-ES`, `pt-PT`, `de-DE`, `fi-FI`, `et-ET`, `ru-RU`, `sv-SE`, `nb-NO`, `hi-IN`, `id-ID`, `ja-JP`, `nl-BE`, `pl-PL`, `lt-LT`, `pt-BR`, `ro-RO`. The listing can also order by it.
     *
     * Values are string.
     *
     * @return EnumField<BrandFilter>
     */
    public static function locale(): EnumField
    {
        return new EnumField('locale', self::class);
    }

    /**
     * `hideOptionalTerms`, a boolean. The listing can also order by it.
     *
     * @return BooleanField<BrandFilter>
     */
    public static function hideOptionalTerms(): BooleanField
    {
        return new BooleanField('hideOptionalTerms', self::class);
    }

    /**
     * `organization`, a string. The listing can also order by it.
     *
     * @return TextField<BrandFilter>
     */
    public static function organization(): TextField
    {
        return new TextField('organization', self::class);
    }

    /**
     * `addressLine`, a list of values, each a string. A condition on a list matches an entity when any of its values matches; `ne` and `not_in` match when none does.
     *
     * @return TextField<BrandFilter>
     */
    public static function addressLine(): TextField
    {
        return new TextField('addressLine', self::class);
    }

    /**
     * `postalCode`, a string. The listing can also order by it.
     *
     * @return TextField<BrandFilter>
     */
    public static function postalCode(): TextField
    {
        return new TextField('postalCode', self::class);
    }

    /**
     * `city`, a string. The listing can also order by it.
     *
     * @return TextField<BrandFilter>
     */
    public static function city(): TextField
    {
        return new TextField('city', self::class);
    }

    /**
     * `state`, a string. The listing can also order by it.
     *
     * @return TextField<BrandFilter>
     */
    public static function state(): TextField
    {
        return new TextField('state', self::class);
    }

    /**
     * `country`, a string. The listing can also order by it.
     *
     * @return TextField<BrandFilter>
     */
    public static function country(): TextField
    {
        return new TextField('country', self::class);
    }

    /**
     * `contactUrl`, a string. The listing can also order by it.
     *
     * @return TextField<BrandFilter>
     */
    public static function contactUrl(): TextField
    {
        return new TextField('contactUrl', self::class);
    }

    /**
     * `url`, a string. The listing can also order by it.
     *
     * @return TextField<BrandFilter>
     */
    public static function url(): TextField
    {
        return new TextField('url', self::class);
    }

    /**
     * `email`, a string. The listing can also order by it.
     *
     * @return TextField<BrandFilter>
     */
    public static function email(): TextField
    {
        return new TextField('email', self::class);
    }

    /**
     * `contactEmail`, a string. The listing can also order by it.
     *
     * @return TextField<BrandFilter>
     */
    public static function contactEmail(): TextField
    {
        return new TextField('contactEmail', self::class);
    }

    /**
     * `replyToEmail`, a string. The listing can also order by it.
     *
     * @return TextField<BrandFilter>
     */
    public static function replyToEmail(): TextField
    {
        return new TextField('replyToEmail', self::class);
    }

    /**
     * `voice`, a string. The listing can also order by it.
     *
     * @return TextField<BrandFilter>
     */
    public static function voice(): TextField
    {
        return new TextField('voice', self::class);
    }

    /**
     * `fax`, a string. The listing can also order by it.
     *
     * @return TextField<BrandFilter>
     */
    public static function fax(): TextField
    {
        return new TextField('fax', self::class);
    }

    /**
     * `privacyContact`, a string. The listing can also order by it.
     *
     * @return TextField<BrandFilter>
     */
    public static function privacyContact(): TextField
    {
        return new TextField('privacyContact', self::class);
    }

    /**
     * `abuseContact`, a string. The listing can also order by it.
     *
     * @return TextField<BrandFilter>
     */
    public static function abuseContact(): TextField
    {
        return new TextField('abuseContact', self::class);
    }

    /**
     * `createdDate`, a timestamp. The listing can also order by it.
     *
     * @return TimeField<BrandFilter>
     */
    public static function createdDate(): TimeField
    {
        return new TimeField('createdDate', self::class);
    }

    /**
     * `updatedDate`, a timestamp. The listing can also order by it.
     *
     * @return TimeField<BrandFilter>
     */
    public static function updatedDate(): TimeField
    {
        return new TimeField('updatedDate', self::class);
    }

    /**
     * `spfInvalidSince`, a timestamp. The listing can also order by it.
     *
     * @return TimeField<BrandFilter>
     */
    public static function spfInvalidSince(): TimeField
    {
        return new TimeField('spfInvalidSince', self::class);
    }

    /**
     * `dkimInvalidSince`, a timestamp. The listing can also order by it.
     *
     * @return TimeField<BrandFilter>
     */
    public static function dkimInvalidSince(): TimeField
    {
        return new TimeField('dkimInvalidSince', self::class);
    }

    /**
     * `dkimSelector`, a string. The listing can also order by it.
     *
     * @return TextField<BrandFilter>
     */
    public static function dkimSelector(): TextField
    {
        return new TextField('dkimSelector', self::class);
    }

    /**
     * A text handle for a field name only known as text. Next to a string its methods take an
     * int, float, bool or \DateTimeInterface, formatted the way the typed handles do.
     *
     * @return TextField<BrandFilter>
     * @throws \InvalidArgumentException when $name is not ASCII letters only, which is all the
     *     filter parameter can carry
     */
    public static function field(string $name): TextField
    {
        return new TextField($name, self::class);
    }
}

