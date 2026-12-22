<?php
/**
 * Realtime Register api client for php - api version 2.18.0.
 *
 * Generated from the api's OpenAPI document; a change made here is lost when it is generated again.
 */

namespace RealtimeRegister\Model;

enum BulkPushBrandOption: string
{
    case COPY_WITH_PREFIX = 'COPY_WITH_PREFIX';

    case COPY_WITHOUT_PREFIX = 'COPY_WITHOUT_PREFIX';

    case USE_SPECIFIC_BRAND_FOR_ALL_DOMAINS = 'USE_SPECIFIC_BRAND_FOR_ALL_DOMAINS';

    /**
     * A value the api sent that this version of the client does not know: an answer holding
     * one still reads, with this case in its place. It is no value to send - a request that
     * carries it is refused before it goes out.
     */
    case UNRECOGNIZED = '(unrecognized)';
}


