<?php
/**
 * Realtime Register api client for php - api version 2.18.1.
 *
 * Generated from the api's OpenAPI document; a change made here is lost when it is generated again.
 */

namespace RealtimeRegister\Model;

/**
 * How `listDnsZones` can be ordered. A value only known as text goes in a
 * \RealtimeRegister\OrderText.
 */
enum DnsZoneOrder: string
{
    /** By id, ascending. */
    case ID = 'id';
    /** By id, descending. */
    case ID_DESC = '-id';
    /** By name, ascending. */
    case NAME = 'name';
    /** By name, descending. */
    case NAME_DESC = '-name';
    /** By createdDate, ascending. */
    case CREATED_DATE = 'createdDate';
    /** By createdDate, descending. */
    case CREATED_DATE_DESC = '-createdDate';
    /** By updatedDate, ascending. */
    case UPDATED_DATE = 'updatedDate';
    /** By updatedDate, descending. */
    case UPDATED_DATE_DESC = '-updatedDate';
    /** By deletionDate, ascending. */
    case DELETION_DATE = 'deletionDate';
    /** By deletionDate, descending. */
    case DELETION_DATE_DESC = '-deletionDate';
    /** By service, ascending. */
    case SERVICE = 'service';
    /** By service, descending. */
    case SERVICE_DESC = '-service';
    /** By template, ascending. */
    case TEMPLATE = 'template';
    /** By template, descending. */
    case TEMPLATE_DESC = '-template';
    /** By master, ascending. */
    case MASTER = 'master';
    /** By master, descending. */
    case MASTER_DESC = '-master';
    /** By dnssec, ascending. */
    case DNSSEC = 'dnssec';
    /** By dnssec, descending. */
    case DNSSEC_DESC = '-dnssec';
    /** By managed, ascending. */
    case MANAGED = 'managed';
    /** By managed, descending. */
    case MANAGED_DESC = '-managed';
}

