<?php
/**
 * Realtime Register api client for php - api version 2.18.0.
 *
 * Generated from the api's OpenAPI document; a change made here is lost when it is generated again.
 */

namespace RealtimeRegister\Model;

/**
 * How `listCountries` can be ordered. A value only known as text goes in a
 * \RealtimeRegister\OrderText.
 */
enum CountryOrder: string
{
    /** By code, ascending. */
    case CODE = 'code';
    /** By code, descending. */
    case CODE_DESC = '-code';
    /** By name, ascending. */
    case NAME = 'name';
    /** By name, descending. */
    case NAME_DESC = '-name';
}

