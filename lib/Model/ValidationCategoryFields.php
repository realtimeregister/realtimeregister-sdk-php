<?php
/**
 * Realtime Register api client for php - api version 2.18.0.
 *
 * Generated from the api's OpenAPI document; a change made here is lost when it is generated again.
 */

namespace RealtimeRegister\Model;

/**
 * What a `$fields` selection of ValidationCategory can name. A name only known as text goes in a
 * \RealtimeRegister\FieldText.
 */
enum ValidationCategoryFields: string
{
    /** `name`. */
    case NAME = 'name';
    /** `description`. */
    case DESCRIPTION = 'description';
    /** `fields`. */
    case FIELDS = 'fields';
    /** `terms`. */
    case TERMS = 'terms';
    /** `maxAge`. */
    case MAX_AGE = 'maxAge';
}

