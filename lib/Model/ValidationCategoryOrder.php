<?php
/**
 * Realtime Register api client for php - api version 2.18.1.
 *
 * Generated from the api's OpenAPI document; a change made here is lost when it is generated again.
 */

namespace RealtimeRegister\Model;

/**
 * How `listValidationCategories` can be ordered. A value only known as text goes in a
 * \RealtimeRegister\OrderText.
 */
enum ValidationCategoryOrder: string
{
    /** By name, ascending. */
    case NAME = 'name';
    /** By name, descending. */
    case NAME_DESC = '-name';
}

