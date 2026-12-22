<?php
/**
 * Realtime Register api client for php - api version 2.18.0.
 *
 * Generated from the api's OpenAPI document; a change made here is lost when it is generated again.
 */

namespace RealtimeRegister;

/** Where a client sends its requests. OTE is the test environment, with keys of its own. */
enum ApiEnvironment: string
{
    case PRODUCTION = 'https://api.yoursrs.com/v2';
    case OTE = 'https://api.yoursrs-ote.com/v2';
}
