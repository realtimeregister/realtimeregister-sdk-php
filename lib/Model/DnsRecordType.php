<?php
/**
 * Realtime Register api client for php - api version 2.18.1.
 *
 * Generated from the api's OpenAPI document; a change made here is lost when it is generated again.
 */

namespace RealtimeRegister\Model;

/**
 * Type of a DNS resource record.
 */
enum DnsRecordType: string
{
    case A = 'A';

    case MX = 'MX';

    case CNAME = 'CNAME';

    case AAAA = 'AAAA';

    case URL = 'URL';

    case MBOXFW = 'MBOXFW';

    case HINFO = 'HINFO';

    case NAPTR = 'NAPTR';

    case NS = 'NS';

    case SPF = 'SPF';

    case SRV = 'SRV';

    case TXT = 'TXT';

    case SOA = 'SOA';

    case CAA = 'CAA';

    case TLSA = 'TLSA';

    case ALIAS = 'ALIAS';

    case DNSKEY = 'DNSKEY';

    case CERT = 'CERT';

    case DS = 'DS';

    case LOC = 'LOC';

    case SSHFP = 'SSHFP';

    case URI = 'URI';

    case HTTPS = 'HTTPS';

    case OPENPGPKEY = 'OPENPGPKEY';

    case SVCB = 'SVCB';

    case SMIMEA = 'SMIMEA';

    /**
     * A value the api sent that this version of the client does not know: an answer holding
     * one still reads, with this case in its place. It is no value to send - a request that
     * carries it is refused before it goes out.
     */
    case UNRECOGNIZED = '(unrecognized)';
}


