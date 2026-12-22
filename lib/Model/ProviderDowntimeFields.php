<?php
/**
 * Realtime Register api client for php - api version 2.18.0.
 *
 * Generated from the api's OpenAPI document; a change made here is lost when it is generated again.
 */

namespace RealtimeRegister\Model;

/**
 * What a `$fields` selection of ProviderDowntime can name. A name only known as text goes in a
 * \RealtimeRegister\FieldText.
 */
enum ProviderDowntimeFields: string
{
    /** `id`. */
    case ID = 'id';
    /** `provider`. */
    case PROVIDER = 'provider';
    /** `startDate`. */
    case START_DATE = 'startDate';
    /** `endDate`. */
    case END_DATE = 'endDate';
    /** `reason`. */
    case REASON = 'reason';
}

