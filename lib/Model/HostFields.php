<?php
/**
 * Realtime Register api client for php - api version 2.18.0.
 *
 * Generated from the api's OpenAPI document; a change made here is lost when it is generated again.
 */

namespace RealtimeRegister\Model;

/**
 * What a `$fields` selection of Host can name. A name only known as text goes in a
 * \RealtimeRegister\FieldText.
 */
enum HostFields: string
{
    /** `hostName`. */
    case HOST_NAME = 'hostName';
    /** `createdDate`. */
    case CREATED_DATE = 'createdDate';
    /** `updatedDate`. */
    case UPDATED_DATE = 'updatedDate';
    /** `addresses`. */
    case ADDRESSES = 'addresses';
}

