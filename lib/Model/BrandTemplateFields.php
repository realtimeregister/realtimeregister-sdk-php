<?php
/**
 * Realtime Register api client for php - api version 2.18.1.
 *
 * Generated from the api's OpenAPI document; a change made here is lost when it is generated again.
 */

namespace RealtimeRegister\Model;

/**
 * What a `$fields` selection of BrandTemplate can name. A name only known as text goes in a
 * \RealtimeRegister\FieldText.
 */
enum BrandTemplateFields: string
{
    /** `contexts`. */
    case CONTEXTS = 'contexts';
    /** `brand`. */
    case BRAND = 'brand';
    /** `name`. */
    case NAME = 'name';
    /** `subject`. */
    case SUBJECT = 'subject';
    /** `text`. */
    case TEXT = 'text';
    /** `html`. */
    case HTML = 'html';
    /** `media`. */
    case MEDIA = 'media';
}

