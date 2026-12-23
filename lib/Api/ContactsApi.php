<?php
/**
 * Realtime Register api client for php - api version 2.18.1.
 *
 * Generated from the api's OpenAPI document; a change made here is lost when it is generated again.
 */

namespace RealtimeRegister\Api;

use GuzzleHttp\ClientInterface;
use GuzzleHttp\Exception\BadResponseException;
use GuzzleHttp\Exception\TransferException;
use GuzzleHttp\Promise\PromiseInterface;
use GuzzleHttp\Psr7\Request;
use GuzzleHttp\RequestOptions;
use InvalidArgumentException;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;
use RealtimeRegister\ApiException;
use RealtimeRegister\ApiResponse;
use RealtimeRegister\Configuration;
use RealtimeRegister\Exception\TransportException;
use RealtimeRegister\HeaderSelector;
use RealtimeRegister\ObjectSerializer;

/**
 * The contacts operations of the Realtime Register api: `$client->contacts` of a
 * \RealtimeRegister\RealtimeRegisterClient, which builds it.
 */
class ContactsApi
{
    /**
     * What each operation answers, read by answer(): `type`, the type of a 2xx (null when the
     * operation answers none); `success`, the 2xx statuses the spec declares with a type of
     * their own (null for one without a body). An error status needs no table: its body is
     * read by what it says, see error().
     */
    private const RESPONSES = [
        'addContactRegistryProperties' => [
            'type' => null,
            'success' => [200 => null, ],
        ],
        'createContact' => [
            'type' => null,
            'success' => [201 => null, ],
        ],
        'deleteContact' => [
            'type' => null,
            'success' => [200 => null, 202 => null, ],
        ],
        'getContact' => [
            'type' => '\RealtimeRegister\Model\Contact',
            'success' => [200 => '\RealtimeRegister\Model\Contact', ],
        ],
        'getCountry' => [
            'type' => '\RealtimeRegister\Model\Country',
            'success' => [200 => '\RealtimeRegister\Model\Country', ],
        ],
        'getValidationCategory' => [
            'type' => '\RealtimeRegister\Model\ValidationCategory',
            'success' => [200 => '\RealtimeRegister\Model\ValidationCategory', ],
        ],
        'listContacts' => [
            'type' => '\RealtimeRegister\Model\ContactsList',
            'success' => [200 => '\RealtimeRegister\Model\ContactsList', ],
        ],
        'listCountries' => [
            'type' => '\RealtimeRegister\Model\CountriesList',
            'success' => [200 => '\RealtimeRegister\Model\CountriesList', ],
        ],
        'listValidationCategories' => [
            'type' => '\RealtimeRegister\Model\ValidationCategoriesList',
            'success' => [200 => '\RealtimeRegister\Model\ValidationCategoriesList', ],
        ],
        'splitContact' => [
            'type' => null,
            'success' => [201 => null, ],
        ],
        'updateContact' => [
            'type' => null,
            'success' => [200 => null, 202 => null, ],
        ],
        'updateContactRegistryProperties' => [
            'type' => null,
            'success' => [200 => null, 202 => null, ],
        ],
        'validateContact' => [
            'type' => null,
            'success' => [202 => null, ],
        ],
    ];

    /**
     * @internal built by \RealtimeRegister\RealtimeRegisterClient, which gives every api object
     *     the same http client, configuration and cache
     */
    public function __construct(
        private readonly ClientInterface $client,
        private readonly Configuration $config,
        private readonly ?\Psr\SimpleCache\CacheInterface $cache = null,
    ) {
    }

    /**
     * Add contact registry properties
     *
     * Used to add contact registry properties, available properties can be dynamically listed using the
     * [tld info](/docs/api/providers/infoTld/) call. Also an overview is provided on the
     * [properties overview](https://dm.realtimeregister.com/docs/api/tlds/metadata#contactProperties) page.
     *
     *
     * Starts a process, so the result comes back in a ProcessResponse.
     * getResult() is the decoded body - always null, this command has none.
     * getProcessId() is the `X-Process-Id` that ties the api's notifications and
     * GET /processes/{id} to this call, null when the answer carried none. isAsync() is
     * true when the api answered 202: it accepted the command and a notification follows.
     *
     * @param string $handle The contact handle
     * @param string $registry The name of the registry
     * @param \RealtimeRegister\Model\AddContactRegistryPropertiesCommand $command
     * @link https://realtimeregister.com/docs/api/contacts/addContactRegistryProperties/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return \RealtimeRegister\ProcessResponse<null>
     */
    public function addContactRegistryProperties(
        string $handle,
        string $registry,
        \RealtimeRegister\Model\AddContactRegistryPropertiesCommand $command,
    ): \RealtimeRegister\ProcessResponse {
        $response = $this->send('addContactRegistryProperties', $this->addContactRegistryPropertiesRequest($handle, $registry, $command));
        // the status and the X-Process-Id say whether and which process runs on: a bare
        // body would drop both, so the plain call keeps them next to it
        return \RealtimeRegister\ProcessResponse::fromResponse($response);
    }

    /**
     * addContactRegistryProperties(), with the status code and the response headers next to the decoded body.
     *
     * @param string $handle The contact handle
     * @param string $registry The name of the registry
     * @param \RealtimeRegister\Model\AddContactRegistryPropertiesCommand $command
     * @link https://realtimeregister.com/docs/api/contacts/addContactRegistryProperties/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return ApiResponse<null>
     */
    public function addContactRegistryPropertiesWithHttpInfo(
        string $handle,
        string $registry,
        \RealtimeRegister\Model\AddContactRegistryPropertiesCommand $command,
    ): ApiResponse {
        return $this->send('addContactRegistryProperties', $this->addContactRegistryPropertiesRequest($handle, $registry, $command));
    }

    /**
     * addContactRegistryProperties(), sent without waiting: the promise resolves to what addContactRegistryProperties()
     * returns - its isAsync() is the api's 202, not how this method was called,
     * and rejects with the exception it throws.
     *
     * @param string $handle The contact handle
     * @param string $registry The name of the registry
     * @param \RealtimeRegister\Model\AddContactRegistryPropertiesCommand $command
     * @link https://realtimeregister.com/docs/api/contacts/addContactRegistryProperties/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function addContactRegistryPropertiesAsync(
        string $handle,
        string $registry,
        \RealtimeRegister\Model\AddContactRegistryPropertiesCommand $command,
    ): PromiseInterface {
        return $this->sendAsync('addContactRegistryProperties', $this->addContactRegistryPropertiesRequest($handle, $registry, $command))
            ->then(static function (ApiResponse $response) {
                return \RealtimeRegister\ProcessResponse::fromResponse($response);
            });
    }

    /**
     * addContactRegistryPropertiesWithHttpInfo(), sent without waiting: the promise resolves to the ApiResponse.
     *
     * @param string $handle The contact handle
     * @param string $registry The name of the registry
     * @param \RealtimeRegister\Model\AddContactRegistryPropertiesCommand $command
     * @link https://realtimeregister.com/docs/api/contacts/addContactRegistryProperties/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function addContactRegistryPropertiesAsyncWithHttpInfo(
        string $handle,
        string $registry,
        \RealtimeRegister\Model\AddContactRegistryPropertiesCommand $command,
    ): PromiseInterface {
        return $this->sendAsync('addContactRegistryProperties', $this->addContactRegistryPropertiesRequest($handle, $registry, $command));
    }

    /**
     * The request of addContactRegistryProperties, every parameter of the operation included.
     *
     * @throws InvalidArgumentException
     */
    private function addContactRegistryPropertiesRequest(
        string $handle,
        string $registry,
        \RealtimeRegister\Model\AddContactRegistryPropertiesCommand $command,
    ): Request {
        ObjectSerializer::refuseUnrecognized($handle, $registry, $command);
        if (strlen($handle) > 40) {
            throw new InvalidArgumentException('$handle of addContactRegistryProperties is longer than 40 characters');
        }
        if (strlen($handle) < 3) {
            throw new InvalidArgumentException('$handle of addContactRegistryProperties is shorter than 3 characters');
        }
        $resourcePath = '/customers/{customer}/contacts/{handle}/{registry}';
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';

        // the customer is the client's, not an argument: the `{customer}` segment is filled
        // in here, encoded as every path segment is
        $resourcePath = str_replace(
            '{' . 'customer' . '}',
            ObjectSerializer::toPathValue($this->config->requireCustomer(), 'customer'),
            $resourcePath
        );
        $resourcePath = str_replace(
            '{handle}',
            ObjectSerializer::toPathValue($handle, 'handle'),
            $resourcePath
        );
        $resourcePath = str_replace(
            '{registry}',
            ObjectSerializer::toPathValue($registry, 'registry'),
            $resourcePath
        );

        $headers = [
            'Accept' => HeaderSelector::accept(['application/json', ]),
            'Content-Type' => 'application/json',
        ];
        try {
            $httpBody = json_encode(ObjectSerializer::sanitizeForSerialization($command, '\RealtimeRegister\Model\AddContactRegistryPropertiesCommand'), JSON_THROW_ON_ERROR);
        } catch (\JsonException $e) {
            throw new InvalidArgumentException('addContactRegistryProperties: the command cannot be written as json: ' . $e->getMessage(), 0, $e);
        }
        $headers['Authorization'] = $this->config->authorization();
        $headers = array_merge(['User-Agent' => $this->config->getUserAgent()], $headerParams, $headers);

        $query = ObjectSerializer::buildQuery($queryParams);
        return new Request(
            'POST',
            $this->config->getHost() . $resourcePath . ($query ? "?{$query}" : ''),
            $headers,
            $httpBody
        );
    }

    /**
     * Create Contact
     *
     * Used to create a contact
     *
     * Starts a process, so the result comes back in a ProcessResponse.
     * getResult() is the decoded body - always null, this command has none.
     * getProcessId() is the `X-Process-Id` that ties the api's notifications and
     * GET /processes/{id} to this call, null when the answer carried none. isAsync() is
     * true when the api answered 202: it accepted the command and a notification follows.
     *
     * @param string $handle The contact handle
     * @param \RealtimeRegister\Model\CreateContactCommand $command
     * @link https://realtimeregister.com/docs/api/contacts/createContact/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return \RealtimeRegister\ProcessResponse<null>
     */
    public function createContact(
        string $handle,
        \RealtimeRegister\Model\CreateContactCommand $command,
    ): \RealtimeRegister\ProcessResponse {
        $response = $this->send('createContact', $this->createContactRequest($handle, $command));
        // the status and the X-Process-Id say whether and which process runs on: a bare
        // body would drop both, so the plain call keeps them next to it
        return \RealtimeRegister\ProcessResponse::fromResponse($response);
    }

    /**
     * createContact(), with the status code and the response headers next to the decoded body.
     *
     * @param string $handle The contact handle
     * @param \RealtimeRegister\Model\CreateContactCommand $command
     * @link https://realtimeregister.com/docs/api/contacts/createContact/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return ApiResponse<null>
     */
    public function createContactWithHttpInfo(
        string $handle,
        \RealtimeRegister\Model\CreateContactCommand $command,
    ): ApiResponse {
        return $this->send('createContact', $this->createContactRequest($handle, $command));
    }

    /**
     * createContact(), sent without waiting: the promise resolves to what createContact()
     * returns - its isAsync() is the api's 202, not how this method was called,
     * and rejects with the exception it throws.
     *
     * @param string $handle The contact handle
     * @param \RealtimeRegister\Model\CreateContactCommand $command
     * @link https://realtimeregister.com/docs/api/contacts/createContact/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function createContactAsync(
        string $handle,
        \RealtimeRegister\Model\CreateContactCommand $command,
    ): PromiseInterface {
        return $this->sendAsync('createContact', $this->createContactRequest($handle, $command))
            ->then(static function (ApiResponse $response) {
                return \RealtimeRegister\ProcessResponse::fromResponse($response);
            });
    }

    /**
     * createContactWithHttpInfo(), sent without waiting: the promise resolves to the ApiResponse.
     *
     * @param string $handle The contact handle
     * @param \RealtimeRegister\Model\CreateContactCommand $command
     * @link https://realtimeregister.com/docs/api/contacts/createContact/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function createContactAsyncWithHttpInfo(
        string $handle,
        \RealtimeRegister\Model\CreateContactCommand $command,
    ): PromiseInterface {
        return $this->sendAsync('createContact', $this->createContactRequest($handle, $command));
    }

    /**
     * The request of createContact, every parameter of the operation included.
     *
     * @throws InvalidArgumentException
     */
    private function createContactRequest(
        string $handle,
        \RealtimeRegister\Model\CreateContactCommand $command,
    ): Request {
        ObjectSerializer::refuseUnrecognized($handle, $command);
        if (strlen($handle) > 40) {
            throw new InvalidArgumentException('$handle of createContact is longer than 40 characters');
        }
        if (strlen($handle) < 3) {
            throw new InvalidArgumentException('$handle of createContact is shorter than 3 characters');
        }
        $resourcePath = '/customers/{customer}/contacts/{handle}';
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';

        // the customer is the client's, not an argument: the `{customer}` segment is filled
        // in here, encoded as every path segment is
        $resourcePath = str_replace(
            '{' . 'customer' . '}',
            ObjectSerializer::toPathValue($this->config->requireCustomer(), 'customer'),
            $resourcePath
        );
        $resourcePath = str_replace(
            '{handle}',
            ObjectSerializer::toPathValue($handle, 'handle'),
            $resourcePath
        );

        $headers = [
            'Accept' => HeaderSelector::accept(['application/json', ]),
            'Content-Type' => 'application/json',
        ];
        try {
            $httpBody = json_encode(ObjectSerializer::sanitizeForSerialization($command, '\RealtimeRegister\Model\CreateContactCommand'), JSON_THROW_ON_ERROR);
        } catch (\JsonException $e) {
            throw new InvalidArgumentException('createContact: the command cannot be written as json: ' . $e->getMessage(), 0, $e);
        }
        $headers['Authorization'] = $this->config->authorization();
        $headers = array_merge(['User-Agent' => $this->config->getUserAgent()], $headerParams, $headers);

        $query = ObjectSerializer::buildQuery($queryParams);
        return new Request(
            'POST',
            $this->config->getHost() . $resourcePath . ($query ? "?{$query}" : ''),
            $headers,
            $httpBody
        );
    }

    /**
     * Delete contact
     *
     * Used to delete a contact
     *
     * Starts a process, so the result comes back in a ProcessResponse.
     * getResult() is the decoded body - always null, this command has none.
     * getProcessId() is the `X-Process-Id` that ties the api's notifications and
     * GET /processes/{id} to this call, null when the answer carried none. isAsync() is
     * true when the api answered 202: it accepted the command and a notification follows.
     *
     * @param string $handle The contact handle
     * @link https://realtimeregister.com/docs/api/contacts/deleteContact/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return \RealtimeRegister\ProcessResponse<null>
     */
    public function deleteContact(
        string $handle,
    ): \RealtimeRegister\ProcessResponse {
        $response = $this->send('deleteContact', $this->deleteContactRequest($handle));
        // the status and the X-Process-Id say whether and which process runs on: a bare
        // body would drop both, so the plain call keeps them next to it
        return \RealtimeRegister\ProcessResponse::fromResponse($response);
    }

    /**
     * deleteContact(), with the status code and the response headers next to the decoded body.
     *
     * @param string $handle The contact handle
     * @link https://realtimeregister.com/docs/api/contacts/deleteContact/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return ApiResponse<null>
     */
    public function deleteContactWithHttpInfo(
        string $handle,
    ): ApiResponse {
        return $this->send('deleteContact', $this->deleteContactRequest($handle));
    }

    /**
     * deleteContact(), sent without waiting: the promise resolves to what deleteContact()
     * returns - its isAsync() is the api's 202, not how this method was called,
     * and rejects with the exception it throws.
     *
     * @param string $handle The contact handle
     * @link https://realtimeregister.com/docs/api/contacts/deleteContact/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function deleteContactAsync(
        string $handle,
    ): PromiseInterface {
        return $this->sendAsync('deleteContact', $this->deleteContactRequest($handle))
            ->then(static function (ApiResponse $response) {
                return \RealtimeRegister\ProcessResponse::fromResponse($response);
            });
    }

    /**
     * deleteContactWithHttpInfo(), sent without waiting: the promise resolves to the ApiResponse.
     *
     * @param string $handle The contact handle
     * @link https://realtimeregister.com/docs/api/contacts/deleteContact/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function deleteContactAsyncWithHttpInfo(
        string $handle,
    ): PromiseInterface {
        return $this->sendAsync('deleteContact', $this->deleteContactRequest($handle));
    }

    /**
     * The request of deleteContact, every parameter of the operation included.
     *
     * @throws InvalidArgumentException
     */
    private function deleteContactRequest(
        string $handle,
    ): Request {
        ObjectSerializer::refuseUnrecognized($handle);
        if (strlen($handle) > 40) {
            throw new InvalidArgumentException('$handle of deleteContact is longer than 40 characters');
        }
        if (strlen($handle) < 3) {
            throw new InvalidArgumentException('$handle of deleteContact is shorter than 3 characters');
        }
        $resourcePath = '/customers/{customer}/contacts/{handle}';
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';

        // the customer is the client's, not an argument: the `{customer}` segment is filled
        // in here, encoded as every path segment is
        $resourcePath = str_replace(
            '{' . 'customer' . '}',
            ObjectSerializer::toPathValue($this->config->requireCustomer(), 'customer'),
            $resourcePath
        );
        $resourcePath = str_replace(
            '{handle}',
            ObjectSerializer::toPathValue($handle, 'handle'),
            $resourcePath
        );

        $headers = [
            'Accept' => HeaderSelector::accept(['application/json', ]),
        ];
        $headers['Authorization'] = $this->config->authorization();
        $headers = array_merge(['User-Agent' => $this->config->getUserAgent()], $headerParams, $headers);

        $query = ObjectSerializer::buildQuery($queryParams);
        return new Request(
            'DELETE',
            $this->config->getHost() . $resourcePath . ($query ? "?{$query}" : ''),
            $headers,
            $httpBody
        );
    }

    /**
     * Get contact
     *
     * Used to get a contact
     *
     * @param string $handle The contact handle
     * @link https://realtimeregister.com/docs/api/contacts/getContact/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return \RealtimeRegister\Model\Contact
     */
    public function getContact(
        string $handle,
    ): \RealtimeRegister\Model\Contact {
        $response = $this->send('getContact', $this->getContactRequest($handle, null));
        return $response->getData();
    }

    /**
     * getContact(), with the status code and the response headers next to the decoded body.
     *
     * @param string $handle The contact handle
     * @link https://realtimeregister.com/docs/api/contacts/getContact/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return ApiResponse<\RealtimeRegister\Model\Contact>
     */
    public function getContactWithHttpInfo(
        string $handle,
    ): ApiResponse {
        return $this->send('getContact', $this->getContactRequest($handle, null));
    }

    /**
     * getContact(), sent without waiting: the promise resolves to what getContact()
     * returns,
     * and rejects with the exception it throws.
     *
     * @param string $handle The contact handle
     * @link https://realtimeregister.com/docs/api/contacts/getContact/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function getContactAsync(
        string $handle,
    ): PromiseInterface {
        return $this->sendAsync('getContact', $this->getContactRequest($handle, null))
            ->then(static function (ApiResponse $response) {
                return $response->getData();
            });
    }

    /**
     * getContactWithHttpInfo(), sent without waiting: the promise resolves to the ApiResponse.
     *
     * @param string $handle The contact handle
     * @link https://realtimeregister.com/docs/api/contacts/getContact/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function getContactAsyncWithHttpInfo(
        string $handle,
    ): PromiseInterface {
        return $this->sendAsync('getContact', $this->getContactRequest($handle, null));
    }

    /**
     * getContact() with a `fields` selection. The answer holds the selected fields and the
     * ones the api always adds, so it reads as SparseContact: \RealtimeRegister\Model\Contact with every
     * property optional. getContact() answers the whole model, its required properties
     * non-null.
     *
     * @param string $handle The contact handle
     * @param non-empty-list<\RealtimeRegister\Model\ContactFields|\RealtimeRegister\FieldText> $fields the fields to answer with
     * @link https://realtimeregister.com/docs/api/contacts/getContact/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when $fields selects nothing
     */
    public function getContactSparse(
        string $handle,
        array $fields,
    ): \RealtimeRegister\Model\SparseContact {
        return $this->getContactSparseWithHttpInfo(handle: $handle, fields: $fields)->getData();
    }

    /**
     * getContactSparse(), with the status code and the response headers.
     *
     * @param string $handle The contact handle
     * @param non-empty-list<\RealtimeRegister\Model\ContactFields|\RealtimeRegister\FieldText> $fields the fields to answer with
     * @link https://realtimeregister.com/docs/api/contacts/getContact/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when $fields selects nothing
     * @return ApiResponse<\RealtimeRegister\Model\SparseContact>
     */
    public function getContactSparseWithHttpInfo(
        string $handle,
        array $fields,
    ): ApiResponse {
        if ($fields === []) {
            throw new InvalidArgumentException('getContactSparse requires a fields selection; getContact answers the whole model');
        }
        return $this->send('getContact', $this->getContactRequest($handle, $fields), '\RealtimeRegister\Model\SparseContact');
    }

    /**
     * The request of getContact, every parameter of the operation included.
     *
     * @throws InvalidArgumentException
     */
    private function getContactRequest(
        string $handle,
        ?array $fields = null,
    ): Request {
        ObjectSerializer::refuseUnrecognized($handle, $fields);
        if (strlen($handle) > 40) {
            throw new InvalidArgumentException('$handle of getContact is longer than 40 characters');
        }
        if (strlen($handle) < 3) {
            throw new InvalidArgumentException('$handle of getContact is shorter than 3 characters');
        }
        $resourcePath = '/customers/{customer}/contacts/{handle}';
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';

        $queryParams = \RealtimeRegister\FieldText::addToQuery($queryParams, $fields, \RealtimeRegister\Model\ContactFields::class);
        // the customer is the client's, not an argument: the `{customer}` segment is filled
        // in here, encoded as every path segment is
        $resourcePath = str_replace(
            '{' . 'customer' . '}',
            ObjectSerializer::toPathValue($this->config->requireCustomer(), 'customer'),
            $resourcePath
        );
        $resourcePath = str_replace(
            '{handle}',
            ObjectSerializer::toPathValue($handle, 'handle'),
            $resourcePath
        );

        $headers = [
            'Accept' => HeaderSelector::accept(['application/json', ]),
        ];
        $headers['Authorization'] = $this->config->authorization();
        $headers = array_merge(['User-Agent' => $this->config->getUserAgent()], $headerParams, $headers);

        $query = ObjectSerializer::buildQuery($queryParams);
        return new Request(
            'GET',
            $this->config->getHost() . $resourcePath . ($query ? "?{$query}" : ''),
            $headers,
            $httpBody
        );
    }

    /**
     * Get country
     *
     * Used to get a country
     *
     * @param string $code The ISO 3166-1 alpha-2 country code
     * @link https://realtimeregister.com/docs/api/contacts/getCountry/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return \RealtimeRegister\Model\Country
     */
    public function getCountry(
        string $code,
    ): \RealtimeRegister\Model\Country {
        $response = $this->send('getCountry', $this->getCountryRequest($code, null));
        return $response->getData();
    }

    /**
     * getCountry(), with the status code and the response headers next to the decoded body.
     *
     * @param string $code The ISO 3166-1 alpha-2 country code
     * @link https://realtimeregister.com/docs/api/contacts/getCountry/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return ApiResponse<\RealtimeRegister\Model\Country>
     */
    public function getCountryWithHttpInfo(
        string $code,
    ): ApiResponse {
        return $this->send('getCountry', $this->getCountryRequest($code, null));
    }

    /**
     * getCountry(), sent without waiting: the promise resolves to what getCountry()
     * returns,
     * and rejects with the exception it throws.
     *
     * @param string $code The ISO 3166-1 alpha-2 country code
     * @link https://realtimeregister.com/docs/api/contacts/getCountry/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function getCountryAsync(
        string $code,
    ): PromiseInterface {
        return $this->sendAsync('getCountry', $this->getCountryRequest($code, null))
            ->then(static function (ApiResponse $response) {
                return $response->getData();
            });
    }

    /**
     * getCountryWithHttpInfo(), sent without waiting: the promise resolves to the ApiResponse.
     *
     * @param string $code The ISO 3166-1 alpha-2 country code
     * @link https://realtimeregister.com/docs/api/contacts/getCountry/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function getCountryAsyncWithHttpInfo(
        string $code,
    ): PromiseInterface {
        return $this->sendAsync('getCountry', $this->getCountryRequest($code, null));
    }

    /**
     * getCountry() with a `fields` selection. The answer holds the selected fields and the
     * ones the api always adds, so it reads as SparseCountry: \RealtimeRegister\Model\Country with every
     * property optional. getCountry() answers the whole model, its required properties
     * non-null.
     *
     * @param string $code The ISO 3166-1 alpha-2 country code
     * @param non-empty-list<\RealtimeRegister\Model\CountryFields|\RealtimeRegister\FieldText> $fields the fields to answer with
     * @link https://realtimeregister.com/docs/api/contacts/getCountry/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when $fields selects nothing
     */
    public function getCountrySparse(
        string $code,
        array $fields,
    ): \RealtimeRegister\Model\SparseCountry {
        return $this->getCountrySparseWithHttpInfo(code: $code, fields: $fields)->getData();
    }

    /**
     * getCountrySparse(), with the status code and the response headers.
     *
     * @param string $code The ISO 3166-1 alpha-2 country code
     * @param non-empty-list<\RealtimeRegister\Model\CountryFields|\RealtimeRegister\FieldText> $fields the fields to answer with
     * @link https://realtimeregister.com/docs/api/contacts/getCountry/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when $fields selects nothing
     * @return ApiResponse<\RealtimeRegister\Model\SparseCountry>
     */
    public function getCountrySparseWithHttpInfo(
        string $code,
        array $fields,
    ): ApiResponse {
        if ($fields === []) {
            throw new InvalidArgumentException('getCountrySparse requires a fields selection; getCountry answers the whole model');
        }
        return $this->send('getCountry', $this->getCountryRequest($code, $fields), '\RealtimeRegister\Model\SparseCountry');
    }

    /**
     * getCountry(), answered from the client's cache for 86400 seconds after the api
     * answered it once.
     *
     * The plain getCountry() never touches the cache. The cache is the one the client
     * was built with (`cache:`), a map in the client's memory by default; it holds the
     * answer as json, so a caller changing a returned model never changes what the next
     * call reads.
     *
     * @param string $code The ISO 3166-1 alpha-2 country code
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @return \RealtimeRegister\Model\Country
     */
    public function getCountryCached(
        string $code,
    ): \RealtimeRegister\Model\Country {
        return $this->cached(
            \RealtimeRegister\Caching::cacheKey($this->config->getHost(), $this->config->getCustomer(), 'getCountry', $code),
            '\RealtimeRegister\Model\Country',
            86400,
            fn () => $this->getCountry(code: $code, )
        );
    }

    /**
     * The request of getCountry, every parameter of the operation included.
     *
     * @throws InvalidArgumentException
     */
    private function getCountryRequest(
        string $code,
        ?array $fields = null,
    ): Request {
        ObjectSerializer::refuseUnrecognized($code, $fields);
        if (strlen($code) > 2) {
            throw new InvalidArgumentException('$code of getCountry is longer than 2 characters');
        }
        if (strlen($code) < 2) {
            throw new InvalidArgumentException('$code of getCountry is shorter than 2 characters');
        }
        $resourcePath = '/countries/{code}';
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';

        $queryParams = \RealtimeRegister\FieldText::addToQuery($queryParams, $fields, \RealtimeRegister\Model\CountryFields::class);
        $resourcePath = str_replace(
            '{code}',
            ObjectSerializer::toPathValue($code, 'code'),
            $resourcePath
        );

        $headers = [
            'Accept' => HeaderSelector::accept(['application/json', ]),
        ];
        $headers['Authorization'] = $this->config->authorization();
        $headers = array_merge(['User-Agent' => $this->config->getUserAgent()], $headerParams, $headers);

        $query = ObjectSerializer::buildQuery($queryParams);
        return new Request(
            'GET',
            $this->config->getHost() . $resourcePath . ($query ? "?{$query}" : ''),
            $headers,
            $httpBody
        );
    }

    /**
     * Get validation category
     *
     * Used to get a validation category
     *
     * @param string $category The validation category name
     * @link https://realtimeregister.com/docs/api/contacts/getValidationCategory/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return \RealtimeRegister\Model\ValidationCategory
     */
    public function getValidationCategory(
        string $category,
    ): \RealtimeRegister\Model\ValidationCategory {
        $response = $this->send('getValidationCategory', $this->getValidationCategoryRequest($category, null));
        return $response->getData();
    }

    /**
     * getValidationCategory(), with the status code and the response headers next to the decoded body.
     *
     * @param string $category The validation category name
     * @link https://realtimeregister.com/docs/api/contacts/getValidationCategory/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return ApiResponse<\RealtimeRegister\Model\ValidationCategory>
     */
    public function getValidationCategoryWithHttpInfo(
        string $category,
    ): ApiResponse {
        return $this->send('getValidationCategory', $this->getValidationCategoryRequest($category, null));
    }

    /**
     * getValidationCategory(), sent without waiting: the promise resolves to what getValidationCategory()
     * returns,
     * and rejects with the exception it throws.
     *
     * @param string $category The validation category name
     * @link https://realtimeregister.com/docs/api/contacts/getValidationCategory/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function getValidationCategoryAsync(
        string $category,
    ): PromiseInterface {
        return $this->sendAsync('getValidationCategory', $this->getValidationCategoryRequest($category, null))
            ->then(static function (ApiResponse $response) {
                return $response->getData();
            });
    }

    /**
     * getValidationCategoryWithHttpInfo(), sent without waiting: the promise resolves to the ApiResponse.
     *
     * @param string $category The validation category name
     * @link https://realtimeregister.com/docs/api/contacts/getValidationCategory/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function getValidationCategoryAsyncWithHttpInfo(
        string $category,
    ): PromiseInterface {
        return $this->sendAsync('getValidationCategory', $this->getValidationCategoryRequest($category, null));
    }

    /**
     * getValidationCategory() with a `fields` selection. The answer holds the selected fields and the
     * ones the api always adds, so it reads as SparseValidationCategory: \RealtimeRegister\Model\ValidationCategory with every
     * property optional. getValidationCategory() answers the whole model, its required properties
     * non-null.
     *
     * @param string $category The validation category name
     * @param non-empty-list<\RealtimeRegister\Model\ValidationCategoryFields|\RealtimeRegister\FieldText> $fields the fields to answer with
     * @link https://realtimeregister.com/docs/api/contacts/getValidationCategory/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when $fields selects nothing
     */
    public function getValidationCategorySparse(
        string $category,
        array $fields,
    ): \RealtimeRegister\Model\SparseValidationCategory {
        return $this->getValidationCategorySparseWithHttpInfo(category: $category, fields: $fields)->getData();
    }

    /**
     * getValidationCategorySparse(), with the status code and the response headers.
     *
     * @param string $category The validation category name
     * @param non-empty-list<\RealtimeRegister\Model\ValidationCategoryFields|\RealtimeRegister\FieldText> $fields the fields to answer with
     * @link https://realtimeregister.com/docs/api/contacts/getValidationCategory/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when $fields selects nothing
     * @return ApiResponse<\RealtimeRegister\Model\SparseValidationCategory>
     */
    public function getValidationCategorySparseWithHttpInfo(
        string $category,
        array $fields,
    ): ApiResponse {
        if ($fields === []) {
            throw new InvalidArgumentException('getValidationCategorySparse requires a fields selection; getValidationCategory answers the whole model');
        }
        return $this->send('getValidationCategory', $this->getValidationCategoryRequest($category, $fields), '\RealtimeRegister\Model\SparseValidationCategory');
    }

    /**
     * getValidationCategory(), answered from the client's cache for 86400 seconds after the api
     * answered it once.
     *
     * The plain getValidationCategory() never touches the cache. The cache is the one the client
     * was built with (`cache:`), a map in the client's memory by default; it holds the
     * answer as json, so a caller changing a returned model never changes what the next
     * call reads.
     *
     * @param string $category The validation category name
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @return \RealtimeRegister\Model\ValidationCategory
     */
    public function getValidationCategoryCached(
        string $category,
    ): \RealtimeRegister\Model\ValidationCategory {
        return $this->cached(
            \RealtimeRegister\Caching::cacheKey($this->config->getHost(), $this->config->getCustomer(), 'getValidationCategory', $category),
            '\RealtimeRegister\Model\ValidationCategory',
            86400,
            fn () => $this->getValidationCategory(category: $category, )
        );
    }

    /**
     * The request of getValidationCategory, every parameter of the operation included.
     *
     * @throws InvalidArgumentException
     */
    private function getValidationCategoryRequest(
        string $category,
        ?array $fields = null,
    ): Request {
        ObjectSerializer::refuseUnrecognized($category, $fields);
        $resourcePath = '/validation/categories/{category}';
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';

        $queryParams = \RealtimeRegister\FieldText::addToQuery($queryParams, $fields, \RealtimeRegister\Model\ValidationCategoryFields::class);
        $resourcePath = str_replace(
            '{category}',
            ObjectSerializer::toPathValue($category, 'category'),
            $resourcePath
        );

        $headers = [
            'Accept' => HeaderSelector::accept(['application/json', ]),
        ];
        $headers['Authorization'] = $this->config->authorization();
        $headers = array_merge(['User-Agent' => $this->config->getUserAgent()], $headerParams, $headers);

        $query = ObjectSerializer::buildQuery($queryParams);
        return new Request(
            'GET',
            $this->config->getHost() . $resourcePath . ($query ? "?{$query}" : ''),
            $headers,
            $httpBody
        );
    }

    /**
     * List contacts
     *
     * Used to list and search contacts.
     *
     * The request parameters are expected in the generic listing request format, available filter and order fields are
     * listed below.
     *
     * | Name                   | Type                | Sortable |
     * | ---------------------- | ------------------- | -------- |
     * | addressLine            | List <String> |          |
     * | handle                 | String              | ✓        |
     * | organization           | String              | ✓        |
     * | name                   | String              | ✓        |
     * | postalCode             | String              | ✓        |
     * | city                   | String              | ✓        |
     * | state                  | String              | ✓        |
     * | country                | String              | ✓        |
     * | registries             | String              |          |
     * | email                  | String              | ✓        |
     * | voice                  | String              | ✓        |
     * | fax                    | String              | ✓        |
     * | brand                  | String              | ✓        |
     * | validation             | String              |          |
     * | createdDate            | Timestamp           | ✓        |
     * | updatedDate            | Timestamp           | ✓        |
     * | disclosedFields        | List <Enum>   |          |
     * | verificationClaims     | List <Enum>   |          |
     * | verificationSource     | String              |          |
     * | verificationDate       | Timestamp           |          |
     * | verificationMethod     | Enum                |          |
     * | verificationProof      | Enum                |          |
     * | verificationExternalId | String              |          |
     *
     *
     * `$filter` takes the conditions the field handles of
     * \RealtimeRegister\Model\ContactFilter make, each sent as one query parameter in the order
     * given, and `$order` the values of \RealtimeRegister\Model\ContactOrder.
     *
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\ContactFilter>>|null $filter Filtering is used to select a subset of entities. The specific fields that support filtering differ
     * per listing. Specifying multiple filters on the same field is supported.
     *
     * Filter parameters are structured so that the key contains the field to filter and the operator
     * separated by a colon (":") and the value is the value to apply the operator to. The colon and
     * operator are optional and will default to the equal ("eq") operator, the allowed operator types
     * differ per field type.
     *
     * @param list<\RealtimeRegister\Model\ContactOrder|\RealtimeRegister\OrderText>|null $order The field to use for ordering, default differs per listing. When prefixed with a minus sign ("-") ordering will be descending. To order by multiple fields, pass them as a comma separated list ("order=-createdDate,domainName"); they are applied in the order they appear. For backwards compatibility the parameter may also be repeated ("order=-createdDate&order=domainName").
     * @param int|null $offset The offset to start at (the api's default: 0)
     * @param int|null $limit The number of entities to request, defaults to 10. A count only query can be done with a limit of 0. (the api's default: 10)
     * @param string|null $q Generic search over all fields
     * @param bool|null $total The default is to return a total count of all matched entities in the result, if this is not necessary it can be omitted with this flag. This will result in a speed improvement (the api's default: true)
     * @link https://realtimeregister.com/docs/api/contacts/listContacts/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return \RealtimeRegister\Model\ContactsList
     */
    public function listContacts(
        ?array $filter = null,
        ?array $order = null,
        ?int $offset = null,
        ?int $limit = null,
        ?string $q = null,
        ?bool $total = null,
    ): \RealtimeRegister\Model\ContactsList {
        $response = $this->send('listContacts', $this->listContactsRequest($filter, $order, $offset, $limit, null, $q, $total, null));
        return $response->getData();
    }

    /**
     * listContacts(), with the status code and the response headers next to the decoded body.
     *
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\ContactFilter>>|null $filter Filtering is used to select a subset of entities. The specific fields that support filtering differ
     * per listing. Specifying multiple filters on the same field is supported.
     *
     * Filter parameters are structured so that the key contains the field to filter and the operator
     * separated by a colon (":") and the value is the value to apply the operator to. The colon and
     * operator are optional and will default to the equal ("eq") operator, the allowed operator types
     * differ per field type.
     *
     * @param list<\RealtimeRegister\Model\ContactOrder|\RealtimeRegister\OrderText>|null $order The field to use for ordering, default differs per listing. When prefixed with a minus sign ("-") ordering will be descending. To order by multiple fields, pass them as a comma separated list ("order=-createdDate,domainName"); they are applied in the order they appear. For backwards compatibility the parameter may also be repeated ("order=-createdDate&order=domainName").
     * @param int|null $offset The offset to start at (the api's default: 0)
     * @param int|null $limit The number of entities to request, defaults to 10. A count only query can be done with a limit of 0. (the api's default: 10)
     * @param string|null $q Generic search over all fields
     * @param bool|null $total The default is to return a total count of all matched entities in the result, if this is not necessary it can be omitted with this flag. This will result in a speed improvement (the api's default: true)
     * @link https://realtimeregister.com/docs/api/contacts/listContacts/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return ApiResponse<\RealtimeRegister\Model\ContactsList>
     */
    public function listContactsWithHttpInfo(
        ?array $filter = null,
        ?array $order = null,
        ?int $offset = null,
        ?int $limit = null,
        ?string $q = null,
        ?bool $total = null,
    ): ApiResponse {
        return $this->send('listContacts', $this->listContactsRequest($filter, $order, $offset, $limit, null, $q, $total, null));
    }

    /**
     * listContacts(), sent without waiting: the promise resolves to what listContacts()
     * returns,
     * and rejects with the exception it throws.
     *
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\ContactFilter>>|null $filter Filtering is used to select a subset of entities. The specific fields that support filtering differ
     * per listing. Specifying multiple filters on the same field is supported.
     *
     * Filter parameters are structured so that the key contains the field to filter and the operator
     * separated by a colon (":") and the value is the value to apply the operator to. The colon and
     * operator are optional and will default to the equal ("eq") operator, the allowed operator types
     * differ per field type.
     *
     * @param list<\RealtimeRegister\Model\ContactOrder|\RealtimeRegister\OrderText>|null $order The field to use for ordering, default differs per listing. When prefixed with a minus sign ("-") ordering will be descending. To order by multiple fields, pass them as a comma separated list ("order=-createdDate,domainName"); they are applied in the order they appear. For backwards compatibility the parameter may also be repeated ("order=-createdDate&order=domainName").
     * @param int|null $offset The offset to start at (the api's default: 0)
     * @param int|null $limit The number of entities to request, defaults to 10. A count only query can be done with a limit of 0. (the api's default: 10)
     * @param string|null $q Generic search over all fields
     * @param bool|null $total The default is to return a total count of all matched entities in the result, if this is not necessary it can be omitted with this flag. This will result in a speed improvement (the api's default: true)
     * @link https://realtimeregister.com/docs/api/contacts/listContacts/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function listContactsAsync(
        ?array $filter = null,
        ?array $order = null,
        ?int $offset = null,
        ?int $limit = null,
        ?string $q = null,
        ?bool $total = null,
    ): PromiseInterface {
        return $this->sendAsync('listContacts', $this->listContactsRequest($filter, $order, $offset, $limit, null, $q, $total, null))
            ->then(static function (ApiResponse $response) {
                return $response->getData();
            });
    }

    /**
     * listContactsWithHttpInfo(), sent without waiting: the promise resolves to the ApiResponse.
     *
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\ContactFilter>>|null $filter Filtering is used to select a subset of entities. The specific fields that support filtering differ
     * per listing. Specifying multiple filters on the same field is supported.
     *
     * Filter parameters are structured so that the key contains the field to filter and the operator
     * separated by a colon (":") and the value is the value to apply the operator to. The colon and
     * operator are optional and will default to the equal ("eq") operator, the allowed operator types
     * differ per field type.
     *
     * @param list<\RealtimeRegister\Model\ContactOrder|\RealtimeRegister\OrderText>|null $order The field to use for ordering, default differs per listing. When prefixed with a minus sign ("-") ordering will be descending. To order by multiple fields, pass them as a comma separated list ("order=-createdDate,domainName"); they are applied in the order they appear. For backwards compatibility the parameter may also be repeated ("order=-createdDate&order=domainName").
     * @param int|null $offset The offset to start at (the api's default: 0)
     * @param int|null $limit The number of entities to request, defaults to 10. A count only query can be done with a limit of 0. (the api's default: 10)
     * @param string|null $q Generic search over all fields
     * @param bool|null $total The default is to return a total count of all matched entities in the result, if this is not necessary it can be omitted with this flag. This will result in a speed improvement (the api's default: true)
     * @link https://realtimeregister.com/docs/api/contacts/listContacts/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function listContactsAsyncWithHttpInfo(
        ?array $filter = null,
        ?array $order = null,
        ?int $offset = null,
        ?int $limit = null,
        ?string $q = null,
        ?bool $total = null,
    ): PromiseInterface {
        return $this->sendAsync('listContacts', $this->listContactsRequest($filter, $order, $offset, $limit, null, $q, $total, null));
    }

    /**
     * listContacts() with a `fields` selection. The answer holds the selected fields and the
     * ones the api always adds, so it reads as SparseContactsList: \RealtimeRegister\Model\ContactsList with every
     * property optional. listContacts() answers the whole model, its required properties
     * non-null.
     *
     * @param non-empty-list<\RealtimeRegister\Model\ContactFields|\RealtimeRegister\FieldText> $fields the fields to answer with
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\ContactFilter>>|null $filter Filtering is used to select a subset of entities. The specific fields that support filtering differ
     * per listing. Specifying multiple filters on the same field is supported.
     *
     * Filter parameters are structured so that the key contains the field to filter and the operator
     * separated by a colon (":") and the value is the value to apply the operator to. The colon and
     * operator are optional and will default to the equal ("eq") operator, the allowed operator types
     * differ per field type.
     *
     * @param list<\RealtimeRegister\Model\ContactOrder|\RealtimeRegister\OrderText>|null $order The field to use for ordering, default differs per listing. When prefixed with a minus sign ("-") ordering will be descending. To order by multiple fields, pass them as a comma separated list ("order=-createdDate,domainName"); they are applied in the order they appear. For backwards compatibility the parameter may also be repeated ("order=-createdDate&order=domainName").
     * @param int|null $offset The offset to start at (the api's default: 0)
     * @param int|null $limit The number of entities to request, defaults to 10. A count only query can be done with a limit of 0. (the api's default: 10)
     * @param string|null $q Generic search over all fields
     * @param bool|null $total The default is to return a total count of all matched entities in the result, if this is not necessary it can be omitted with this flag. This will result in a speed improvement (the api's default: true)
     * @link https://realtimeregister.com/docs/api/contacts/listContacts/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when $fields selects nothing
     */
    public function listContactsSparse(
        array $fields,
        ?array $filter = null,
        ?array $order = null,
        ?int $offset = null,
        ?int $limit = null,
        ?string $q = null,
        ?bool $total = null,
    ): \RealtimeRegister\Model\SparseContactsList {
        return $this->listContactsSparseWithHttpInfo(filter: $filter, order: $order, offset: $offset, limit: $limit, fields: $fields, q: $q, total: $total, )->getData();
    }

    /**
     * listContactsSparse(), with the status code and the response headers.
     *
     * @param non-empty-list<\RealtimeRegister\Model\ContactFields|\RealtimeRegister\FieldText> $fields the fields to answer with
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\ContactFilter>>|null $filter Filtering is used to select a subset of entities. The specific fields that support filtering differ
     * per listing. Specifying multiple filters on the same field is supported.
     *
     * Filter parameters are structured so that the key contains the field to filter and the operator
     * separated by a colon (":") and the value is the value to apply the operator to. The colon and
     * operator are optional and will default to the equal ("eq") operator, the allowed operator types
     * differ per field type.
     *
     * @param list<\RealtimeRegister\Model\ContactOrder|\RealtimeRegister\OrderText>|null $order The field to use for ordering, default differs per listing. When prefixed with a minus sign ("-") ordering will be descending. To order by multiple fields, pass them as a comma separated list ("order=-createdDate,domainName"); they are applied in the order they appear. For backwards compatibility the parameter may also be repeated ("order=-createdDate&order=domainName").
     * @param int|null $offset The offset to start at (the api's default: 0)
     * @param int|null $limit The number of entities to request, defaults to 10. A count only query can be done with a limit of 0. (the api's default: 10)
     * @param string|null $q Generic search over all fields
     * @param bool|null $total The default is to return a total count of all matched entities in the result, if this is not necessary it can be omitted with this flag. This will result in a speed improvement (the api's default: true)
     * @link https://realtimeregister.com/docs/api/contacts/listContacts/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when $fields selects nothing
     * @return ApiResponse<\RealtimeRegister\Model\SparseContactsList>
     */
    public function listContactsSparseWithHttpInfo(
        array $fields,
        ?array $filter = null,
        ?array $order = null,
        ?int $offset = null,
        ?int $limit = null,
        ?string $q = null,
        ?bool $total = null,
    ): ApiResponse {
        if ($fields === []) {
            throw new InvalidArgumentException('listContactsSparse requires a fields selection; listContacts answers the whole model');
        }
        return $this->send('listContacts', $this->listContactsRequest($filter, $order, $offset, $limit, $fields, $q, $total, null), '\RealtimeRegister\Model\SparseContactsList');
    }

    /**
     * How many records listContacts() matches, without reading any: `$filter` and `$q`
     * select them as they do on the listing. It asks with `limit=0`, which the api answers
     * with the count alone.
     *
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\ContactFilter>>|null $filter
     * @param string|null $q generic search over all fields
     *
     * @throws ApiException on an error status, or an answer that holds no total
     */
    public function countContacts(?array $filter = null, ?string $q = null): int
    {
        $listing = $this->listContacts(filter: $filter, q: $q, limit: 0);
        $total = $listing->getPagination()->getTotal();
        if ($total === null) {
            throw new ApiException("listContacts: the api's answer to a count holds no total");
        }
        return $total;
    }

    /**
     * Every page of listContacts(), fetched one at a time as the loop asks for the next.
     * `$offset` is where the walk starts and `$limit` the page size; the other arguments are
     * listContacts()'s. The walk ends on a short or empty page, or at the total.
     *
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\ContactFilter>>|null $filter Filtering is used to select a subset of entities. The specific fields that support filtering differ
     * per listing. Specifying multiple filters on the same field is supported.
     *
     * Filter parameters are structured so that the key contains the field to filter and the operator
     * separated by a colon (":") and the value is the value to apply the operator to. The colon and
     * operator are optional and will default to the equal ("eq") operator, the allowed operator types
     * differ per field type.
     *
     * @param list<\RealtimeRegister\Model\ContactOrder|\RealtimeRegister\OrderText>|null $order The field to use for ordering, default differs per listing. When prefixed with a minus sign ("-") ordering will be descending. To order by multiple fields, pass them as a comma separated list ("order=-createdDate,domainName"); they are applied in the order they appear. For backwards compatibility the parameter may also be repeated ("order=-createdDate&order=domainName").
     * @param int|null $offset The offset to start at (the api's default: 0)
     * @param int|null $limit The number of entities to request, defaults to 10. A count only query can be done with a limit of 0. (the api's default: 10)
     * @param string|null $q Generic search over all fields
     * @param bool|null $total The default is to return a total count of all matched entities in the result, if this is not necessary it can be omitted with this flag. This will result in a speed improvement (the api's default: true)
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @return \Generator<int, \RealtimeRegister\Page<\RealtimeRegister\Model\Contact>>
     */
    public function listContactsPages(
        ?array $filter = null,
        ?array $order = null,
        ?int $offset = null,
        ?int $limit = null,
        ?string $q = null,
        ?bool $total = null,
    ): \Generator {
        $arguments = ['filter' => $filter, 'order' => $order, 'offset' => $offset, 'limit' => $limit, 'q' => $q, 'total' => $total, ];
        yield from \RealtimeRegister\Pagination::paginate(fn (array $parameters) => $this->listContacts(...$parameters), $arguments);
    }

    /**
     * Every Contact of every page of listContacts(), one at a time: the pages of
     * listContactsPages(), flattened.
     *
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\ContactFilter>>|null $filter Filtering is used to select a subset of entities. The specific fields that support filtering differ
     * per listing. Specifying multiple filters on the same field is supported.
     *
     * Filter parameters are structured so that the key contains the field to filter and the operator
     * separated by a colon (":") and the value is the value to apply the operator to. The colon and
     * operator are optional and will default to the equal ("eq") operator, the allowed operator types
     * differ per field type.
     *
     * @param list<\RealtimeRegister\Model\ContactOrder|\RealtimeRegister\OrderText>|null $order The field to use for ordering, default differs per listing. When prefixed with a minus sign ("-") ordering will be descending. To order by multiple fields, pass them as a comma separated list ("order=-createdDate,domainName"); they are applied in the order they appear. For backwards compatibility the parameter may also be repeated ("order=-createdDate&order=domainName").
     * @param int|null $offset The offset to start at (the api's default: 0)
     * @param int|null $limit The number of entities to request, defaults to 10. A count only query can be done with a limit of 0. (the api's default: 10)
     * @param string|null $q Generic search over all fields
     * @param bool|null $total The default is to return a total count of all matched entities in the result, if this is not necessary it can be omitted with this flag. This will result in a speed improvement (the api's default: true)
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @return \Generator<int, \RealtimeRegister\Model\Contact>
     */
    public function listContactsAll(
        ?array $filter = null,
        ?array $order = null,
        ?int $offset = null,
        ?int $limit = null,
        ?string $q = null,
        ?bool $total = null,
    ): \Generator {
        foreach ($this->listContactsPages(filter: $filter, order: $order, offset: $offset, limit: $limit, q: $q, total: $total, ) as $page) {
            // yielded one by one, so the keys run on across pages: iterator_to_array() keeps them all
            foreach ($page as $entity) {
                yield $entity;
            }
        }
    }

    /**
     * Every record listContacts() matches, in one request, its rows read off the response
     * one at a time as the loop asks for them - the body is never held whole. A row holds the
     * identifying fields and the ones `$fields` selects, so it is a SparseContact.
     *
     * The api answers an export as one snapshot, where walking the pages can see a record
     * twice or miss one that moved while it walked.
     *
     * @param non-empty-list<\RealtimeRegister\Model\ContactFields|\RealtimeRegister\FieldText> $fields the fields each row holds
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\ContactFilter>>|null $filter
     * @param list<\RealtimeRegister\Model\ContactOrder|\RealtimeRegister\OrderText>|null $order
     * @param string|null $q generic search over all fields
     *
     * @throws ApiException on an error status, or an answer that ends before the export does
     *     or holds a row that is not json; a TransportException when no answer came back, or
     *     the connection closed before the whole export did
     * @throws InvalidArgumentException when $fields selects nothing
     * @return \Generator<int, \RealtimeRegister\Model\SparseContact>
     */
    public function exportContacts(array $fields, ?array $filter = null, ?array $order = null, ?string $q = null): \Generator
    {
        if ($fields === []) {
            throw new InvalidArgumentException('exportContacts requires a fields selection');
        }
        yield from $this->streamExport(
            'listContacts',
            $this->listContactsRequest(filter: $filter, order: $order, fields: $fields, q: $q, export: true),
            '\RealtimeRegister\Model\SparseContact'
        );
    }

    /**
     * Every record listContacts() matches, in one request, written to `$sink` as it arrives:
     * no model, nothing held whole, the bytes exactly what the api sent. For putting an export
     * on disk or through a pipe.
     *
     * @param resource $sink a writable stream: an fopen() handle, php://temp, php://stdout
     * @param list<\RealtimeRegister\Model\ContactFields|\RealtimeRegister\FieldText>|null $fields what each row holds besides the identifying fields
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\ContactFilter>>|null $filter
     * @param list<\RealtimeRegister\Model\ContactOrder|\RealtimeRegister\OrderText>|null $order
     * @param string|null $q generic search over all fields
     *
     * @throws ApiException on an error status; a TransportException when no answer came back,
     *     or the connection closed before the whole export did
     * @throws \RuntimeException when $sink refuses a write
     * @return int the number of bytes written
     */
    public function exportContactsTo($sink, ?array $fields = null, ?array $filter = null, ?array $order = null, ?string $q = null): int
    {
        return $this->copyExport(
            'listContacts',
            $sink,
            $this->listContactsRequest(filter: $filter, order: $order, fields: $fields, q: $q, export: true)
        );
    }

    /**
     * The request of listContacts, every parameter of the operation included.
     *
     * @throws InvalidArgumentException
     */
    private function listContactsRequest(
        ?array $filter = null,
        ?array $order = null,
        ?int $offset = null,
        ?int $limit = null,
        ?array $fields = null,
        ?string $q = null,
        ?bool $total = null,
        ?bool $export = null,
    ): Request {
        ObjectSerializer::refuseUnrecognized($filter, $order, $offset, $limit, $fields, $q, $total, $export);
        if ($offset !== null && $offset < 0) {
            throw new InvalidArgumentException('$offset of listContacts must be at least 0');
        }
        if ($limit !== null && $limit > 250) {
            throw new InvalidArgumentException('$limit of listContacts must be at most 250');
        }
        if ($limit !== null && $limit < 0) {
            throw new InvalidArgumentException('$limit of listContacts must be at least 0');
        }
        $resourcePath = '/customers/{customer}/contacts';
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';

        // filter conditions: one query pair each, in the order given - a repeated key repeats
        $queryParams = \RealtimeRegister\Filter::addToQuery($queryParams, $filter, \RealtimeRegister\Model\ContactFilter::class);
        // the fields in the order given, comma separated: the form the api documents
        $queryParams = \RealtimeRegister\OrderText::addToQuery($queryParams, $order, \RealtimeRegister\Model\ContactOrder::class);
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $offset,
            'offset',
            false
        ));
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $limit,
            'limit',
            false
        ));
        $queryParams = \RealtimeRegister\FieldText::addToQuery($queryParams, $fields, \RealtimeRegister\Model\ContactFields::class);
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $q,
            'q',
            false
        ));
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $total,
            'total',
            false
        ));
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $export,
            'export',
            false
        ));
        // the customer is the client's, not an argument: the `{customer}` segment is filled
        // in here, encoded as every path segment is
        $resourcePath = str_replace(
            '{' . 'customer' . '}',
            ObjectSerializer::toPathValue($this->config->requireCustomer(), 'customer'),
            $resourcePath
        );

        $headers = [
            'Accept' => HeaderSelector::accept(['application/json', ]),
        ];
        $headers['Authorization'] = $this->config->authorization();
        $headers = array_merge(['User-Agent' => $this->config->getUserAgent()], $headerParams, $headers);

        $query = ObjectSerializer::buildQuery($queryParams);
        return new Request(
            'GET',
            $this->config->getHost() . $resourcePath . ($query ? "?{$query}" : ''),
            $headers,
            $httpBody
        );
    }

    /**
     * List countries
     *
     * Used to list and search countries.
     *
     * The request parameters are expected in the generic listing request format, available filter and order fields are
     * listed below.
     *
     * | Name | Type   | Sortable |
     * | ---- | ------ | -------- |
     * | code | String | ✓        |
     * | name | String | ✓        |
     *
     *
     * `$filter` takes the conditions the field handles of
     * \RealtimeRegister\Model\CountryFilter make, each sent as one query parameter in the order
     * given, and `$order` the values of \RealtimeRegister\Model\CountryOrder.
     *
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\CountryFilter>>|null $filter Filtering is used to select a subset of entities. The specific fields that support filtering differ
     * per listing. Specifying multiple filters on the same field is supported.
     *
     * Filter parameters are structured so that the key contains the field to filter and the operator
     * separated by a colon (":") and the value is the value to apply the operator to. The colon and
     * operator are optional and will default to the equal ("eq") operator, the allowed operator types
     * differ per field type.
     *
     * @param list<\RealtimeRegister\Model\CountryOrder|\RealtimeRegister\OrderText>|null $order The field to use for ordering, default differs per listing. When prefixed with a minus sign ("-") ordering will be descending. To order by multiple fields, pass them as a comma separated list ("order=-createdDate,domainName"); they are applied in the order they appear. For backwards compatibility the parameter may also be repeated ("order=-createdDate&order=domainName").
     * @param int|null $offset The offset to start at (the api's default: 0)
     * @param int|null $limit The number of entities to request, defaults to 10. A count only query can be done with a limit of 0. (the api's default: 10)
     * @param string|null $q Generic search over all fields
     * @param bool|null $total The default is to return a total count of all matched entities in the result, if this is not necessary it can be omitted with this flag. This will result in a speed improvement (the api's default: true)
     * @link https://realtimeregister.com/docs/api/contacts/listCountries/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return \RealtimeRegister\Model\CountriesList
     */
    public function listCountries(
        ?array $filter = null,
        ?array $order = null,
        ?int $offset = null,
        ?int $limit = null,
        ?string $q = null,
        ?bool $total = null,
    ): \RealtimeRegister\Model\CountriesList {
        $response = $this->send('listCountries', $this->listCountriesRequest($filter, $order, $offset, $limit, null, $q, $total, null));
        return $response->getData();
    }

    /**
     * listCountries(), with the status code and the response headers next to the decoded body.
     *
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\CountryFilter>>|null $filter Filtering is used to select a subset of entities. The specific fields that support filtering differ
     * per listing. Specifying multiple filters on the same field is supported.
     *
     * Filter parameters are structured so that the key contains the field to filter and the operator
     * separated by a colon (":") and the value is the value to apply the operator to. The colon and
     * operator are optional and will default to the equal ("eq") operator, the allowed operator types
     * differ per field type.
     *
     * @param list<\RealtimeRegister\Model\CountryOrder|\RealtimeRegister\OrderText>|null $order The field to use for ordering, default differs per listing. When prefixed with a minus sign ("-") ordering will be descending. To order by multiple fields, pass them as a comma separated list ("order=-createdDate,domainName"); they are applied in the order they appear. For backwards compatibility the parameter may also be repeated ("order=-createdDate&order=domainName").
     * @param int|null $offset The offset to start at (the api's default: 0)
     * @param int|null $limit The number of entities to request, defaults to 10. A count only query can be done with a limit of 0. (the api's default: 10)
     * @param string|null $q Generic search over all fields
     * @param bool|null $total The default is to return a total count of all matched entities in the result, if this is not necessary it can be omitted with this flag. This will result in a speed improvement (the api's default: true)
     * @link https://realtimeregister.com/docs/api/contacts/listCountries/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return ApiResponse<\RealtimeRegister\Model\CountriesList>
     */
    public function listCountriesWithHttpInfo(
        ?array $filter = null,
        ?array $order = null,
        ?int $offset = null,
        ?int $limit = null,
        ?string $q = null,
        ?bool $total = null,
    ): ApiResponse {
        return $this->send('listCountries', $this->listCountriesRequest($filter, $order, $offset, $limit, null, $q, $total, null));
    }

    /**
     * listCountries(), sent without waiting: the promise resolves to what listCountries()
     * returns,
     * and rejects with the exception it throws.
     *
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\CountryFilter>>|null $filter Filtering is used to select a subset of entities. The specific fields that support filtering differ
     * per listing. Specifying multiple filters on the same field is supported.
     *
     * Filter parameters are structured so that the key contains the field to filter and the operator
     * separated by a colon (":") and the value is the value to apply the operator to. The colon and
     * operator are optional and will default to the equal ("eq") operator, the allowed operator types
     * differ per field type.
     *
     * @param list<\RealtimeRegister\Model\CountryOrder|\RealtimeRegister\OrderText>|null $order The field to use for ordering, default differs per listing. When prefixed with a minus sign ("-") ordering will be descending. To order by multiple fields, pass them as a comma separated list ("order=-createdDate,domainName"); they are applied in the order they appear. For backwards compatibility the parameter may also be repeated ("order=-createdDate&order=domainName").
     * @param int|null $offset The offset to start at (the api's default: 0)
     * @param int|null $limit The number of entities to request, defaults to 10. A count only query can be done with a limit of 0. (the api's default: 10)
     * @param string|null $q Generic search over all fields
     * @param bool|null $total The default is to return a total count of all matched entities in the result, if this is not necessary it can be omitted with this flag. This will result in a speed improvement (the api's default: true)
     * @link https://realtimeregister.com/docs/api/contacts/listCountries/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function listCountriesAsync(
        ?array $filter = null,
        ?array $order = null,
        ?int $offset = null,
        ?int $limit = null,
        ?string $q = null,
        ?bool $total = null,
    ): PromiseInterface {
        return $this->sendAsync('listCountries', $this->listCountriesRequest($filter, $order, $offset, $limit, null, $q, $total, null))
            ->then(static function (ApiResponse $response) {
                return $response->getData();
            });
    }

    /**
     * listCountriesWithHttpInfo(), sent without waiting: the promise resolves to the ApiResponse.
     *
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\CountryFilter>>|null $filter Filtering is used to select a subset of entities. The specific fields that support filtering differ
     * per listing. Specifying multiple filters on the same field is supported.
     *
     * Filter parameters are structured so that the key contains the field to filter and the operator
     * separated by a colon (":") and the value is the value to apply the operator to. The colon and
     * operator are optional and will default to the equal ("eq") operator, the allowed operator types
     * differ per field type.
     *
     * @param list<\RealtimeRegister\Model\CountryOrder|\RealtimeRegister\OrderText>|null $order The field to use for ordering, default differs per listing. When prefixed with a minus sign ("-") ordering will be descending. To order by multiple fields, pass them as a comma separated list ("order=-createdDate,domainName"); they are applied in the order they appear. For backwards compatibility the parameter may also be repeated ("order=-createdDate&order=domainName").
     * @param int|null $offset The offset to start at (the api's default: 0)
     * @param int|null $limit The number of entities to request, defaults to 10. A count only query can be done with a limit of 0. (the api's default: 10)
     * @param string|null $q Generic search over all fields
     * @param bool|null $total The default is to return a total count of all matched entities in the result, if this is not necessary it can be omitted with this flag. This will result in a speed improvement (the api's default: true)
     * @link https://realtimeregister.com/docs/api/contacts/listCountries/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function listCountriesAsyncWithHttpInfo(
        ?array $filter = null,
        ?array $order = null,
        ?int $offset = null,
        ?int $limit = null,
        ?string $q = null,
        ?bool $total = null,
    ): PromiseInterface {
        return $this->sendAsync('listCountries', $this->listCountriesRequest($filter, $order, $offset, $limit, null, $q, $total, null));
    }

    /**
     * listCountries() with a `fields` selection. The answer holds the selected fields and the
     * ones the api always adds, so it reads as SparseCountriesList: \RealtimeRegister\Model\CountriesList with every
     * property optional. listCountries() answers the whole model, its required properties
     * non-null.
     *
     * @param non-empty-list<\RealtimeRegister\Model\CountryFields|\RealtimeRegister\FieldText> $fields the fields to answer with
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\CountryFilter>>|null $filter Filtering is used to select a subset of entities. The specific fields that support filtering differ
     * per listing. Specifying multiple filters on the same field is supported.
     *
     * Filter parameters are structured so that the key contains the field to filter and the operator
     * separated by a colon (":") and the value is the value to apply the operator to. The colon and
     * operator are optional and will default to the equal ("eq") operator, the allowed operator types
     * differ per field type.
     *
     * @param list<\RealtimeRegister\Model\CountryOrder|\RealtimeRegister\OrderText>|null $order The field to use for ordering, default differs per listing. When prefixed with a minus sign ("-") ordering will be descending. To order by multiple fields, pass them as a comma separated list ("order=-createdDate,domainName"); they are applied in the order they appear. For backwards compatibility the parameter may also be repeated ("order=-createdDate&order=domainName").
     * @param int|null $offset The offset to start at (the api's default: 0)
     * @param int|null $limit The number of entities to request, defaults to 10. A count only query can be done with a limit of 0. (the api's default: 10)
     * @param string|null $q Generic search over all fields
     * @param bool|null $total The default is to return a total count of all matched entities in the result, if this is not necessary it can be omitted with this flag. This will result in a speed improvement (the api's default: true)
     * @link https://realtimeregister.com/docs/api/contacts/listCountries/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when $fields selects nothing
     */
    public function listCountriesSparse(
        array $fields,
        ?array $filter = null,
        ?array $order = null,
        ?int $offset = null,
        ?int $limit = null,
        ?string $q = null,
        ?bool $total = null,
    ): \RealtimeRegister\Model\SparseCountriesList {
        return $this->listCountriesSparseWithHttpInfo(filter: $filter, order: $order, offset: $offset, limit: $limit, fields: $fields, q: $q, total: $total, )->getData();
    }

    /**
     * listCountriesSparse(), with the status code and the response headers.
     *
     * @param non-empty-list<\RealtimeRegister\Model\CountryFields|\RealtimeRegister\FieldText> $fields the fields to answer with
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\CountryFilter>>|null $filter Filtering is used to select a subset of entities. The specific fields that support filtering differ
     * per listing. Specifying multiple filters on the same field is supported.
     *
     * Filter parameters are structured so that the key contains the field to filter and the operator
     * separated by a colon (":") and the value is the value to apply the operator to. The colon and
     * operator are optional and will default to the equal ("eq") operator, the allowed operator types
     * differ per field type.
     *
     * @param list<\RealtimeRegister\Model\CountryOrder|\RealtimeRegister\OrderText>|null $order The field to use for ordering, default differs per listing. When prefixed with a minus sign ("-") ordering will be descending. To order by multiple fields, pass them as a comma separated list ("order=-createdDate,domainName"); they are applied in the order they appear. For backwards compatibility the parameter may also be repeated ("order=-createdDate&order=domainName").
     * @param int|null $offset The offset to start at (the api's default: 0)
     * @param int|null $limit The number of entities to request, defaults to 10. A count only query can be done with a limit of 0. (the api's default: 10)
     * @param string|null $q Generic search over all fields
     * @param bool|null $total The default is to return a total count of all matched entities in the result, if this is not necessary it can be omitted with this flag. This will result in a speed improvement (the api's default: true)
     * @link https://realtimeregister.com/docs/api/contacts/listCountries/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when $fields selects nothing
     * @return ApiResponse<\RealtimeRegister\Model\SparseCountriesList>
     */
    public function listCountriesSparseWithHttpInfo(
        array $fields,
        ?array $filter = null,
        ?array $order = null,
        ?int $offset = null,
        ?int $limit = null,
        ?string $q = null,
        ?bool $total = null,
    ): ApiResponse {
        if ($fields === []) {
            throw new InvalidArgumentException('listCountriesSparse requires a fields selection; listCountries answers the whole model');
        }
        return $this->send('listCountries', $this->listCountriesRequest($filter, $order, $offset, $limit, $fields, $q, $total, null), '\RealtimeRegister\Model\SparseCountriesList');
    }

    /**
     * How many records listCountries() matches, without reading any: `$filter` and `$q`
     * select them as they do on the listing. It asks with `limit=0`, which the api answers
     * with the count alone.
     *
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\CountryFilter>>|null $filter
     * @param string|null $q generic search over all fields
     *
     * @throws ApiException on an error status, or an answer that holds no total
     */
    public function countCountries(?array $filter = null, ?string $q = null): int
    {
        $listing = $this->listCountries(filter: $filter, q: $q, limit: 0);
        $total = $listing->getPagination()->getTotal();
        if ($total === null) {
            throw new ApiException("listCountries: the api's answer to a count holds no total");
        }
        return $total;
    }

    /**
     * Every page of listCountries(), fetched one at a time as the loop asks for the next.
     * `$offset` is where the walk starts and `$limit` the page size; the other arguments are
     * listCountries()'s. The walk ends on a short or empty page, or at the total.
     *
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\CountryFilter>>|null $filter Filtering is used to select a subset of entities. The specific fields that support filtering differ
     * per listing. Specifying multiple filters on the same field is supported.
     *
     * Filter parameters are structured so that the key contains the field to filter and the operator
     * separated by a colon (":") and the value is the value to apply the operator to. The colon and
     * operator are optional and will default to the equal ("eq") operator, the allowed operator types
     * differ per field type.
     *
     * @param list<\RealtimeRegister\Model\CountryOrder|\RealtimeRegister\OrderText>|null $order The field to use for ordering, default differs per listing. When prefixed with a minus sign ("-") ordering will be descending. To order by multiple fields, pass them as a comma separated list ("order=-createdDate,domainName"); they are applied in the order they appear. For backwards compatibility the parameter may also be repeated ("order=-createdDate&order=domainName").
     * @param int|null $offset The offset to start at (the api's default: 0)
     * @param int|null $limit The number of entities to request, defaults to 10. A count only query can be done with a limit of 0. (the api's default: 10)
     * @param string|null $q Generic search over all fields
     * @param bool|null $total The default is to return a total count of all matched entities in the result, if this is not necessary it can be omitted with this flag. This will result in a speed improvement (the api's default: true)
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @return \Generator<int, \RealtimeRegister\Page<\RealtimeRegister\Model\Country>>
     */
    public function listCountriesPages(
        ?array $filter = null,
        ?array $order = null,
        ?int $offset = null,
        ?int $limit = null,
        ?string $q = null,
        ?bool $total = null,
    ): \Generator {
        $arguments = ['filter' => $filter, 'order' => $order, 'offset' => $offset, 'limit' => $limit, 'q' => $q, 'total' => $total, ];
        yield from \RealtimeRegister\Pagination::paginate(fn (array $parameters) => $this->listCountries(...$parameters), $arguments);
    }

    /**
     * Every Country of every page of listCountries(), one at a time: the pages of
     * listCountriesPages(), flattened.
     *
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\CountryFilter>>|null $filter Filtering is used to select a subset of entities. The specific fields that support filtering differ
     * per listing. Specifying multiple filters on the same field is supported.
     *
     * Filter parameters are structured so that the key contains the field to filter and the operator
     * separated by a colon (":") and the value is the value to apply the operator to. The colon and
     * operator are optional and will default to the equal ("eq") operator, the allowed operator types
     * differ per field type.
     *
     * @param list<\RealtimeRegister\Model\CountryOrder|\RealtimeRegister\OrderText>|null $order The field to use for ordering, default differs per listing. When prefixed with a minus sign ("-") ordering will be descending. To order by multiple fields, pass them as a comma separated list ("order=-createdDate,domainName"); they are applied in the order they appear. For backwards compatibility the parameter may also be repeated ("order=-createdDate&order=domainName").
     * @param int|null $offset The offset to start at (the api's default: 0)
     * @param int|null $limit The number of entities to request, defaults to 10. A count only query can be done with a limit of 0. (the api's default: 10)
     * @param string|null $q Generic search over all fields
     * @param bool|null $total The default is to return a total count of all matched entities in the result, if this is not necessary it can be omitted with this flag. This will result in a speed improvement (the api's default: true)
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @return \Generator<int, \RealtimeRegister\Model\Country>
     */
    public function listCountriesAll(
        ?array $filter = null,
        ?array $order = null,
        ?int $offset = null,
        ?int $limit = null,
        ?string $q = null,
        ?bool $total = null,
    ): \Generator {
        foreach ($this->listCountriesPages(filter: $filter, order: $order, offset: $offset, limit: $limit, q: $q, total: $total, ) as $page) {
            // yielded one by one, so the keys run on across pages: iterator_to_array() keeps them all
            foreach ($page as $entity) {
                yield $entity;
            }
        }
    }

    /**
     * Every record listCountries() matches, in one request, its rows read off the response
     * one at a time as the loop asks for them - the body is never held whole. A row holds the
     * identifying fields and the ones `$fields` selects, so it is a SparseCountry.
     *
     * The api answers an export as one snapshot, where walking the pages can see a record
     * twice or miss one that moved while it walked.
     *
     * @param non-empty-list<\RealtimeRegister\Model\CountryFields|\RealtimeRegister\FieldText> $fields the fields each row holds
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\CountryFilter>>|null $filter
     * @param list<\RealtimeRegister\Model\CountryOrder|\RealtimeRegister\OrderText>|null $order
     * @param string|null $q generic search over all fields
     *
     * @throws ApiException on an error status, or an answer that ends before the export does
     *     or holds a row that is not json; a TransportException when no answer came back, or
     *     the connection closed before the whole export did
     * @throws InvalidArgumentException when $fields selects nothing
     * @return \Generator<int, \RealtimeRegister\Model\SparseCountry>
     */
    public function exportCountries(array $fields, ?array $filter = null, ?array $order = null, ?string $q = null): \Generator
    {
        if ($fields === []) {
            throw new InvalidArgumentException('exportCountries requires a fields selection');
        }
        yield from $this->streamExport(
            'listCountries',
            $this->listCountriesRequest(filter: $filter, order: $order, fields: $fields, q: $q, export: true),
            '\RealtimeRegister\Model\SparseCountry'
        );
    }

    /**
     * Every record listCountries() matches, in one request, written to `$sink` as it arrives:
     * no model, nothing held whole, the bytes exactly what the api sent. For putting an export
     * on disk or through a pipe.
     *
     * @param resource $sink a writable stream: an fopen() handle, php://temp, php://stdout
     * @param list<\RealtimeRegister\Model\CountryFields|\RealtimeRegister\FieldText>|null $fields what each row holds besides the identifying fields
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\CountryFilter>>|null $filter
     * @param list<\RealtimeRegister\Model\CountryOrder|\RealtimeRegister\OrderText>|null $order
     * @param string|null $q generic search over all fields
     *
     * @throws ApiException on an error status; a TransportException when no answer came back,
     *     or the connection closed before the whole export did
     * @throws \RuntimeException when $sink refuses a write
     * @return int the number of bytes written
     */
    public function exportCountriesTo($sink, ?array $fields = null, ?array $filter = null, ?array $order = null, ?string $q = null): int
    {
        return $this->copyExport(
            'listCountries',
            $sink,
            $this->listCountriesRequest(filter: $filter, order: $order, fields: $fields, q: $q, export: true)
        );
    }

    /**
     * listCountries(), answered from the client's cache for 86400 seconds after the api
     * answered it once.
     *
     * The plain listCountries() never touches the cache. The cache is the one the client
     * was built with (`cache:`), a map in the client's memory by default; it holds the
     * answer as json, so a caller changing a returned model never changes what the next
     * call reads.
     *
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\CountryFilter>>|null $filter Filtering is used to select a subset of entities. The specific fields that support filtering differ
     * per listing. Specifying multiple filters on the same field is supported.
     *
     * Filter parameters are structured so that the key contains the field to filter and the operator
     * separated by a colon (":") and the value is the value to apply the operator to. The colon and
     * operator are optional and will default to the equal ("eq") operator, the allowed operator types
     * differ per field type.
     *
     * @param list<\RealtimeRegister\Model\CountryOrder|\RealtimeRegister\OrderText>|null $order The field to use for ordering, default differs per listing. When prefixed with a minus sign ("-") ordering will be descending. To order by multiple fields, pass them as a comma separated list ("order=-createdDate,domainName"); they are applied in the order they appear. For backwards compatibility the parameter may also be repeated ("order=-createdDate&order=domainName").
     * @param int|null $offset The offset to start at (the api's default: 0)
     * @param int|null $limit The number of entities to request, defaults to 10. A count only query can be done with a limit of 0. (the api's default: 10)
     * @param string|null $q Generic search over all fields
     * @param bool|null $total The default is to return a total count of all matched entities in the result, if this is not necessary it can be omitted with this flag. This will result in a speed improvement (the api's default: true)
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @return \RealtimeRegister\Model\CountriesList
     */
    public function listCountriesCached(
        ?array $filter = null,
        ?array $order = null,
        ?int $offset = null,
        ?int $limit = null,
        ?string $q = null,
        ?bool $total = null,
    ): \RealtimeRegister\Model\CountriesList {
        return $this->cached(
            \RealtimeRegister\Caching::cacheKey($this->config->getHost(), $this->config->getCustomer(), 'listCountries', $filter, $order, $offset, $limit, $q, $total),
            '\RealtimeRegister\Model\CountriesList',
            86400,
            fn () => $this->listCountries(filter: $filter, order: $order, offset: $offset, limit: $limit, q: $q, total: $total, )
        );
    }

    /**
     * The request of listCountries, every parameter of the operation included.
     *
     * @throws InvalidArgumentException
     */
    private function listCountriesRequest(
        ?array $filter = null,
        ?array $order = null,
        ?int $offset = null,
        ?int $limit = null,
        ?array $fields = null,
        ?string $q = null,
        ?bool $total = null,
        ?bool $export = null,
    ): Request {
        ObjectSerializer::refuseUnrecognized($filter, $order, $offset, $limit, $fields, $q, $total, $export);
        if ($offset !== null && $offset < 0) {
            throw new InvalidArgumentException('$offset of listCountries must be at least 0');
        }
        if ($limit !== null && $limit > 1000) {
            throw new InvalidArgumentException('$limit of listCountries must be at most 1000');
        }
        if ($limit !== null && $limit < 0) {
            throw new InvalidArgumentException('$limit of listCountries must be at least 0');
        }
        $resourcePath = '/countries';
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';

        // filter conditions: one query pair each, in the order given - a repeated key repeats
        $queryParams = \RealtimeRegister\Filter::addToQuery($queryParams, $filter, \RealtimeRegister\Model\CountryFilter::class);
        // the fields in the order given, comma separated: the form the api documents
        $queryParams = \RealtimeRegister\OrderText::addToQuery($queryParams, $order, \RealtimeRegister\Model\CountryOrder::class);
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $offset,
            'offset',
            false
        ));
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $limit,
            'limit',
            false
        ));
        $queryParams = \RealtimeRegister\FieldText::addToQuery($queryParams, $fields, \RealtimeRegister\Model\CountryFields::class);
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $q,
            'q',
            false
        ));
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $total,
            'total',
            false
        ));
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $export,
            'export',
            false
        ));

        $headers = [
            'Accept' => HeaderSelector::accept(['application/json', ]),
        ];
        $headers['Authorization'] = $this->config->authorization();
        $headers = array_merge(['User-Agent' => $this->config->getUserAgent()], $headerParams, $headers);

        $query = ObjectSerializer::buildQuery($queryParams);
        return new Request(
            'GET',
            $this->config->getHost() . $resourcePath . ($query ? "?{$query}" : ''),
            $headers,
            $httpBody
        );
    }

    /**
     * List validation categories
     *
     * Used to list and search validation categories.
     *
     * The request parameters are expected in the generic listing request format, available filter and order fields are
     * listed below.
     *
     * | Name | Type   | Sortable |
     * | ---- | ------ | -------- |
     * | name | String | ✓        |
     *
     *
     * `$filter` takes the conditions the field handles of
     * \RealtimeRegister\Model\ValidationCategoryFilter make, each sent as one query parameter in the order
     * given, and `$order` the values of \RealtimeRegister\Model\ValidationCategoryOrder.
     *
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\ValidationCategoryFilter>>|null $filter Filtering is used to select a subset of entities. The specific fields that support filtering differ
     * per listing. Specifying multiple filters on the same field is supported.
     *
     * Filter parameters are structured so that the key contains the field to filter and the operator
     * separated by a colon (":") and the value is the value to apply the operator to. The colon and
     * operator are optional and will default to the equal ("eq") operator, the allowed operator types
     * differ per field type.
     *
     * @param list<\RealtimeRegister\Model\ValidationCategoryOrder|\RealtimeRegister\OrderText>|null $order The field to use for ordering, default differs per listing. When prefixed with a minus sign ("-") ordering will be descending. To order by multiple fields, pass them as a comma separated list ("order=-createdDate,domainName"); they are applied in the order they appear. For backwards compatibility the parameter may also be repeated ("order=-createdDate&order=domainName").
     * @param int|null $offset The offset to start at (the api's default: 0)
     * @param int|null $limit The number of entities to request, defaults to 10. A count only query can be done with a limit of 0. (the api's default: 10)
     * @param string|null $q Generic search over all fields
     * @param bool|null $total The default is to return a total count of all matched entities in the result, if this is not necessary it can be omitted with this flag. This will result in a speed improvement (the api's default: true)
     * @link https://realtimeregister.com/docs/api/contacts/listValidationCategories/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return \RealtimeRegister\Model\ValidationCategoriesList
     */
    public function listValidationCategories(
        ?array $filter = null,
        ?array $order = null,
        ?int $offset = null,
        ?int $limit = null,
        ?string $q = null,
        ?bool $total = null,
    ): \RealtimeRegister\Model\ValidationCategoriesList {
        $response = $this->send('listValidationCategories', $this->listValidationCategoriesRequest($filter, $order, $offset, $limit, null, $q, $total, null));
        return $response->getData();
    }

    /**
     * listValidationCategories(), with the status code and the response headers next to the decoded body.
     *
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\ValidationCategoryFilter>>|null $filter Filtering is used to select a subset of entities. The specific fields that support filtering differ
     * per listing. Specifying multiple filters on the same field is supported.
     *
     * Filter parameters are structured so that the key contains the field to filter and the operator
     * separated by a colon (":") and the value is the value to apply the operator to. The colon and
     * operator are optional and will default to the equal ("eq") operator, the allowed operator types
     * differ per field type.
     *
     * @param list<\RealtimeRegister\Model\ValidationCategoryOrder|\RealtimeRegister\OrderText>|null $order The field to use for ordering, default differs per listing. When prefixed with a minus sign ("-") ordering will be descending. To order by multiple fields, pass them as a comma separated list ("order=-createdDate,domainName"); they are applied in the order they appear. For backwards compatibility the parameter may also be repeated ("order=-createdDate&order=domainName").
     * @param int|null $offset The offset to start at (the api's default: 0)
     * @param int|null $limit The number of entities to request, defaults to 10. A count only query can be done with a limit of 0. (the api's default: 10)
     * @param string|null $q Generic search over all fields
     * @param bool|null $total The default is to return a total count of all matched entities in the result, if this is not necessary it can be omitted with this flag. This will result in a speed improvement (the api's default: true)
     * @link https://realtimeregister.com/docs/api/contacts/listValidationCategories/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return ApiResponse<\RealtimeRegister\Model\ValidationCategoriesList>
     */
    public function listValidationCategoriesWithHttpInfo(
        ?array $filter = null,
        ?array $order = null,
        ?int $offset = null,
        ?int $limit = null,
        ?string $q = null,
        ?bool $total = null,
    ): ApiResponse {
        return $this->send('listValidationCategories', $this->listValidationCategoriesRequest($filter, $order, $offset, $limit, null, $q, $total, null));
    }

    /**
     * listValidationCategories(), sent without waiting: the promise resolves to what listValidationCategories()
     * returns,
     * and rejects with the exception it throws.
     *
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\ValidationCategoryFilter>>|null $filter Filtering is used to select a subset of entities. The specific fields that support filtering differ
     * per listing. Specifying multiple filters on the same field is supported.
     *
     * Filter parameters are structured so that the key contains the field to filter and the operator
     * separated by a colon (":") and the value is the value to apply the operator to. The colon and
     * operator are optional and will default to the equal ("eq") operator, the allowed operator types
     * differ per field type.
     *
     * @param list<\RealtimeRegister\Model\ValidationCategoryOrder|\RealtimeRegister\OrderText>|null $order The field to use for ordering, default differs per listing. When prefixed with a minus sign ("-") ordering will be descending. To order by multiple fields, pass them as a comma separated list ("order=-createdDate,domainName"); they are applied in the order they appear. For backwards compatibility the parameter may also be repeated ("order=-createdDate&order=domainName").
     * @param int|null $offset The offset to start at (the api's default: 0)
     * @param int|null $limit The number of entities to request, defaults to 10. A count only query can be done with a limit of 0. (the api's default: 10)
     * @param string|null $q Generic search over all fields
     * @param bool|null $total The default is to return a total count of all matched entities in the result, if this is not necessary it can be omitted with this flag. This will result in a speed improvement (the api's default: true)
     * @link https://realtimeregister.com/docs/api/contacts/listValidationCategories/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function listValidationCategoriesAsync(
        ?array $filter = null,
        ?array $order = null,
        ?int $offset = null,
        ?int $limit = null,
        ?string $q = null,
        ?bool $total = null,
    ): PromiseInterface {
        return $this->sendAsync('listValidationCategories', $this->listValidationCategoriesRequest($filter, $order, $offset, $limit, null, $q, $total, null))
            ->then(static function (ApiResponse $response) {
                return $response->getData();
            });
    }

    /**
     * listValidationCategoriesWithHttpInfo(), sent without waiting: the promise resolves to the ApiResponse.
     *
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\ValidationCategoryFilter>>|null $filter Filtering is used to select a subset of entities. The specific fields that support filtering differ
     * per listing. Specifying multiple filters on the same field is supported.
     *
     * Filter parameters are structured so that the key contains the field to filter and the operator
     * separated by a colon (":") and the value is the value to apply the operator to. The colon and
     * operator are optional and will default to the equal ("eq") operator, the allowed operator types
     * differ per field type.
     *
     * @param list<\RealtimeRegister\Model\ValidationCategoryOrder|\RealtimeRegister\OrderText>|null $order The field to use for ordering, default differs per listing. When prefixed with a minus sign ("-") ordering will be descending. To order by multiple fields, pass them as a comma separated list ("order=-createdDate,domainName"); they are applied in the order they appear. For backwards compatibility the parameter may also be repeated ("order=-createdDate&order=domainName").
     * @param int|null $offset The offset to start at (the api's default: 0)
     * @param int|null $limit The number of entities to request, defaults to 10. A count only query can be done with a limit of 0. (the api's default: 10)
     * @param string|null $q Generic search over all fields
     * @param bool|null $total The default is to return a total count of all matched entities in the result, if this is not necessary it can be omitted with this flag. This will result in a speed improvement (the api's default: true)
     * @link https://realtimeregister.com/docs/api/contacts/listValidationCategories/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function listValidationCategoriesAsyncWithHttpInfo(
        ?array $filter = null,
        ?array $order = null,
        ?int $offset = null,
        ?int $limit = null,
        ?string $q = null,
        ?bool $total = null,
    ): PromiseInterface {
        return $this->sendAsync('listValidationCategories', $this->listValidationCategoriesRequest($filter, $order, $offset, $limit, null, $q, $total, null));
    }

    /**
     * listValidationCategories() with a `fields` selection. The answer holds the selected fields and the
     * ones the api always adds, so it reads as SparseValidationCategoriesList: \RealtimeRegister\Model\ValidationCategoriesList with every
     * property optional. listValidationCategories() answers the whole model, its required properties
     * non-null.
     *
     * @param non-empty-list<\RealtimeRegister\Model\ValidationCategoryFields|\RealtimeRegister\FieldText> $fields the fields to answer with
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\ValidationCategoryFilter>>|null $filter Filtering is used to select a subset of entities. The specific fields that support filtering differ
     * per listing. Specifying multiple filters on the same field is supported.
     *
     * Filter parameters are structured so that the key contains the field to filter and the operator
     * separated by a colon (":") and the value is the value to apply the operator to. The colon and
     * operator are optional and will default to the equal ("eq") operator, the allowed operator types
     * differ per field type.
     *
     * @param list<\RealtimeRegister\Model\ValidationCategoryOrder|\RealtimeRegister\OrderText>|null $order The field to use for ordering, default differs per listing. When prefixed with a minus sign ("-") ordering will be descending. To order by multiple fields, pass them as a comma separated list ("order=-createdDate,domainName"); they are applied in the order they appear. For backwards compatibility the parameter may also be repeated ("order=-createdDate&order=domainName").
     * @param int|null $offset The offset to start at (the api's default: 0)
     * @param int|null $limit The number of entities to request, defaults to 10. A count only query can be done with a limit of 0. (the api's default: 10)
     * @param string|null $q Generic search over all fields
     * @param bool|null $total The default is to return a total count of all matched entities in the result, if this is not necessary it can be omitted with this flag. This will result in a speed improvement (the api's default: true)
     * @link https://realtimeregister.com/docs/api/contacts/listValidationCategories/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when $fields selects nothing
     */
    public function listValidationCategoriesSparse(
        array $fields,
        ?array $filter = null,
        ?array $order = null,
        ?int $offset = null,
        ?int $limit = null,
        ?string $q = null,
        ?bool $total = null,
    ): \RealtimeRegister\Model\SparseValidationCategoriesList {
        return $this->listValidationCategoriesSparseWithHttpInfo(filter: $filter, order: $order, offset: $offset, limit: $limit, fields: $fields, q: $q, total: $total, )->getData();
    }

    /**
     * listValidationCategoriesSparse(), with the status code and the response headers.
     *
     * @param non-empty-list<\RealtimeRegister\Model\ValidationCategoryFields|\RealtimeRegister\FieldText> $fields the fields to answer with
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\ValidationCategoryFilter>>|null $filter Filtering is used to select a subset of entities. The specific fields that support filtering differ
     * per listing. Specifying multiple filters on the same field is supported.
     *
     * Filter parameters are structured so that the key contains the field to filter and the operator
     * separated by a colon (":") and the value is the value to apply the operator to. The colon and
     * operator are optional and will default to the equal ("eq") operator, the allowed operator types
     * differ per field type.
     *
     * @param list<\RealtimeRegister\Model\ValidationCategoryOrder|\RealtimeRegister\OrderText>|null $order The field to use for ordering, default differs per listing. When prefixed with a minus sign ("-") ordering will be descending. To order by multiple fields, pass them as a comma separated list ("order=-createdDate,domainName"); they are applied in the order they appear. For backwards compatibility the parameter may also be repeated ("order=-createdDate&order=domainName").
     * @param int|null $offset The offset to start at (the api's default: 0)
     * @param int|null $limit The number of entities to request, defaults to 10. A count only query can be done with a limit of 0. (the api's default: 10)
     * @param string|null $q Generic search over all fields
     * @param bool|null $total The default is to return a total count of all matched entities in the result, if this is not necessary it can be omitted with this flag. This will result in a speed improvement (the api's default: true)
     * @link https://realtimeregister.com/docs/api/contacts/listValidationCategories/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when $fields selects nothing
     * @return ApiResponse<\RealtimeRegister\Model\SparseValidationCategoriesList>
     */
    public function listValidationCategoriesSparseWithHttpInfo(
        array $fields,
        ?array $filter = null,
        ?array $order = null,
        ?int $offset = null,
        ?int $limit = null,
        ?string $q = null,
        ?bool $total = null,
    ): ApiResponse {
        if ($fields === []) {
            throw new InvalidArgumentException('listValidationCategoriesSparse requires a fields selection; listValidationCategories answers the whole model');
        }
        return $this->send('listValidationCategories', $this->listValidationCategoriesRequest($filter, $order, $offset, $limit, $fields, $q, $total, null), '\RealtimeRegister\Model\SparseValidationCategoriesList');
    }

    /**
     * How many records listValidationCategories() matches, without reading any: `$filter` and `$q`
     * select them as they do on the listing. It asks with `limit=0`, which the api answers
     * with the count alone.
     *
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\ValidationCategoryFilter>>|null $filter
     * @param string|null $q generic search over all fields
     *
     * @throws ApiException on an error status, or an answer that holds no total
     */
    public function countValidationCategories(?array $filter = null, ?string $q = null): int
    {
        $listing = $this->listValidationCategories(filter: $filter, q: $q, limit: 0);
        $total = $listing->getPagination()->getTotal();
        if ($total === null) {
            throw new ApiException("listValidationCategories: the api's answer to a count holds no total");
        }
        return $total;
    }

    /**
     * Every page of listValidationCategories(), fetched one at a time as the loop asks for the next.
     * `$offset` is where the walk starts and `$limit` the page size; the other arguments are
     * listValidationCategories()'s. The walk ends on a short or empty page, or at the total.
     *
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\ValidationCategoryFilter>>|null $filter Filtering is used to select a subset of entities. The specific fields that support filtering differ
     * per listing. Specifying multiple filters on the same field is supported.
     *
     * Filter parameters are structured so that the key contains the field to filter and the operator
     * separated by a colon (":") and the value is the value to apply the operator to. The colon and
     * operator are optional and will default to the equal ("eq") operator, the allowed operator types
     * differ per field type.
     *
     * @param list<\RealtimeRegister\Model\ValidationCategoryOrder|\RealtimeRegister\OrderText>|null $order The field to use for ordering, default differs per listing. When prefixed with a minus sign ("-") ordering will be descending. To order by multiple fields, pass them as a comma separated list ("order=-createdDate,domainName"); they are applied in the order they appear. For backwards compatibility the parameter may also be repeated ("order=-createdDate&order=domainName").
     * @param int|null $offset The offset to start at (the api's default: 0)
     * @param int|null $limit The number of entities to request, defaults to 10. A count only query can be done with a limit of 0. (the api's default: 10)
     * @param string|null $q Generic search over all fields
     * @param bool|null $total The default is to return a total count of all matched entities in the result, if this is not necessary it can be omitted with this flag. This will result in a speed improvement (the api's default: true)
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @return \Generator<int, \RealtimeRegister\Page<\RealtimeRegister\Model\ValidationCategory>>
     */
    public function listValidationCategoriesPages(
        ?array $filter = null,
        ?array $order = null,
        ?int $offset = null,
        ?int $limit = null,
        ?string $q = null,
        ?bool $total = null,
    ): \Generator {
        $arguments = ['filter' => $filter, 'order' => $order, 'offset' => $offset, 'limit' => $limit, 'q' => $q, 'total' => $total, ];
        yield from \RealtimeRegister\Pagination::paginate(fn (array $parameters) => $this->listValidationCategories(...$parameters), $arguments);
    }

    /**
     * Every ValidationCategory of every page of listValidationCategories(), one at a time: the pages of
     * listValidationCategoriesPages(), flattened.
     *
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\ValidationCategoryFilter>>|null $filter Filtering is used to select a subset of entities. The specific fields that support filtering differ
     * per listing. Specifying multiple filters on the same field is supported.
     *
     * Filter parameters are structured so that the key contains the field to filter and the operator
     * separated by a colon (":") and the value is the value to apply the operator to. The colon and
     * operator are optional and will default to the equal ("eq") operator, the allowed operator types
     * differ per field type.
     *
     * @param list<\RealtimeRegister\Model\ValidationCategoryOrder|\RealtimeRegister\OrderText>|null $order The field to use for ordering, default differs per listing. When prefixed with a minus sign ("-") ordering will be descending. To order by multiple fields, pass them as a comma separated list ("order=-createdDate,domainName"); they are applied in the order they appear. For backwards compatibility the parameter may also be repeated ("order=-createdDate&order=domainName").
     * @param int|null $offset The offset to start at (the api's default: 0)
     * @param int|null $limit The number of entities to request, defaults to 10. A count only query can be done with a limit of 0. (the api's default: 10)
     * @param string|null $q Generic search over all fields
     * @param bool|null $total The default is to return a total count of all matched entities in the result, if this is not necessary it can be omitted with this flag. This will result in a speed improvement (the api's default: true)
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @return \Generator<int, \RealtimeRegister\Model\ValidationCategory>
     */
    public function listValidationCategoriesAll(
        ?array $filter = null,
        ?array $order = null,
        ?int $offset = null,
        ?int $limit = null,
        ?string $q = null,
        ?bool $total = null,
    ): \Generator {
        foreach ($this->listValidationCategoriesPages(filter: $filter, order: $order, offset: $offset, limit: $limit, q: $q, total: $total, ) as $page) {
            // yielded one by one, so the keys run on across pages: iterator_to_array() keeps them all
            foreach ($page as $entity) {
                yield $entity;
            }
        }
    }

    /**
     * Every record listValidationCategories() matches, in one request, its rows read off the response
     * one at a time as the loop asks for them - the body is never held whole. A row holds the
     * identifying fields and the ones `$fields` selects, so it is a SparseValidationCategory.
     *
     * The api answers an export as one snapshot, where walking the pages can see a record
     * twice or miss one that moved while it walked.
     *
     * @param non-empty-list<\RealtimeRegister\Model\ValidationCategoryFields|\RealtimeRegister\FieldText> $fields the fields each row holds
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\ValidationCategoryFilter>>|null $filter
     * @param list<\RealtimeRegister\Model\ValidationCategoryOrder|\RealtimeRegister\OrderText>|null $order
     * @param string|null $q generic search over all fields
     *
     * @throws ApiException on an error status, or an answer that ends before the export does
     *     or holds a row that is not json; a TransportException when no answer came back, or
     *     the connection closed before the whole export did
     * @throws InvalidArgumentException when $fields selects nothing
     * @return \Generator<int, \RealtimeRegister\Model\SparseValidationCategory>
     */
    public function exportValidationCategories(array $fields, ?array $filter = null, ?array $order = null, ?string $q = null): \Generator
    {
        if ($fields === []) {
            throw new InvalidArgumentException('exportValidationCategories requires a fields selection');
        }
        yield from $this->streamExport(
            'listValidationCategories',
            $this->listValidationCategoriesRequest(filter: $filter, order: $order, fields: $fields, q: $q, export: true),
            '\RealtimeRegister\Model\SparseValidationCategory'
        );
    }

    /**
     * Every record listValidationCategories() matches, in one request, written to `$sink` as it arrives:
     * no model, nothing held whole, the bytes exactly what the api sent. For putting an export
     * on disk or through a pipe.
     *
     * @param resource $sink a writable stream: an fopen() handle, php://temp, php://stdout
     * @param list<\RealtimeRegister\Model\ValidationCategoryFields|\RealtimeRegister\FieldText>|null $fields what each row holds besides the identifying fields
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\ValidationCategoryFilter>>|null $filter
     * @param list<\RealtimeRegister\Model\ValidationCategoryOrder|\RealtimeRegister\OrderText>|null $order
     * @param string|null $q generic search over all fields
     *
     * @throws ApiException on an error status; a TransportException when no answer came back,
     *     or the connection closed before the whole export did
     * @throws \RuntimeException when $sink refuses a write
     * @return int the number of bytes written
     */
    public function exportValidationCategoriesTo($sink, ?array $fields = null, ?array $filter = null, ?array $order = null, ?string $q = null): int
    {
        return $this->copyExport(
            'listValidationCategories',
            $sink,
            $this->listValidationCategoriesRequest(filter: $filter, order: $order, fields: $fields, q: $q, export: true)
        );
    }

    /**
     * listValidationCategories(), answered from the client's cache for 86400 seconds after the api
     * answered it once.
     *
     * The plain listValidationCategories() never touches the cache. The cache is the one the client
     * was built with (`cache:`), a map in the client's memory by default; it holds the
     * answer as json, so a caller changing a returned model never changes what the next
     * call reads.
     *
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\ValidationCategoryFilter>>|null $filter Filtering is used to select a subset of entities. The specific fields that support filtering differ
     * per listing. Specifying multiple filters on the same field is supported.
     *
     * Filter parameters are structured so that the key contains the field to filter and the operator
     * separated by a colon (":") and the value is the value to apply the operator to. The colon and
     * operator are optional and will default to the equal ("eq") operator, the allowed operator types
     * differ per field type.
     *
     * @param list<\RealtimeRegister\Model\ValidationCategoryOrder|\RealtimeRegister\OrderText>|null $order The field to use for ordering, default differs per listing. When prefixed with a minus sign ("-") ordering will be descending. To order by multiple fields, pass them as a comma separated list ("order=-createdDate,domainName"); they are applied in the order they appear. For backwards compatibility the parameter may also be repeated ("order=-createdDate&order=domainName").
     * @param int|null $offset The offset to start at (the api's default: 0)
     * @param int|null $limit The number of entities to request, defaults to 10. A count only query can be done with a limit of 0. (the api's default: 10)
     * @param string|null $q Generic search over all fields
     * @param bool|null $total The default is to return a total count of all matched entities in the result, if this is not necessary it can be omitted with this flag. This will result in a speed improvement (the api's default: true)
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @return \RealtimeRegister\Model\ValidationCategoriesList
     */
    public function listValidationCategoriesCached(
        ?array $filter = null,
        ?array $order = null,
        ?int $offset = null,
        ?int $limit = null,
        ?string $q = null,
        ?bool $total = null,
    ): \RealtimeRegister\Model\ValidationCategoriesList {
        return $this->cached(
            \RealtimeRegister\Caching::cacheKey($this->config->getHost(), $this->config->getCustomer(), 'listValidationCategories', $filter, $order, $offset, $limit, $q, $total),
            '\RealtimeRegister\Model\ValidationCategoriesList',
            86400,
            fn () => $this->listValidationCategories(filter: $filter, order: $order, offset: $offset, limit: $limit, q: $q, total: $total, )
        );
    }

    /**
     * The request of listValidationCategories, every parameter of the operation included.
     *
     * @throws InvalidArgumentException
     */
    private function listValidationCategoriesRequest(
        ?array $filter = null,
        ?array $order = null,
        ?int $offset = null,
        ?int $limit = null,
        ?array $fields = null,
        ?string $q = null,
        ?bool $total = null,
        ?bool $export = null,
    ): Request {
        ObjectSerializer::refuseUnrecognized($filter, $order, $offset, $limit, $fields, $q, $total, $export);
        if ($offset !== null && $offset < 0) {
            throw new InvalidArgumentException('$offset of listValidationCategories must be at least 0');
        }
        if ($limit !== null && $limit > 250) {
            throw new InvalidArgumentException('$limit of listValidationCategories must be at most 250');
        }
        if ($limit !== null && $limit < 0) {
            throw new InvalidArgumentException('$limit of listValidationCategories must be at least 0');
        }
        $resourcePath = '/validation/categories';
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';

        // filter conditions: one query pair each, in the order given - a repeated key repeats
        $queryParams = \RealtimeRegister\Filter::addToQuery($queryParams, $filter, \RealtimeRegister\Model\ValidationCategoryFilter::class);
        // the fields in the order given, comma separated: the form the api documents
        $queryParams = \RealtimeRegister\OrderText::addToQuery($queryParams, $order, \RealtimeRegister\Model\ValidationCategoryOrder::class);
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $offset,
            'offset',
            false
        ));
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $limit,
            'limit',
            false
        ));
        $queryParams = \RealtimeRegister\FieldText::addToQuery($queryParams, $fields, \RealtimeRegister\Model\ValidationCategoryFields::class);
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $q,
            'q',
            false
        ));
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $total,
            'total',
            false
        ));
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $export,
            'export',
            false
        ));

        $headers = [
            'Accept' => HeaderSelector::accept(['application/json', ]),
        ];
        $headers['Authorization'] = $this->config->authorization();
        $headers = array_merge(['User-Agent' => $this->config->getUserAgent()], $headerParams, $headers);

        $query = ObjectSerializer::buildQuery($queryParams);
        return new Request(
            'GET',
            $this->config->getHost() . $resourcePath . ($query ? "?{$query}" : ''),
            $headers,
            $httpBody
        );
    }

    /**
     * Split Contact
     *
     * Used to split a contact in two separate contacts. Main purpose is to enable updates to a contact when a registry
     * does not allow a specific update without having to update all domains using the contact. In this case the "split"
     * can be used to separate the prohibiting registries to a new contact, enabling the existing contact to be updated.
     *
     * The new contact will have the same contact details and validations are copied. Additional properties will be moved
     * to the new contact for the selected registries, others will stay at the old contact.
     *
     * All domains from the selected registries, using the old contact, will be updated to use the new contact. No actual
     * change is made at the registry.
     *
     * This method can also be used to duplicate a contact while retaining its validations.
     *
     *
     * Starts a process, so the result comes back in a ProcessResponse.
     * getResult() is the decoded body - always null, this command has none.
     * getProcessId() is the `X-Process-Id` that ties the api's notifications and
     * GET /processes/{id} to this call, null when the answer carried none. isAsync() is
     * true when the api answered 202: it accepted the command and a notification follows.
     *
     * @param string $handle The contact handle
     * @param \RealtimeRegister\Model\SplitContactCommand $command
     * @link https://realtimeregister.com/docs/api/contacts/splitContact/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return \RealtimeRegister\ProcessResponse<null>
     */
    public function splitContact(
        string $handle,
        \RealtimeRegister\Model\SplitContactCommand $command,
    ): \RealtimeRegister\ProcessResponse {
        $response = $this->send('splitContact', $this->splitContactRequest($handle, $command));
        // the status and the X-Process-Id say whether and which process runs on: a bare
        // body would drop both, so the plain call keeps them next to it
        return \RealtimeRegister\ProcessResponse::fromResponse($response);
    }

    /**
     * splitContact(), with the status code and the response headers next to the decoded body.
     *
     * @param string $handle The contact handle
     * @param \RealtimeRegister\Model\SplitContactCommand $command
     * @link https://realtimeregister.com/docs/api/contacts/splitContact/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return ApiResponse<null>
     */
    public function splitContactWithHttpInfo(
        string $handle,
        \RealtimeRegister\Model\SplitContactCommand $command,
    ): ApiResponse {
        return $this->send('splitContact', $this->splitContactRequest($handle, $command));
    }

    /**
     * splitContact(), sent without waiting: the promise resolves to what splitContact()
     * returns - its isAsync() is the api's 202, not how this method was called,
     * and rejects with the exception it throws.
     *
     * @param string $handle The contact handle
     * @param \RealtimeRegister\Model\SplitContactCommand $command
     * @link https://realtimeregister.com/docs/api/contacts/splitContact/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function splitContactAsync(
        string $handle,
        \RealtimeRegister\Model\SplitContactCommand $command,
    ): PromiseInterface {
        return $this->sendAsync('splitContact', $this->splitContactRequest($handle, $command))
            ->then(static function (ApiResponse $response) {
                return \RealtimeRegister\ProcessResponse::fromResponse($response);
            });
    }

    /**
     * splitContactWithHttpInfo(), sent without waiting: the promise resolves to the ApiResponse.
     *
     * @param string $handle The contact handle
     * @param \RealtimeRegister\Model\SplitContactCommand $command
     * @link https://realtimeregister.com/docs/api/contacts/splitContact/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function splitContactAsyncWithHttpInfo(
        string $handle,
        \RealtimeRegister\Model\SplitContactCommand $command,
    ): PromiseInterface {
        return $this->sendAsync('splitContact', $this->splitContactRequest($handle, $command));
    }

    /**
     * The request of splitContact, every parameter of the operation included.
     *
     * @throws InvalidArgumentException
     */
    private function splitContactRequest(
        string $handle,
        \RealtimeRegister\Model\SplitContactCommand $command,
    ): Request {
        ObjectSerializer::refuseUnrecognized($handle, $command);
        if (strlen($handle) > 40) {
            throw new InvalidArgumentException('$handle of splitContact is longer than 40 characters');
        }
        if (strlen($handle) < 3) {
            throw new InvalidArgumentException('$handle of splitContact is shorter than 3 characters');
        }
        $resourcePath = '/customers/{customer}/contacts/{handle}/split';
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';

        // the customer is the client's, not an argument: the `{customer}` segment is filled
        // in here, encoded as every path segment is
        $resourcePath = str_replace(
            '{' . 'customer' . '}',
            ObjectSerializer::toPathValue($this->config->requireCustomer(), 'customer'),
            $resourcePath
        );
        $resourcePath = str_replace(
            '{handle}',
            ObjectSerializer::toPathValue($handle, 'handle'),
            $resourcePath
        );

        $headers = [
            'Accept' => HeaderSelector::accept(['application/json', ]),
            'Content-Type' => 'application/json',
        ];
        try {
            $httpBody = json_encode(ObjectSerializer::sanitizeForSerialization($command, '\RealtimeRegister\Model\SplitContactCommand'), JSON_THROW_ON_ERROR);
        } catch (\JsonException $e) {
            throw new InvalidArgumentException('splitContact: the command cannot be written as json: ' . $e->getMessage(), 0, $e);
        }
        $headers['Authorization'] = $this->config->authorization();
        $headers = array_merge(['User-Agent' => $this->config->getUserAgent()], $headerParams, $headers);

        $query = ObjectSerializer::buildQuery($queryParams);
        return new Request(
            'POST',
            $this->config->getHost() . $resourcePath . ($query ? "?{$query}" : ''),
            $headers,
            $httpBody
        );
    }

    /**
     * Update Contact
     *
     * Used to update a contact. Only specified fields are updated, to remove an optional field specify it as empty.
     *
     * Starts a process, so the result comes back in a ProcessResponse.
     * getResult() is the decoded body - always null, this command has none.
     * getProcessId() is the `X-Process-Id` that ties the api's notifications and
     * GET /processes/{id} to this call, null when the answer carried none. isAsync() is
     * true when the api answered 202: it accepted the command and a notification follows.
     *
     * @param string $handle The contact handle
     * @param \RealtimeRegister\Model\UpdateContactCommand $command
     * @link https://realtimeregister.com/docs/api/contacts/updateContact/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return \RealtimeRegister\ProcessResponse<null>
     */
    public function updateContact(
        string $handle,
        \RealtimeRegister\Model\UpdateContactCommand $command,
    ): \RealtimeRegister\ProcessResponse {
        $response = $this->send('updateContact', $this->updateContactRequest($handle, $command));
        // the status and the X-Process-Id say whether and which process runs on: a bare
        // body would drop both, so the plain call keeps them next to it
        return \RealtimeRegister\ProcessResponse::fromResponse($response);
    }

    /**
     * updateContact(), with the status code and the response headers next to the decoded body.
     *
     * @param string $handle The contact handle
     * @param \RealtimeRegister\Model\UpdateContactCommand $command
     * @link https://realtimeregister.com/docs/api/contacts/updateContact/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return ApiResponse<null>
     */
    public function updateContactWithHttpInfo(
        string $handle,
        \RealtimeRegister\Model\UpdateContactCommand $command,
    ): ApiResponse {
        return $this->send('updateContact', $this->updateContactRequest($handle, $command));
    }

    /**
     * updateContact(), sent without waiting: the promise resolves to what updateContact()
     * returns - its isAsync() is the api's 202, not how this method was called,
     * and rejects with the exception it throws.
     *
     * @param string $handle The contact handle
     * @param \RealtimeRegister\Model\UpdateContactCommand $command
     * @link https://realtimeregister.com/docs/api/contacts/updateContact/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function updateContactAsync(
        string $handle,
        \RealtimeRegister\Model\UpdateContactCommand $command,
    ): PromiseInterface {
        return $this->sendAsync('updateContact', $this->updateContactRequest($handle, $command))
            ->then(static function (ApiResponse $response) {
                return \RealtimeRegister\ProcessResponse::fromResponse($response);
            });
    }

    /**
     * updateContactWithHttpInfo(), sent without waiting: the promise resolves to the ApiResponse.
     *
     * @param string $handle The contact handle
     * @param \RealtimeRegister\Model\UpdateContactCommand $command
     * @link https://realtimeregister.com/docs/api/contacts/updateContact/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function updateContactAsyncWithHttpInfo(
        string $handle,
        \RealtimeRegister\Model\UpdateContactCommand $command,
    ): PromiseInterface {
        return $this->sendAsync('updateContact', $this->updateContactRequest($handle, $command));
    }

    /**
     * The request of updateContact, every parameter of the operation included.
     *
     * @throws InvalidArgumentException
     */
    private function updateContactRequest(
        string $handle,
        \RealtimeRegister\Model\UpdateContactCommand $command,
    ): Request {
        ObjectSerializer::refuseUnrecognized($handle, $command);
        if (strlen($handle) > 40) {
            throw new InvalidArgumentException('$handle of updateContact is longer than 40 characters');
        }
        if (strlen($handle) < 3) {
            throw new InvalidArgumentException('$handle of updateContact is shorter than 3 characters');
        }
        $resourcePath = '/customers/{customer}/contacts/{handle}/update';
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';

        // the customer is the client's, not an argument: the `{customer}` segment is filled
        // in here, encoded as every path segment is
        $resourcePath = str_replace(
            '{' . 'customer' . '}',
            ObjectSerializer::toPathValue($this->config->requireCustomer(), 'customer'),
            $resourcePath
        );
        $resourcePath = str_replace(
            '{handle}',
            ObjectSerializer::toPathValue($handle, 'handle'),
            $resourcePath
        );

        $headers = [
            'Accept' => HeaderSelector::accept(['application/json', ]),
            'Content-Type' => 'application/json',
        ];
        try {
            $httpBody = json_encode(ObjectSerializer::sanitizeForSerialization($command, '\RealtimeRegister\Model\UpdateContactCommand'), JSON_THROW_ON_ERROR);
        } catch (\JsonException $e) {
            throw new InvalidArgumentException('updateContact: the command cannot be written as json: ' . $e->getMessage(), 0, $e);
        }
        $headers['Authorization'] = $this->config->authorization();
        $headers = array_merge(['User-Agent' => $this->config->getUserAgent()], $headerParams, $headers);

        $query = ObjectSerializer::buildQuery($queryParams);
        return new Request(
            'POST',
            $this->config->getHost() . $resourcePath . ($query ? "?{$query}" : ''),
            $headers,
            $httpBody
        );
    }

    /**
     * Update contact registry properties
     *
     * Used to update contact registry properties, available properties can be dynamically listed using the
     * [tld info](/docs/api/providers/infoTld/) call. Also an overview is provided on the
     * [properties overview](https://dm.realtimeregister.com/app/support/metadata#tab-contactProperties) page.
     *
     *
     * Starts a process, so the result comes back in a ProcessResponse.
     * getResult() is the decoded body - always null, this command has none.
     * getProcessId() is the `X-Process-Id` that ties the api's notifications and
     * GET /processes/{id} to this call, null when the answer carried none. isAsync() is
     * true when the api answered 202: it accepted the command and a notification follows.
     *
     * @param string $handle The contact handle
     * @param string $registry The name of the registry
     * @param \RealtimeRegister\Model\UpdateContactRegistryPropertiesCommand $command
     * @link https://realtimeregister.com/docs/api/contacts/updateContactRegistryProperties/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return \RealtimeRegister\ProcessResponse<null>
     */
    public function updateContactRegistryProperties(
        string $handle,
        string $registry,
        \RealtimeRegister\Model\UpdateContactRegistryPropertiesCommand $command,
    ): \RealtimeRegister\ProcessResponse {
        $response = $this->send('updateContactRegistryProperties', $this->updateContactRegistryPropertiesRequest($handle, $registry, $command));
        // the status and the X-Process-Id say whether and which process runs on: a bare
        // body would drop both, so the plain call keeps them next to it
        return \RealtimeRegister\ProcessResponse::fromResponse($response);
    }

    /**
     * updateContactRegistryProperties(), with the status code and the response headers next to the decoded body.
     *
     * @param string $handle The contact handle
     * @param string $registry The name of the registry
     * @param \RealtimeRegister\Model\UpdateContactRegistryPropertiesCommand $command
     * @link https://realtimeregister.com/docs/api/contacts/updateContactRegistryProperties/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return ApiResponse<null>
     */
    public function updateContactRegistryPropertiesWithHttpInfo(
        string $handle,
        string $registry,
        \RealtimeRegister\Model\UpdateContactRegistryPropertiesCommand $command,
    ): ApiResponse {
        return $this->send('updateContactRegistryProperties', $this->updateContactRegistryPropertiesRequest($handle, $registry, $command));
    }

    /**
     * updateContactRegistryProperties(), sent without waiting: the promise resolves to what updateContactRegistryProperties()
     * returns - its isAsync() is the api's 202, not how this method was called,
     * and rejects with the exception it throws.
     *
     * @param string $handle The contact handle
     * @param string $registry The name of the registry
     * @param \RealtimeRegister\Model\UpdateContactRegistryPropertiesCommand $command
     * @link https://realtimeregister.com/docs/api/contacts/updateContactRegistryProperties/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function updateContactRegistryPropertiesAsync(
        string $handle,
        string $registry,
        \RealtimeRegister\Model\UpdateContactRegistryPropertiesCommand $command,
    ): PromiseInterface {
        return $this->sendAsync('updateContactRegistryProperties', $this->updateContactRegistryPropertiesRequest($handle, $registry, $command))
            ->then(static function (ApiResponse $response) {
                return \RealtimeRegister\ProcessResponse::fromResponse($response);
            });
    }

    /**
     * updateContactRegistryPropertiesWithHttpInfo(), sent without waiting: the promise resolves to the ApiResponse.
     *
     * @param string $handle The contact handle
     * @param string $registry The name of the registry
     * @param \RealtimeRegister\Model\UpdateContactRegistryPropertiesCommand $command
     * @link https://realtimeregister.com/docs/api/contacts/updateContactRegistryProperties/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function updateContactRegistryPropertiesAsyncWithHttpInfo(
        string $handle,
        string $registry,
        \RealtimeRegister\Model\UpdateContactRegistryPropertiesCommand $command,
    ): PromiseInterface {
        return $this->sendAsync('updateContactRegistryProperties', $this->updateContactRegistryPropertiesRequest($handle, $registry, $command));
    }

    /**
     * The request of updateContactRegistryProperties, every parameter of the operation included.
     *
     * @throws InvalidArgumentException
     */
    private function updateContactRegistryPropertiesRequest(
        string $handle,
        string $registry,
        \RealtimeRegister\Model\UpdateContactRegistryPropertiesCommand $command,
    ): Request {
        ObjectSerializer::refuseUnrecognized($handle, $registry, $command);
        if (strlen($handle) > 40) {
            throw new InvalidArgumentException('$handle of updateContactRegistryProperties is longer than 40 characters');
        }
        if (strlen($handle) < 3) {
            throw new InvalidArgumentException('$handle of updateContactRegistryProperties is shorter than 3 characters');
        }
        $resourcePath = '/customers/{customer}/contacts/{handle}/{registry}/update';
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';

        // the customer is the client's, not an argument: the `{customer}` segment is filled
        // in here, encoded as every path segment is
        $resourcePath = str_replace(
            '{' . 'customer' . '}',
            ObjectSerializer::toPathValue($this->config->requireCustomer(), 'customer'),
            $resourcePath
        );
        $resourcePath = str_replace(
            '{handle}',
            ObjectSerializer::toPathValue($handle, 'handle'),
            $resourcePath
        );
        $resourcePath = str_replace(
            '{registry}',
            ObjectSerializer::toPathValue($registry, 'registry'),
            $resourcePath
        );

        $headers = [
            'Accept' => HeaderSelector::accept(['application/json', ]),
            'Content-Type' => 'application/json',
        ];
        try {
            $httpBody = json_encode(ObjectSerializer::sanitizeForSerialization($command, '\RealtimeRegister\Model\UpdateContactRegistryPropertiesCommand'), JSON_THROW_ON_ERROR);
        } catch (\JsonException $e) {
            throw new InvalidArgumentException('updateContactRegistryProperties: the command cannot be written as json: ' . $e->getMessage(), 0, $e);
        }
        $headers['Authorization'] = $this->config->authorization();
        $headers = array_merge(['User-Agent' => $this->config->getUserAgent()], $headerParams, $headers);

        $query = ObjectSerializer::buildQuery($queryParams);
        return new Request(
            'POST',
            $this->config->getHost() . $resourcePath . ($query ? "?{$query}" : ''),
            $headers,
            $httpBody
        );
    }

    /**
     * Validate contact
     *
     * Used to start preemptive validation of a contact or send a reminder for an active contact validation.
     *
     * Starts a process, so the result comes back in a ProcessResponse.
     * getResult() is the decoded body - always null, this command has none.
     * getProcessId() is the `X-Process-Id` that ties the api's notifications and
     * GET /processes/{id} to this call, null when the answer carried none. isAsync() is
     * true when the api answered 202: it accepted the command and a notification follows.
     *
     * @param string $handle The contact handle
     * @param \RealtimeRegister\Model\ValidateContactCommand $command
     * @link https://realtimeregister.com/docs/api/contacts/validateContact/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return \RealtimeRegister\ProcessResponse<null>
     */
    public function validateContact(
        string $handle,
        \RealtimeRegister\Model\ValidateContactCommand $command,
    ): \RealtimeRegister\ProcessResponse {
        $response = $this->send('validateContact', $this->validateContactRequest($handle, $command));
        // the status and the X-Process-Id say whether and which process runs on: a bare
        // body would drop both, so the plain call keeps them next to it
        return \RealtimeRegister\ProcessResponse::fromResponse($response);
    }

    /**
     * validateContact(), with the status code and the response headers next to the decoded body.
     *
     * @param string $handle The contact handle
     * @param \RealtimeRegister\Model\ValidateContactCommand $command
     * @link https://realtimeregister.com/docs/api/contacts/validateContact/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return ApiResponse<null>
     */
    public function validateContactWithHttpInfo(
        string $handle,
        \RealtimeRegister\Model\ValidateContactCommand $command,
    ): ApiResponse {
        return $this->send('validateContact', $this->validateContactRequest($handle, $command));
    }

    /**
     * validateContact(), sent without waiting: the promise resolves to what validateContact()
     * returns - its isAsync() is the api's 202, not how this method was called,
     * and rejects with the exception it throws.
     *
     * @param string $handle The contact handle
     * @param \RealtimeRegister\Model\ValidateContactCommand $command
     * @link https://realtimeregister.com/docs/api/contacts/validateContact/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function validateContactAsync(
        string $handle,
        \RealtimeRegister\Model\ValidateContactCommand $command,
    ): PromiseInterface {
        return $this->sendAsync('validateContact', $this->validateContactRequest($handle, $command))
            ->then(static function (ApiResponse $response) {
                return \RealtimeRegister\ProcessResponse::fromResponse($response);
            });
    }

    /**
     * validateContactWithHttpInfo(), sent without waiting: the promise resolves to the ApiResponse.
     *
     * @param string $handle The contact handle
     * @param \RealtimeRegister\Model\ValidateContactCommand $command
     * @link https://realtimeregister.com/docs/api/contacts/validateContact/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function validateContactAsyncWithHttpInfo(
        string $handle,
        \RealtimeRegister\Model\ValidateContactCommand $command,
    ): PromiseInterface {
        return $this->sendAsync('validateContact', $this->validateContactRequest($handle, $command));
    }

    /**
     * The request of validateContact, every parameter of the operation included.
     *
     * @throws InvalidArgumentException
     */
    private function validateContactRequest(
        string $handle,
        \RealtimeRegister\Model\ValidateContactCommand $command,
    ): Request {
        ObjectSerializer::refuseUnrecognized($handle, $command);
        if (strlen($handle) > 40) {
            throw new InvalidArgumentException('$handle of validateContact is longer than 40 characters');
        }
        if (strlen($handle) < 3) {
            throw new InvalidArgumentException('$handle of validateContact is shorter than 3 characters');
        }
        $resourcePath = '/customers/{customer}/contacts/{handle}/validate';
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';

        // the customer is the client's, not an argument: the `{customer}` segment is filled
        // in here, encoded as every path segment is
        $resourcePath = str_replace(
            '{' . 'customer' . '}',
            ObjectSerializer::toPathValue($this->config->requireCustomer(), 'customer'),
            $resourcePath
        );
        $resourcePath = str_replace(
            '{handle}',
            ObjectSerializer::toPathValue($handle, 'handle'),
            $resourcePath
        );

        $headers = [
            'Accept' => HeaderSelector::accept(['application/json', ]),
            'Content-Type' => 'application/json',
        ];
        try {
            $httpBody = json_encode(ObjectSerializer::sanitizeForSerialization($command, '\RealtimeRegister\Model\ValidateContactCommand'), JSON_THROW_ON_ERROR);
        } catch (\JsonException $e) {
            throw new InvalidArgumentException('validateContact: the command cannot be written as json: ' . $e->getMessage(), 0, $e);
        }
        $headers['Authorization'] = $this->config->authorization();
        $headers = array_merge(['User-Agent' => $this->config->getUserAgent()], $headerParams, $headers);

        $query = ObjectSerializer::buildQuery($queryParams);
        return new Request(
            'POST',
            $this->config->getHost() . $resourcePath . ($query ? "?{$query}" : ''),
            $headers,
            $httpBody
        );
    }

    /**
     * Sends a request of $operation and reads a success as $as: the operation's own type, or
     * the Sparse one a selection answers with.
     *
     * @return ApiResponse<mixed>
     */
    private function send(string $operation, RequestInterface $request, ?string $as = null): ApiResponse
    {
        try {
            $response = $this->client->send($request, $this->createHttpClientOption());
        } catch (TransferException $e) {
            throw $this->failure($operation, $e);
        }
        return $this->answer($operation, $request, $response, $as);
    }

    /**
     * send(), without waiting.
     */
    private function sendAsync(string $operation, RequestInterface $request): PromiseInterface
    {
        return $this->client
            ->sendAsync($request, $this->createHttpClientOption())
            ->then(
                fn (ResponseInterface $response) => $this->answer($operation, $request, $response),
                function ($reason) use ($operation) {
                    throw $reason instanceof TransferException ? $this->failure($operation, $reason) : $reason;
                }
            );
    }

    /**
     * The answer of $operation read as $as, or as the type RESPONSES gives its status; an error
     * status (a guzzle told not to throw on one hands it back) thrown as error() makes it.
     *
     * @return ApiResponse<mixed>
     */
    private function answer(string $operation, RequestInterface $request, ResponseInterface $response, ?string $as = null): ApiResponse
    {
        $statusCode = $response->getStatusCode();
        if ($statusCode < 200 || $statusCode > 299) {
            throw $this->error(
                sprintf('[%d] %s %s', $statusCode, $request->getMethod(), $request->getUri()->getPath()),
                $statusCode,
                $response->getHeaders(),
                (string) $response->getBody()
            );
        }
        $responses = self::RESPONSES[$operation];
        // a success the spec declares without a body, although the operation has one for
        // another status: nothing to decode, and the command did not fail
        $type = array_key_exists($statusCode, $responses['success']) ? $responses['success'][$statusCode] : $responses['type'];
        if ($responses['type'] === null || $type === null) {
            return new ApiResponse(null, $statusCode, $response->getHeaders());
        }
        return $this->handleResponseWithDataType($as ?? $type, $request, $response);
    }

    /**
     * What a call of $operation raises when guzzle did not hand back an answer: the exception
     * of the error status the api answered, or a TransportException when the answer did not
     * come back whole - none at all, or a head whose body broke off, which curl reports with
     * the 2xx it had read attached.
     */
    private function failure(string $operation, TransferException $e): ApiException
    {
        if (!$e instanceof BadResponseException) {
            return $this->transportError($e, $operation);
        }
        $response = $e->getResponse();
        $statusCode = $response->getStatusCode();
        return $this->error(
            sprintf('[%d] %s %s', $statusCode, $e->getRequest()->getMethod(), $e->getRequest()->getUri()->getPath()),
            $statusCode,
            $response->getHeaders(),
            (string) $response->getBody()
        );
    }

    /**
     * The exception for an error status, raised the same way by every method of every
     * operation.
     *
     * A body that reads as the api's SrsError is the exception class of its `type`, on any
     * status - declared by the operation or not: a 503 ProviderUnavailable on a command that
     * declares no 503 is a ProviderUnavailableException. Any other body - empty, not json, or
     * json without the error's `type`, such as a proxy's html page - is no api error: a plain
     * ApiException with the status, headers and raw body, and no model. Every error model the
     * spec declares is an SrsError, so reading such a body as the one declared for its status
     * would only give a model without the type and message it requires.
     *
     * @param string[][]|null $headers
     */
    private function error(string $message, int $statusCode, ?array $headers, ?string $body): ApiException
    {
        return \RealtimeRegister\Exception\ExceptionFactory::fromBody($message, $statusCode, $headers, $body)
            ?? new ApiException($message, $statusCode, $headers, $body);
    }

    /**
     * Sends the request of an export, asking for the body as a stream - which is also what
     * gives it the export deadline: the client's deadline middleware reads `stream` as the
     * mark of an export, and only the export methods set it.
     */
    private function sendStreamed(string $operation, RequestInterface $request): ResponseInterface
    {
        try {
            return $this->client->send($request, [RequestOptions::STREAM => true] + $this->createHttpClientOption());
        } catch (TransferException $e) {
            throw $this->failure($operation, $e);
        }
    }

    /**
     * The rows of an export, each read as $rowType off the response as the loop asks for it.
     * The export ends at the `]` closing its `entities`; a body that ends before it throws
     * once the rows that came are handed over.
     *
     * @return \Generator<int, mixed>
     */
    private function streamExport(string $operation, RequestInterface $request, string $rowType): \Generator
    {
        $response = $this->sendStreamed($operation, $request);
        $body = $response->getBody();
        $elements = \RealtimeRegister\Pagination::streamEntities($body);
        for ($started = false; ; $started = true) {
            try {
                if ($started) {
                    $elements->next();
                }
                if (!$elements->valid()) {
                    return;
                }
                $element = $elements->current();
            } catch (\RuntimeException $e) {
                // a dropped or stalled stream: guzzle says only "Unable to read from stream"
                throw $this->transportError($e, $operation);
            } catch (\JsonException $e) {
                // a body that ended early, or a row that is not json
                try {
                    $read = $body->tell();
                } catch (\RuntimeException) {
                    $read = false;
                }
                throw $this->cutShort($operation, $response, $read) ?? new ApiException(
                    sprintf('the answer to %s %s is not json: %s', $request->getMethod(), $request->getUri()->getPath(), $e->getMessage()),
                    $response->getStatusCode(),
                    $response->getHeaders(),
                    null,
                    $e
                );
            }
            try {
                $row = ObjectSerializer::deserialize($element, $rowType);
            } catch (\Exception $e) {
                // a row holding a value of another type than its model declares
                throw new ApiException($e->getMessage(), $response->getStatusCode(), $response->getHeaders(), null, $e);
            }
            // outside the try: whatever the caller's loop body throws is theirs
            yield $row;
        }
    }

    /**
     * Copies the body of an export to $sink as it arrives, and answers the bytes written.
     *
     * @param resource $sink
     */
    private function copyExport(string $operation, $sink, RequestInterface $request): int
    {
        $response = $this->sendStreamed($operation, $request);
        $body = $response->getBody();
        $written = 0;
        $json = [0, false, false, false];
        $ended = false;
        while (true) {
            try {
                $chunk = $body->eof() ? '' : $body->read(65536);
            } catch (\RuntimeException $e) {
                // a dropped or stalled stream: guzzle says only "Unable to read from stream"
                throw $this->transportError($e, $operation);
            }
            if ($chunk === '') {
                break;
            }
            $ended = \RealtimeRegister\Pagination::followJson($chunk, $json);
            // fwrite() can take part of a chunk (a full disk, a pipe): what is left goes again,
            // and a write that takes nothing is the sink refusing
            while ($chunk !== '') {
                error_clear_last();
                $count = @fwrite($sink, $chunk);
                if ($count === false || $count === 0) {
                    throw new \RuntimeException(sprintf(
                        '%s: the sink refused the export after %d bytes: %s',
                        $operation,
                        $written,
                        error_get_last()['message'] ?? 'it took nothing'
                    ));
                }
                $written += $count;
                $chunk = (string) substr($chunk, $count);
            }
        }
        $cut = $this->cutShort($operation, $response, $written);
        if ($cut !== null) {
            throw $cut;
        }
        if (!$ended) {
            // the error of the parsed export for a body that ended early
            throw new ApiException(
                sprintf('the answer to %s %s is not json: the body ended before the json it opened was closed', $request->getMethod(), $request->getUri()->getPath()),
                $response->getStatusCode(),
                $response->getHeaders()
            );
        }
        return $written;
    }

    /**
     * The TransportException of a body that ended after $read bytes, short of the
     * Content-Length its head promised, or null when it did not.
     */
    private function cutShort(string $operation, ResponseInterface $response, int|false $read): ?TransportException
    {
        $promised = $response->getHeaderLine('Content-Length');
        if ($promised === '' || $read === false || $read >= (int) $promised) {
            return null;
        }
        return $this->transportError(
            new \RuntimeException("the connection closed after {$read} of the {$promised} bytes it promised"),
            $operation
        );
    }

    /**
     * The answer of a `*Cached` method: the entry under $key, read as $type, or what $fetch
     * answers, kept for $ttl seconds as json. An entry that does not read - not json, not a
     * $type - is a miss, and the api answers in its place.
     */
    private function cached(string $key, string $type, int $ttl, callable $fetch): mixed
    {
        $cache = $this->cache ?? throw new \LogicException('this api object was built without a cache');
        $hit = $cache->get($key);
        if (is_string($hit)) {
            try {
                $value = ObjectSerializer::deserialize(json_decode($hit, false, 512, JSON_THROW_ON_ERROR), $type);
                if ($value !== null) {
                    return $value;
                }
            } catch (\Exception) {
                // read again from the api below, which also replaces the entry
            }
        }
        $result = $fetch();
        $cache->set($key, json_encode(ObjectSerializer::sanitizeForSerialization($result, $type)), $ttl);
        return $result;
    }

    /**
     * What a call raises when no answer came back: a refused connection, a failed DNS lookup
     * or TLS handshake, a deadline that ran out, a stream that dropped or stalled.
     */
    private function transportError(\Throwable $e, string $operation): TransportException
    {
        return new TransportException("{$operation}: no answer from the api: {$e->getMessage()}", $e);
    }

    /**
     * The guzzle options of a call: the debug transcript, when the configuration asks for one.
     *
     * @return array<string, mixed>
     */
    private function createHttpClientOption(): array
    {
        $options = [];
        if ($this->config->getDebug()) {
            // not guzzle's `debug` option, which is curl's verbose output - every header as
            // sent, the api key included, with no way to leave one out
            $debugFile = $this->config->getDebugFile();
            $options[RequestOptions::ON_STATS] = static function (\GuzzleHttp\TransferStats $stats) use ($debugFile): void {
                if (file_put_contents($debugFile, ObjectSerializer::debugTranscript($stats), FILE_APPEND) === false) {
                    throw new \RuntimeException('Failed to write the debug file: ' . $debugFile);
                }
            };
        }
        return $options;
    }

    /**
     * @return ApiResponse<mixed>
     */
    private function handleResponseWithDataType(string $dataType, RequestInterface $request, ResponseInterface $response): ApiResponse
    {
        $content = (string) $response->getBody();
        if ($dataType !== 'string') {
            try {
                $content = json_decode($content, false, 512, JSON_THROW_ON_ERROR);
            } catch (\JsonException $exception) {
                throw new ApiException(
                    sprintf('the answer to %s %s is not json', $request->getMethod(), $request->getUri()->getPath()),
                    $response->getStatusCode(),
                    $response->getHeaders(),
                    (string) $response->getBody()
                );
            }
        }

        try {
            $data = ObjectSerializer::deserialize($content, $dataType, []);
        } catch (\Exception $e) {
            // an answer without a property its type requires, or holding a value of another
            // type than it declares: the exception carries the response
            throw new ApiException(
                $e->getMessage(),
                $response->getStatusCode(),
                $response->getHeaders(),
                (string) $response->getBody(),
                $e
            );
        }
        return new ApiResponse($data, $response->getStatusCode(), $response->getHeaders());
    }
}
