<?php
/**
 * Realtime Register api client for php - api version 2.18.1.
 *
 * Generated from the api's OpenAPI document; a change made here is lost when it is generated again.
 */

namespace RealtimeRegister\Model;

/**
 * What a `$fields` selection of DnsZone can name. A name only known as text goes in a
 * \RealtimeRegister\FieldText.
 */
enum DnsZoneFields: string
{
    /** `id`. */
    case ID = 'id';
    /** `createdDate`. */
    case CREATED_DATE = 'createdDate';
    /** `updatedDate`. */
    case UPDATED_DATE = 'updatedDate';
    /** `deletionDate`. */
    case DELETION_DATE = 'deletionDate';
    /** `customer`. */
    case CUSTOMER = 'customer';
    /** `name`. */
    case NAME = 'name';
    /** `service`. */
    case SERVICE = 'service';
    /** `template`. */
    case TEMPLATE = 'template';
    /** `master`. */
    case MASTER = 'master';
    /** `ns`. */
    case NS = 'ns';
    /** `keyData`. */
    case KEY_DATA = 'keyData';
    /** `dnssec`. */
    case DNSSEC = 'dnssec';
    /** `managed`. */
    case MANAGED = 'managed';
    /** `hostMaster`. */
    case HOST_MASTER = 'hostMaster';
    /** `refresh`. */
    case REFRESH = 'refresh';
    /** `retry`. */
    case RETRY = 'retry';
    /** `expire`. */
    case EXPIRE = 'expire';
    /** `ttl`. */
    case TTL = 'ttl';
    /** `defaultRecords`. */
    case DEFAULT_RECORDS = 'defaultRecords';
    /** `records`. */
    case RECORDS = 'records';
}

