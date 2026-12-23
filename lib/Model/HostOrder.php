<?php
/**
 * Realtime Register api client for php - api version 2.18.1.
 *
 * Generated from the api's OpenAPI document; a change made here is lost when it is generated again.
 */

namespace RealtimeRegister\Model;

/**
 * How `listHosts` can be ordered. A value only known as text goes in a
 * \RealtimeRegister\OrderText.
 */
enum HostOrder: string
{
    /** By hostName, ascending. */
    case HOST_NAME = 'hostName';
    /** By hostName, descending. */
    case HOST_NAME_DESC = '-hostName';
    /** By domain, ascending. */
    case DOMAIN = 'domain';
    /** By domain, descending. */
    case DOMAIN_DESC = '-domain';
    /** By createdDate, ascending. */
    case CREATED_DATE = 'createdDate';
    /** By createdDate, descending. */
    case CREATED_DATE_DESC = '-createdDate';
    /** By updatedDate, ascending. */
    case UPDATED_DATE = 'updatedDate';
    /** By updatedDate, descending. */
    case UPDATED_DATE_DESC = '-updatedDate';
}

