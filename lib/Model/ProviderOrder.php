<?php
/**
 * Realtime Register api client for php - api version 2.18.0.
 *
 * Generated from the api's OpenAPI document; a change made here is lost when it is generated again.
 */

namespace RealtimeRegister\Model;

/**
 * How `listProviders` can be ordered. A value only known as text goes in a
 * \RealtimeRegister\OrderText.
 */
enum ProviderOrder: string
{
    /** By name, ascending. */
    case NAME = 'name';
    /** By name, descending. */
    case NAME_DESC = '-name';
    /** By providerType, ascending. */
    case PROVIDER_TYPE = 'providerType';
    /** By providerType, descending. */
    case PROVIDER_TYPE_DESC = '-providerType';
}

