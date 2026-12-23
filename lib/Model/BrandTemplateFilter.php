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
 * The fields listBrandTemplates filters on, one field handle per field. A handle makes the conditions the listing's `filter` takes, with a method per operator its type allows; conditions on the same field may repeat.
 *
 * The filter of `listBrandTemplates`: each method is the field handle of one field, and the
 * conditions it makes go into that listing's `$filter` and no other's, e.g.
 * `filter: [BrandTemplateFilter::name()->isNull()]`. For a name only known as text, use
 * field($name).
 */
final class BrandTemplateFilter
{
    private function __construct()
    {
    }

    /**
     * `name`, an enum value. The listing can also order by it.
     *
     * Values are \RealtimeRegister\Model\BrandTemplateName (its cases).
     *
     * @return EnumField<BrandTemplateFilter>
     */
    public static function name(): EnumField
    {
        return new EnumField('name', self::class);
    }

    /**
     * `subject`, a string. The listing can also order by it.
     *
     * @return TextField<BrandTemplateFilter>
     */
    public static function subject(): TextField
    {
        return new TextField('subject', self::class);
    }

    /**
     * `text`, a string. The listing can also order by it.
     *
     * @return TextField<BrandTemplateFilter>
     */
    public static function text(): TextField
    {
        return new TextField('text', self::class);
    }

    /**
     * `html`, a string. The listing can also order by it.
     *
     * @return TextField<BrandTemplateFilter>
     */
    public static function html(): TextField
    {
        return new TextField('html', self::class);
    }

    /**
     * A text handle for a field name only known as text. Next to a string its methods take an
     * int, float, bool or \DateTimeInterface, formatted the way the typed handles do.
     *
     * @return TextField<BrandTemplateFilter>
     * @throws \InvalidArgumentException when $name is not ASCII letters only, which is all the
     *     filter parameter can carry
     */
    public static function field(string $name): TextField
    {
        return new TextField($name, self::class);
    }
}

