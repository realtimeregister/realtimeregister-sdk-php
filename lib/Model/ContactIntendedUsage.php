<?php
/**
 * Realtime Register api client for php - api version 2.18.0.
 *
 * Generated from the api's OpenAPI document; a change made here is lost when it is generated again.
 */

namespace RealtimeRegister\Model;

/**
 * The role a contact is intended to fill.
 */
enum ContactIntendedUsage: string
{
    case REGISTRANT = 'REGISTRANT';

    case ADMIN = 'ADMIN';

    case BILLING = 'BILLING';

    case TECH = 'TECH';

    /**
     * A value the api sent that this version of the client does not know: an answer holding
     * one still reads, with this case in its place. It is no value to send - a request that
     * carries it is refused before it goes out.
     */
    case UNRECOGNIZED = '(unrecognized)';
}


