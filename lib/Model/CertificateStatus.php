<?php
/**
 * Realtime Register api client for php - api version 2.18.1.
 *
 * Generated from the api's OpenAPI document; a change made here is lost when it is generated again.
 */

namespace RealtimeRegister\Model;

/**
 * Lifecycle status of a certificate.
 */
enum CertificateStatus: string
{
    case ACTIVE = 'ACTIVE';

    case CANCELLED = 'CANCELLED';

    case EXPIRED = 'EXPIRED';

    case REISSUED = 'REISSUED';

    case REVOKED = 'REVOKED';

    case RENEWED = 'RENEWED';

    /**
     * A value the api sent that this version of the client does not know: an answer holding
     * one still reads, with this case in its place. It is no value to send - a request that
     * carries it is refused before it goes out.
     */
    case UNRECOGNIZED = '(unrecognized)';
}


