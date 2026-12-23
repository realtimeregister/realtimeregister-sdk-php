<?php
/**
 * Realtime Register api client for php - api version 2.18.1.
 *
 * Generated from the api's OpenAPI document; a change made here is lost when it is generated again.
 */

namespace RealtimeRegister\Model;

/**
 * What a `$fields` selection of Registry can name. A name only known as text goes in a
 * \RealtimeRegister\FieldText.
 */
enum RegistryFields: string
{
    /** `name`. */
    case NAME = 'name';
    /** `providerType`. */
    case PROVIDER_TYPE = 'providerType';
    /** `tlds`. */
    case TLDS = 'tlds';
}

