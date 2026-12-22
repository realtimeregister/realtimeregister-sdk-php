<?php
/**
 * Realtime Register api client for php - api version 2.18.0.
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
 * The acme operations of the Realtime Register api: `$client->acme` of a
 * \RealtimeRegister\RealtimeRegisterClient, which builds it.
 */
class AcmeApi
{
    /**
     * What each operation answers, read by answer(): `type`, the type of a 2xx (null when the
     * operation answers none); `success`, the 2xx statuses the spec declares with a type of
     * their own (null for one without a body). An error status needs no table: its body is
     * read by what it says, see error().
     */
    private const RESPONSES = [
        'createAcmeSubscription' => [
            'type' => '\RealtimeRegister\Model\AcmeCredentials',
            'success' => [201 => '\RealtimeRegister\Model\AcmeCredentials', ],
        ],
        'deleteAcmeSubscription' => [
            'type' => null,
            'success' => [200 => null, 202 => null, ],
        ],
        'getAcmeSubscription' => [
            'type' => '\RealtimeRegister\Model\AcmeSubscription',
            'success' => [200 => '\RealtimeRegister\Model\AcmeSubscription', ],
        ],
        'listAcmeSubscriptions' => [
            'type' => '\RealtimeRegister\Model\AcmeSubscriptionsList',
            'success' => [200 => '\RealtimeRegister\Model\AcmeSubscriptionsList', ],
        ],
        'recreateAcmeCredentials' => [
            'type' => '\RealtimeRegister\Model\AcmeCredentials',
            'success' => [200 => '\RealtimeRegister\Model\AcmeCredentials', ],
        ],
        'renewAcmeSubscription' => [
            'type' => null,
            'success' => [200 => null, ],
        ],
        'updateAcmeSubscription' => [
            'type' => null,
            'success' => [200 => null, 202 => null, ],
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
     * Create ACME Subscription
     *
     * Used to create an ACME subscription
     *
     * Starts a process, so the result comes back in a ProcessResponse.
     * getResult() is the decoded body.
     * getProcessId() is the `X-Process-Id` that ties the api's notifications and
     * GET /processes/{id} to this call, null when the answer carried none. isAsync() is
     * true when the api answered 202: it accepted the command and a notification follows.
     *
     * @param \RealtimeRegister\Model\CreateACMESubscriptionCommand $command
     * @link https://realtimeregister.com/docs/api/acme/createAcmeSubscription/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return \RealtimeRegister\ProcessResponse<\RealtimeRegister\Model\AcmeCredentials>
     */
    public function createAcmeSubscription(
        \RealtimeRegister\Model\CreateACMESubscriptionCommand $command,
    ): \RealtimeRegister\ProcessResponse {
        $response = $this->send('createAcmeSubscription', $this->createAcmeSubscriptionRequest($command));
        // the status and the X-Process-Id say whether and which process runs on: a bare
        // body would drop both, so the plain call keeps them next to it
        return \RealtimeRegister\ProcessResponse::fromResponse($response);
    }

    /**
     * createAcmeSubscription(), with the status code and the response headers next to the decoded body.
     *
     * @param \RealtimeRegister\Model\CreateACMESubscriptionCommand $command
     * @link https://realtimeregister.com/docs/api/acme/createAcmeSubscription/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return ApiResponse<\RealtimeRegister\Model\AcmeCredentials>
     */
    public function createAcmeSubscriptionWithHttpInfo(
        \RealtimeRegister\Model\CreateACMESubscriptionCommand $command,
    ): ApiResponse {
        return $this->send('createAcmeSubscription', $this->createAcmeSubscriptionRequest($command));
    }

    /**
     * createAcmeSubscription(), sent without waiting: the promise resolves to what createAcmeSubscription()
     * returns - its isAsync() is the api's 202, not how this method was called,
     * and rejects with the exception it throws.
     *
     * @param \RealtimeRegister\Model\CreateACMESubscriptionCommand $command
     * @link https://realtimeregister.com/docs/api/acme/createAcmeSubscription/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function createAcmeSubscriptionAsync(
        \RealtimeRegister\Model\CreateACMESubscriptionCommand $command,
    ): PromiseInterface {
        return $this->sendAsync('createAcmeSubscription', $this->createAcmeSubscriptionRequest($command))
            ->then(static function (ApiResponse $response) {
                return \RealtimeRegister\ProcessResponse::fromResponse($response);
            });
    }

    /**
     * createAcmeSubscriptionWithHttpInfo(), sent without waiting: the promise resolves to the ApiResponse.
     *
     * @param \RealtimeRegister\Model\CreateACMESubscriptionCommand $command
     * @link https://realtimeregister.com/docs/api/acme/createAcmeSubscription/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function createAcmeSubscriptionAsyncWithHttpInfo(
        \RealtimeRegister\Model\CreateACMESubscriptionCommand $command,
    ): PromiseInterface {
        return $this->sendAsync('createAcmeSubscription', $this->createAcmeSubscriptionRequest($command));
    }

    /**
     * What createAcmeSubscription() would cost, without performing it: the same request, which the
     * api answers with a quote instead of acting on it.
     *
     * @param \RealtimeRegister\Model\CreateACMESubscriptionCommand $command
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     */
    public function createAcmeSubscriptionAsQuote(
        \RealtimeRegister\Model\CreateACMESubscriptionCommand $command,
    ): \RealtimeRegister\Model\QuoteResponse {
        $request = $this->createAcmeSubscriptionRequest($command);
        $request = $request->withUri(\GuzzleHttp\Psr7\Uri::withQueryValue($request->getUri(), 'quote', 'true'));
        try {
            $response = $this->client->send($request, $this->createHttpClientOption());
        } catch (TransferException $e) {
            throw $this->failure('createAcmeSubscription', $e);
        }
        return $this->handleResponseWithDataType('\RealtimeRegister\Model\QuoteResponse', $request, $response)->getData();
    }

    /**
     * The request of createAcmeSubscription, every parameter of the operation included.
     *
     * @throws InvalidArgumentException
     */
    private function createAcmeSubscriptionRequest(
        \RealtimeRegister\Model\CreateACMESubscriptionCommand $command,
    ): Request {
        ObjectSerializer::refuseUnrecognized($command);
        $resourcePath = '/ssl/acme';
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';


        $headers = [
            'Accept' => HeaderSelector::accept(['application/json', ]),
            'Content-Type' => 'application/json',
        ];
        // this command carries the customer in its body; fill in the client's when the
        // caller left it unset, and never overwrite - or demand a client-level customer
        // for - one they set themselves
        if ($command->getCustomer() === null) {
            $command = (clone $command)->setCustomer($this->config->requireCustomer());
        }
        try {
            $httpBody = json_encode(ObjectSerializer::sanitizeForSerialization($command, '\RealtimeRegister\Model\CreateACMESubscriptionCommand'), JSON_THROW_ON_ERROR);
        } catch (\JsonException $e) {
            throw new InvalidArgumentException('createAcmeSubscription: the command cannot be written as json: ' . $e->getMessage(), 0, $e);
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
     * Delete ACME Subscription
     *
     * Used to delete an ACME subscription
     *
     * Starts a process, so the result comes back in a ProcessResponse.
     * getResult() is the decoded body - always null, this command has none.
     * getProcessId() is the `X-Process-Id` that ties the api's notifications and
     * GET /processes/{id} to this call, null when the answer carried none. isAsync() is
     * true when the api answered 202: it accepted the command and a notification follows.
     *
     * @param int $acmeSubscriptionId The ID of the ACME subscription
     * @link https://realtimeregister.com/docs/api/acme/deleteAcmeSubscription/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return \RealtimeRegister\ProcessResponse<null>
     */
    public function deleteAcmeSubscription(
        int $acmeSubscriptionId,
    ): \RealtimeRegister\ProcessResponse {
        $response = $this->send('deleteAcmeSubscription', $this->deleteAcmeSubscriptionRequest($acmeSubscriptionId));
        // the status and the X-Process-Id say whether and which process runs on: a bare
        // body would drop both, so the plain call keeps them next to it
        return \RealtimeRegister\ProcessResponse::fromResponse($response);
    }

    /**
     * deleteAcmeSubscription(), with the status code and the response headers next to the decoded body.
     *
     * @param int $acmeSubscriptionId The ID of the ACME subscription
     * @link https://realtimeregister.com/docs/api/acme/deleteAcmeSubscription/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return ApiResponse<null>
     */
    public function deleteAcmeSubscriptionWithHttpInfo(
        int $acmeSubscriptionId,
    ): ApiResponse {
        return $this->send('deleteAcmeSubscription', $this->deleteAcmeSubscriptionRequest($acmeSubscriptionId));
    }

    /**
     * deleteAcmeSubscription(), sent without waiting: the promise resolves to what deleteAcmeSubscription()
     * returns - its isAsync() is the api's 202, not how this method was called,
     * and rejects with the exception it throws.
     *
     * @param int $acmeSubscriptionId The ID of the ACME subscription
     * @link https://realtimeregister.com/docs/api/acme/deleteAcmeSubscription/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function deleteAcmeSubscriptionAsync(
        int $acmeSubscriptionId,
    ): PromiseInterface {
        return $this->sendAsync('deleteAcmeSubscription', $this->deleteAcmeSubscriptionRequest($acmeSubscriptionId))
            ->then(static function (ApiResponse $response) {
                return \RealtimeRegister\ProcessResponse::fromResponse($response);
            });
    }

    /**
     * deleteAcmeSubscriptionWithHttpInfo(), sent without waiting: the promise resolves to the ApiResponse.
     *
     * @param int $acmeSubscriptionId The ID of the ACME subscription
     * @link https://realtimeregister.com/docs/api/acme/deleteAcmeSubscription/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function deleteAcmeSubscriptionAsyncWithHttpInfo(
        int $acmeSubscriptionId,
    ): PromiseInterface {
        return $this->sendAsync('deleteAcmeSubscription', $this->deleteAcmeSubscriptionRequest($acmeSubscriptionId));
    }

    /**
     * The request of deleteAcmeSubscription, every parameter of the operation included.
     *
     * @throws InvalidArgumentException
     */
    private function deleteAcmeSubscriptionRequest(
        int $acmeSubscriptionId,
    ): Request {
        ObjectSerializer::refuseUnrecognized($acmeSubscriptionId);
        $resourcePath = '/ssl/acme/{acmeSubscriptionId}';
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';

        $resourcePath = str_replace(
            '{acmeSubscriptionId}',
            ObjectSerializer::toPathValue($acmeSubscriptionId, 'acmeSubscriptionId'),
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
     * Get
     *
     * Used to get information about an ACME subscription
     *
     * @param int $acmeSubscriptionId The ID of the ACME subscription
     * @link https://realtimeregister.com/docs/api/acme/getAcmeSubscription/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return \RealtimeRegister\Model\AcmeSubscription
     */
    public function getAcmeSubscription(
        int $acmeSubscriptionId,
    ): \RealtimeRegister\Model\AcmeSubscription {
        $response = $this->send('getAcmeSubscription', $this->getAcmeSubscriptionRequest($acmeSubscriptionId, null));
        return $response->getData();
    }

    /**
     * getAcmeSubscription(), with the status code and the response headers next to the decoded body.
     *
     * @param int $acmeSubscriptionId The ID of the ACME subscription
     * @link https://realtimeregister.com/docs/api/acme/getAcmeSubscription/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return ApiResponse<\RealtimeRegister\Model\AcmeSubscription>
     */
    public function getAcmeSubscriptionWithHttpInfo(
        int $acmeSubscriptionId,
    ): ApiResponse {
        return $this->send('getAcmeSubscription', $this->getAcmeSubscriptionRequest($acmeSubscriptionId, null));
    }

    /**
     * getAcmeSubscription(), sent without waiting: the promise resolves to what getAcmeSubscription()
     * returns,
     * and rejects with the exception it throws.
     *
     * @param int $acmeSubscriptionId The ID of the ACME subscription
     * @link https://realtimeregister.com/docs/api/acme/getAcmeSubscription/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function getAcmeSubscriptionAsync(
        int $acmeSubscriptionId,
    ): PromiseInterface {
        return $this->sendAsync('getAcmeSubscription', $this->getAcmeSubscriptionRequest($acmeSubscriptionId, null))
            ->then(static function (ApiResponse $response) {
                return $response->getData();
            });
    }

    /**
     * getAcmeSubscriptionWithHttpInfo(), sent without waiting: the promise resolves to the ApiResponse.
     *
     * @param int $acmeSubscriptionId The ID of the ACME subscription
     * @link https://realtimeregister.com/docs/api/acme/getAcmeSubscription/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function getAcmeSubscriptionAsyncWithHttpInfo(
        int $acmeSubscriptionId,
    ): PromiseInterface {
        return $this->sendAsync('getAcmeSubscription', $this->getAcmeSubscriptionRequest($acmeSubscriptionId, null));
    }

    /**
     * getAcmeSubscription() with a `fields` selection. The answer holds the selected fields and the
     * ones the api always adds, so it reads as SparseAcmeSubscription: \RealtimeRegister\Model\AcmeSubscription with every
     * property optional. getAcmeSubscription() answers the whole model, its required properties
     * non-null.
     *
     * @param int $acmeSubscriptionId The ID of the ACME subscription
     * @param non-empty-list<\RealtimeRegister\Model\AcmeSubscriptionFields|\RealtimeRegister\FieldText> $fields the fields to answer with
     * @link https://realtimeregister.com/docs/api/acme/getAcmeSubscription/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when $fields selects nothing
     */
    public function getAcmeSubscriptionSparse(
        int $acmeSubscriptionId,
        array $fields,
    ): \RealtimeRegister\Model\SparseAcmeSubscription {
        return $this->getAcmeSubscriptionSparseWithHttpInfo(acmeSubscriptionId: $acmeSubscriptionId, fields: $fields)->getData();
    }

    /**
     * getAcmeSubscriptionSparse(), with the status code and the response headers.
     *
     * @param int $acmeSubscriptionId The ID of the ACME subscription
     * @param non-empty-list<\RealtimeRegister\Model\AcmeSubscriptionFields|\RealtimeRegister\FieldText> $fields the fields to answer with
     * @link https://realtimeregister.com/docs/api/acme/getAcmeSubscription/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when $fields selects nothing
     * @return ApiResponse<\RealtimeRegister\Model\SparseAcmeSubscription>
     */
    public function getAcmeSubscriptionSparseWithHttpInfo(
        int $acmeSubscriptionId,
        array $fields,
    ): ApiResponse {
        if ($fields === []) {
            throw new InvalidArgumentException('getAcmeSubscriptionSparse requires a fields selection; getAcmeSubscription answers the whole model');
        }
        return $this->send('getAcmeSubscription', $this->getAcmeSubscriptionRequest($acmeSubscriptionId, $fields), '\RealtimeRegister\Model\SparseAcmeSubscription');
    }

    /**
     * The request of getAcmeSubscription, every parameter of the operation included.
     *
     * @throws InvalidArgumentException
     */
    private function getAcmeSubscriptionRequest(
        int $acmeSubscriptionId,
        ?array $fields = null,
    ): Request {
        ObjectSerializer::refuseUnrecognized($acmeSubscriptionId, $fields);
        $resourcePath = '/ssl/acme/{acmeSubscriptionId}';
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';

        $queryParams = \RealtimeRegister\FieldText::addToQuery($queryParams, $fields, \RealtimeRegister\Model\AcmeSubscriptionFields::class);
        $resourcePath = str_replace(
            '{acmeSubscriptionId}',
            ObjectSerializer::toPathValue($acmeSubscriptionId, 'acmeSubscriptionId'),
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
     * List ACME Subscriptions
     *
     * Used to list and search ACME subscriptions.
     *
     * The request parameters are expected in the generic listing request format, available filter and order fields are
     * listed below.
     *
     * | Name          | Type                | Sortable |
     * | ------------- | ------------------- | -------- |
     * | id            | Integer             | ✓        |
     * | domainNames   | List <String> |          |
     * | product       | String              | ✓        |
     * | organization  | String              | ✓        |
     * | postalCode    | String              | ✓        |
     * | city          | String              | ✓        |
     * | state         | String              | ✓        |
     * | address       | String              | ✓        |
     * | status        | Enum                | ✓        |
     * | country       | String              | ✓        |
     * | expiryDate    | Timestamp           | ✓        |
     * | createdDate   | Timestamp           | ✓        |
     * | updatedDate   | Timestamp           | ✓        |
     * | period        | Integer             | ✓        |
     * | directoryUrl  | String              | ✓        |
     * | autoRenew     | Boolean             | ✓        |
     * | orgValidUntil | Timestamp           | ✓        |
     *
     *
     * `$filter` takes the conditions the field handles of
     * \RealtimeRegister\Model\AcmeSubscriptionFilter make, each sent as one query parameter in the order
     * given, and `$order` the values of \RealtimeRegister\Model\AcmeSubscriptionOrder.
     *
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\AcmeSubscriptionFilter>>|null $filter Filtering is used to select a subset of entities. The specific fields that support filtering differ
     * per listing. Specifying multiple filters on the same field is supported.
     *
     * Filter parameters are structured so that the key contains the field to filter and the operator
     * separated by a colon (":") and the value is the value to apply the operator to. The colon and
     * operator are optional and will default to the equal ("eq") operator, the allowed operator types
     * differ per field type.
     *
     * @param list<\RealtimeRegister\Model\AcmeSubscriptionOrder|\RealtimeRegister\OrderText>|null $order The field to use for ordering, default differs per listing. When prefixed with a minus sign ("-") ordering will be descending. To order by multiple fields, pass them as a comma separated list ("order=-createdDate,domainName"); they are applied in the order they appear. For backwards compatibility the parameter may also be repeated ("order=-createdDate&order=domainName").
     * @param int|null $offset The offset to start at (the api's default: 0)
     * @param int|null $limit The number of entities to request, defaults to 10. A count only query can be done with a limit of 0. (the api's default: 10)
     * @param string|null $q Generic search over all fields
     * @param bool|null $total The default is to return a total count of all matched entities in the result, if this is not necessary it can be omitted with this flag. This will result in a speed improvement (the api's default: true)
     * @link https://realtimeregister.com/docs/api/acme/listAcmeSubscriptions/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return \RealtimeRegister\Model\AcmeSubscriptionsList
     */
    public function listAcmeSubscriptions(
        ?array $filter = null,
        ?array $order = null,
        ?int $offset = null,
        ?int $limit = null,
        ?string $q = null,
        ?bool $total = null,
    ): \RealtimeRegister\Model\AcmeSubscriptionsList {
        $response = $this->send('listAcmeSubscriptions', $this->listAcmeSubscriptionsRequest($filter, $order, $offset, $limit, null, $q, $total, null));
        return $response->getData();
    }

    /**
     * listAcmeSubscriptions(), with the status code and the response headers next to the decoded body.
     *
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\AcmeSubscriptionFilter>>|null $filter Filtering is used to select a subset of entities. The specific fields that support filtering differ
     * per listing. Specifying multiple filters on the same field is supported.
     *
     * Filter parameters are structured so that the key contains the field to filter and the operator
     * separated by a colon (":") and the value is the value to apply the operator to. The colon and
     * operator are optional and will default to the equal ("eq") operator, the allowed operator types
     * differ per field type.
     *
     * @param list<\RealtimeRegister\Model\AcmeSubscriptionOrder|\RealtimeRegister\OrderText>|null $order The field to use for ordering, default differs per listing. When prefixed with a minus sign ("-") ordering will be descending. To order by multiple fields, pass them as a comma separated list ("order=-createdDate,domainName"); they are applied in the order they appear. For backwards compatibility the parameter may also be repeated ("order=-createdDate&order=domainName").
     * @param int|null $offset The offset to start at (the api's default: 0)
     * @param int|null $limit The number of entities to request, defaults to 10. A count only query can be done with a limit of 0. (the api's default: 10)
     * @param string|null $q Generic search over all fields
     * @param bool|null $total The default is to return a total count of all matched entities in the result, if this is not necessary it can be omitted with this flag. This will result in a speed improvement (the api's default: true)
     * @link https://realtimeregister.com/docs/api/acme/listAcmeSubscriptions/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return ApiResponse<\RealtimeRegister\Model\AcmeSubscriptionsList>
     */
    public function listAcmeSubscriptionsWithHttpInfo(
        ?array $filter = null,
        ?array $order = null,
        ?int $offset = null,
        ?int $limit = null,
        ?string $q = null,
        ?bool $total = null,
    ): ApiResponse {
        return $this->send('listAcmeSubscriptions', $this->listAcmeSubscriptionsRequest($filter, $order, $offset, $limit, null, $q, $total, null));
    }

    /**
     * listAcmeSubscriptions(), sent without waiting: the promise resolves to what listAcmeSubscriptions()
     * returns,
     * and rejects with the exception it throws.
     *
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\AcmeSubscriptionFilter>>|null $filter Filtering is used to select a subset of entities. The specific fields that support filtering differ
     * per listing. Specifying multiple filters on the same field is supported.
     *
     * Filter parameters are structured so that the key contains the field to filter and the operator
     * separated by a colon (":") and the value is the value to apply the operator to. The colon and
     * operator are optional and will default to the equal ("eq") operator, the allowed operator types
     * differ per field type.
     *
     * @param list<\RealtimeRegister\Model\AcmeSubscriptionOrder|\RealtimeRegister\OrderText>|null $order The field to use for ordering, default differs per listing. When prefixed with a minus sign ("-") ordering will be descending. To order by multiple fields, pass them as a comma separated list ("order=-createdDate,domainName"); they are applied in the order they appear. For backwards compatibility the parameter may also be repeated ("order=-createdDate&order=domainName").
     * @param int|null $offset The offset to start at (the api's default: 0)
     * @param int|null $limit The number of entities to request, defaults to 10. A count only query can be done with a limit of 0. (the api's default: 10)
     * @param string|null $q Generic search over all fields
     * @param bool|null $total The default is to return a total count of all matched entities in the result, if this is not necessary it can be omitted with this flag. This will result in a speed improvement (the api's default: true)
     * @link https://realtimeregister.com/docs/api/acme/listAcmeSubscriptions/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function listAcmeSubscriptionsAsync(
        ?array $filter = null,
        ?array $order = null,
        ?int $offset = null,
        ?int $limit = null,
        ?string $q = null,
        ?bool $total = null,
    ): PromiseInterface {
        return $this->sendAsync('listAcmeSubscriptions', $this->listAcmeSubscriptionsRequest($filter, $order, $offset, $limit, null, $q, $total, null))
            ->then(static function (ApiResponse $response) {
                return $response->getData();
            });
    }

    /**
     * listAcmeSubscriptionsWithHttpInfo(), sent without waiting: the promise resolves to the ApiResponse.
     *
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\AcmeSubscriptionFilter>>|null $filter Filtering is used to select a subset of entities. The specific fields that support filtering differ
     * per listing. Specifying multiple filters on the same field is supported.
     *
     * Filter parameters are structured so that the key contains the field to filter and the operator
     * separated by a colon (":") and the value is the value to apply the operator to. The colon and
     * operator are optional and will default to the equal ("eq") operator, the allowed operator types
     * differ per field type.
     *
     * @param list<\RealtimeRegister\Model\AcmeSubscriptionOrder|\RealtimeRegister\OrderText>|null $order The field to use for ordering, default differs per listing. When prefixed with a minus sign ("-") ordering will be descending. To order by multiple fields, pass them as a comma separated list ("order=-createdDate,domainName"); they are applied in the order they appear. For backwards compatibility the parameter may also be repeated ("order=-createdDate&order=domainName").
     * @param int|null $offset The offset to start at (the api's default: 0)
     * @param int|null $limit The number of entities to request, defaults to 10. A count only query can be done with a limit of 0. (the api's default: 10)
     * @param string|null $q Generic search over all fields
     * @param bool|null $total The default is to return a total count of all matched entities in the result, if this is not necessary it can be omitted with this flag. This will result in a speed improvement (the api's default: true)
     * @link https://realtimeregister.com/docs/api/acme/listAcmeSubscriptions/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function listAcmeSubscriptionsAsyncWithHttpInfo(
        ?array $filter = null,
        ?array $order = null,
        ?int $offset = null,
        ?int $limit = null,
        ?string $q = null,
        ?bool $total = null,
    ): PromiseInterface {
        return $this->sendAsync('listAcmeSubscriptions', $this->listAcmeSubscriptionsRequest($filter, $order, $offset, $limit, null, $q, $total, null));
    }

    /**
     * listAcmeSubscriptions() with a `fields` selection. The answer holds the selected fields and the
     * ones the api always adds, so it reads as SparseAcmeSubscriptionsList: \RealtimeRegister\Model\AcmeSubscriptionsList with every
     * property optional. listAcmeSubscriptions() answers the whole model, its required properties
     * non-null.
     *
     * @param non-empty-list<\RealtimeRegister\Model\AcmeSubscriptionFields|\RealtimeRegister\FieldText> $fields the fields to answer with
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\AcmeSubscriptionFilter>>|null $filter Filtering is used to select a subset of entities. The specific fields that support filtering differ
     * per listing. Specifying multiple filters on the same field is supported.
     *
     * Filter parameters are structured so that the key contains the field to filter and the operator
     * separated by a colon (":") and the value is the value to apply the operator to. The colon and
     * operator are optional and will default to the equal ("eq") operator, the allowed operator types
     * differ per field type.
     *
     * @param list<\RealtimeRegister\Model\AcmeSubscriptionOrder|\RealtimeRegister\OrderText>|null $order The field to use for ordering, default differs per listing. When prefixed with a minus sign ("-") ordering will be descending. To order by multiple fields, pass them as a comma separated list ("order=-createdDate,domainName"); they are applied in the order they appear. For backwards compatibility the parameter may also be repeated ("order=-createdDate&order=domainName").
     * @param int|null $offset The offset to start at (the api's default: 0)
     * @param int|null $limit The number of entities to request, defaults to 10. A count only query can be done with a limit of 0. (the api's default: 10)
     * @param string|null $q Generic search over all fields
     * @param bool|null $total The default is to return a total count of all matched entities in the result, if this is not necessary it can be omitted with this flag. This will result in a speed improvement (the api's default: true)
     * @link https://realtimeregister.com/docs/api/acme/listAcmeSubscriptions/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when $fields selects nothing
     */
    public function listAcmeSubscriptionsSparse(
        array $fields,
        ?array $filter = null,
        ?array $order = null,
        ?int $offset = null,
        ?int $limit = null,
        ?string $q = null,
        ?bool $total = null,
    ): \RealtimeRegister\Model\SparseAcmeSubscriptionsList {
        return $this->listAcmeSubscriptionsSparseWithHttpInfo(filter: $filter, order: $order, offset: $offset, limit: $limit, fields: $fields, q: $q, total: $total, )->getData();
    }

    /**
     * listAcmeSubscriptionsSparse(), with the status code and the response headers.
     *
     * @param non-empty-list<\RealtimeRegister\Model\AcmeSubscriptionFields|\RealtimeRegister\FieldText> $fields the fields to answer with
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\AcmeSubscriptionFilter>>|null $filter Filtering is used to select a subset of entities. The specific fields that support filtering differ
     * per listing. Specifying multiple filters on the same field is supported.
     *
     * Filter parameters are structured so that the key contains the field to filter and the operator
     * separated by a colon (":") and the value is the value to apply the operator to. The colon and
     * operator are optional and will default to the equal ("eq") operator, the allowed operator types
     * differ per field type.
     *
     * @param list<\RealtimeRegister\Model\AcmeSubscriptionOrder|\RealtimeRegister\OrderText>|null $order The field to use for ordering, default differs per listing. When prefixed with a minus sign ("-") ordering will be descending. To order by multiple fields, pass them as a comma separated list ("order=-createdDate,domainName"); they are applied in the order they appear. For backwards compatibility the parameter may also be repeated ("order=-createdDate&order=domainName").
     * @param int|null $offset The offset to start at (the api's default: 0)
     * @param int|null $limit The number of entities to request, defaults to 10. A count only query can be done with a limit of 0. (the api's default: 10)
     * @param string|null $q Generic search over all fields
     * @param bool|null $total The default is to return a total count of all matched entities in the result, if this is not necessary it can be omitted with this flag. This will result in a speed improvement (the api's default: true)
     * @link https://realtimeregister.com/docs/api/acme/listAcmeSubscriptions/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when $fields selects nothing
     * @return ApiResponse<\RealtimeRegister\Model\SparseAcmeSubscriptionsList>
     */
    public function listAcmeSubscriptionsSparseWithHttpInfo(
        array $fields,
        ?array $filter = null,
        ?array $order = null,
        ?int $offset = null,
        ?int $limit = null,
        ?string $q = null,
        ?bool $total = null,
    ): ApiResponse {
        if ($fields === []) {
            throw new InvalidArgumentException('listAcmeSubscriptionsSparse requires a fields selection; listAcmeSubscriptions answers the whole model');
        }
        return $this->send('listAcmeSubscriptions', $this->listAcmeSubscriptionsRequest($filter, $order, $offset, $limit, $fields, $q, $total, null), '\RealtimeRegister\Model\SparseAcmeSubscriptionsList');
    }

    /**
     * How many records listAcmeSubscriptions() matches, without reading any: `$filter` and `$q`
     * select them as they do on the listing. It asks with `limit=0`, which the api answers
     * with the count alone.
     *
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\AcmeSubscriptionFilter>>|null $filter
     * @param string|null $q generic search over all fields
     *
     * @throws ApiException on an error status, or an answer that holds no total
     */
    public function countAcmeSubscriptions(?array $filter = null, ?string $q = null): int
    {
        $listing = $this->listAcmeSubscriptions(filter: $filter, q: $q, limit: 0);
        $total = $listing->getPagination()->getTotal();
        if ($total === null) {
            throw new ApiException("listAcmeSubscriptions: the api's answer to a count holds no total");
        }
        return $total;
    }

    /**
     * Every page of listAcmeSubscriptions(), fetched one at a time as the loop asks for the next.
     * `$offset` is where the walk starts and `$limit` the page size; the other arguments are
     * listAcmeSubscriptions()'s. The walk ends on a short or empty page, or at the total.
     *
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\AcmeSubscriptionFilter>>|null $filter Filtering is used to select a subset of entities. The specific fields that support filtering differ
     * per listing. Specifying multiple filters on the same field is supported.
     *
     * Filter parameters are structured so that the key contains the field to filter and the operator
     * separated by a colon (":") and the value is the value to apply the operator to. The colon and
     * operator are optional and will default to the equal ("eq") operator, the allowed operator types
     * differ per field type.
     *
     * @param list<\RealtimeRegister\Model\AcmeSubscriptionOrder|\RealtimeRegister\OrderText>|null $order The field to use for ordering, default differs per listing. When prefixed with a minus sign ("-") ordering will be descending. To order by multiple fields, pass them as a comma separated list ("order=-createdDate,domainName"); they are applied in the order they appear. For backwards compatibility the parameter may also be repeated ("order=-createdDate&order=domainName").
     * @param int|null $offset The offset to start at (the api's default: 0)
     * @param int|null $limit The number of entities to request, defaults to 10. A count only query can be done with a limit of 0. (the api's default: 10)
     * @param string|null $q Generic search over all fields
     * @param bool|null $total The default is to return a total count of all matched entities in the result, if this is not necessary it can be omitted with this flag. This will result in a speed improvement (the api's default: true)
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @return \Generator<int, \RealtimeRegister\Page<\RealtimeRegister\Model\AcmeSubscription>>
     */
    public function listAcmeSubscriptionsPages(
        ?array $filter = null,
        ?array $order = null,
        ?int $offset = null,
        ?int $limit = null,
        ?string $q = null,
        ?bool $total = null,
    ): \Generator {
        $arguments = ['filter' => $filter, 'order' => $order, 'offset' => $offset, 'limit' => $limit, 'q' => $q, 'total' => $total, ];
        yield from \RealtimeRegister\Pagination::paginate(fn (array $parameters) => $this->listAcmeSubscriptions(...$parameters), $arguments);
    }

    /**
     * Every AcmeSubscription of every page of listAcmeSubscriptions(), one at a time: the pages of
     * listAcmeSubscriptionsPages(), flattened.
     *
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\AcmeSubscriptionFilter>>|null $filter Filtering is used to select a subset of entities. The specific fields that support filtering differ
     * per listing. Specifying multiple filters on the same field is supported.
     *
     * Filter parameters are structured so that the key contains the field to filter and the operator
     * separated by a colon (":") and the value is the value to apply the operator to. The colon and
     * operator are optional and will default to the equal ("eq") operator, the allowed operator types
     * differ per field type.
     *
     * @param list<\RealtimeRegister\Model\AcmeSubscriptionOrder|\RealtimeRegister\OrderText>|null $order The field to use for ordering, default differs per listing. When prefixed with a minus sign ("-") ordering will be descending. To order by multiple fields, pass them as a comma separated list ("order=-createdDate,domainName"); they are applied in the order they appear. For backwards compatibility the parameter may also be repeated ("order=-createdDate&order=domainName").
     * @param int|null $offset The offset to start at (the api's default: 0)
     * @param int|null $limit The number of entities to request, defaults to 10. A count only query can be done with a limit of 0. (the api's default: 10)
     * @param string|null $q Generic search over all fields
     * @param bool|null $total The default is to return a total count of all matched entities in the result, if this is not necessary it can be omitted with this flag. This will result in a speed improvement (the api's default: true)
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @return \Generator<int, \RealtimeRegister\Model\AcmeSubscription>
     */
    public function listAcmeSubscriptionsAll(
        ?array $filter = null,
        ?array $order = null,
        ?int $offset = null,
        ?int $limit = null,
        ?string $q = null,
        ?bool $total = null,
    ): \Generator {
        foreach ($this->listAcmeSubscriptionsPages(filter: $filter, order: $order, offset: $offset, limit: $limit, q: $q, total: $total, ) as $page) {
            // yielded one by one, so the keys run on across pages: iterator_to_array() keeps them all
            foreach ($page as $entity) {
                yield $entity;
            }
        }
    }

    /**
     * Every record listAcmeSubscriptions() matches, in one request, its rows read off the response
     * one at a time as the loop asks for them - the body is never held whole. A row holds the
     * identifying fields and the ones `$fields` selects, so it is a SparseAcmeSubscription.
     *
     * The api answers an export as one snapshot, where walking the pages can see a record
     * twice or miss one that moved while it walked.
     *
     * @param non-empty-list<\RealtimeRegister\Model\AcmeSubscriptionFields|\RealtimeRegister\FieldText> $fields the fields each row holds
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\AcmeSubscriptionFilter>>|null $filter
     * @param list<\RealtimeRegister\Model\AcmeSubscriptionOrder|\RealtimeRegister\OrderText>|null $order
     * @param string|null $q generic search over all fields
     *
     * @throws ApiException on an error status, or an answer that ends before the export does
     *     or holds a row that is not json; a TransportException when no answer came back, or
     *     the connection closed before the whole export did
     * @throws InvalidArgumentException when $fields selects nothing
     * @return \Generator<int, \RealtimeRegister\Model\SparseAcmeSubscription>
     */
    public function exportAcmeSubscriptions(array $fields, ?array $filter = null, ?array $order = null, ?string $q = null): \Generator
    {
        if ($fields === []) {
            throw new InvalidArgumentException('exportAcmeSubscriptions requires a fields selection');
        }
        yield from $this->streamExport(
            'listAcmeSubscriptions',
            $this->listAcmeSubscriptionsRequest(filter: $filter, order: $order, fields: $fields, q: $q, export: true),
            '\RealtimeRegister\Model\SparseAcmeSubscription'
        );
    }

    /**
     * Every record listAcmeSubscriptions() matches, in one request, written to `$sink` as it arrives:
     * no model, nothing held whole, the bytes exactly what the api sent. For putting an export
     * on disk or through a pipe.
     *
     * @param resource $sink a writable stream: an fopen() handle, php://temp, php://stdout
     * @param list<\RealtimeRegister\Model\AcmeSubscriptionFields|\RealtimeRegister\FieldText>|null $fields what each row holds besides the identifying fields
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\AcmeSubscriptionFilter>>|null $filter
     * @param list<\RealtimeRegister\Model\AcmeSubscriptionOrder|\RealtimeRegister\OrderText>|null $order
     * @param string|null $q generic search over all fields
     *
     * @throws ApiException on an error status; a TransportException when no answer came back,
     *     or the connection closed before the whole export did
     * @throws \RuntimeException when $sink refuses a write
     * @return int the number of bytes written
     */
    public function exportAcmeSubscriptionsTo($sink, ?array $fields = null, ?array $filter = null, ?array $order = null, ?string $q = null): int
    {
        return $this->copyExport(
            'listAcmeSubscriptions',
            $sink,
            $this->listAcmeSubscriptionsRequest(filter: $filter, order: $order, fields: $fields, q: $q, export: true)
        );
    }

    /**
     * The request of listAcmeSubscriptions, every parameter of the operation included.
     *
     * @throws InvalidArgumentException
     */
    private function listAcmeSubscriptionsRequest(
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
            throw new InvalidArgumentException('$offset of listAcmeSubscriptions must be at least 0');
        }
        if ($limit !== null && $limit > 250) {
            throw new InvalidArgumentException('$limit of listAcmeSubscriptions must be at most 250');
        }
        if ($limit !== null && $limit < 0) {
            throw new InvalidArgumentException('$limit of listAcmeSubscriptions must be at least 0');
        }
        $resourcePath = '/ssl/acme';
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';

        // filter conditions: one query pair each, in the order given - a repeated key repeats
        $queryParams = \RealtimeRegister\Filter::addToQuery($queryParams, $filter, \RealtimeRegister\Model\AcmeSubscriptionFilter::class);
        // the fields in the order given, comma separated: the form the api documents
        $queryParams = \RealtimeRegister\OrderText::addToQuery($queryParams, $order, \RealtimeRegister\Model\AcmeSubscriptionOrder::class);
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
        $queryParams = \RealtimeRegister\FieldText::addToQuery($queryParams, $fields, \RealtimeRegister\Model\AcmeSubscriptionFields::class);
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
     * Recreate/Get ACME credentials
     *
     * Used to retrieve ACME subscription credentials for the subscription in case they are lost. For Sectigo the existing credentials are returned, for other brands new credentials are created and the old are invalidated.
     *
     * @param int $acmeSubscriptionId The ID of the ACME subscription
     * @link https://realtimeregister.com/docs/api/acme/recreateAcmeCredentials/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return \RealtimeRegister\Model\AcmeCredentials
     */
    public function recreateAcmeCredentials(
        int $acmeSubscriptionId,
    ): \RealtimeRegister\Model\AcmeCredentials {
        $response = $this->send('recreateAcmeCredentials', $this->recreateAcmeCredentialsRequest($acmeSubscriptionId));
        return $response->getData();
    }

    /**
     * recreateAcmeCredentials(), with the status code and the response headers next to the decoded body.
     *
     * @param int $acmeSubscriptionId The ID of the ACME subscription
     * @link https://realtimeregister.com/docs/api/acme/recreateAcmeCredentials/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return ApiResponse<\RealtimeRegister\Model\AcmeCredentials>
     */
    public function recreateAcmeCredentialsWithHttpInfo(
        int $acmeSubscriptionId,
    ): ApiResponse {
        return $this->send('recreateAcmeCredentials', $this->recreateAcmeCredentialsRequest($acmeSubscriptionId));
    }

    /**
     * recreateAcmeCredentials(), sent without waiting: the promise resolves to what recreateAcmeCredentials()
     * returns,
     * and rejects with the exception it throws.
     *
     * @param int $acmeSubscriptionId The ID of the ACME subscription
     * @link https://realtimeregister.com/docs/api/acme/recreateAcmeCredentials/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function recreateAcmeCredentialsAsync(
        int $acmeSubscriptionId,
    ): PromiseInterface {
        return $this->sendAsync('recreateAcmeCredentials', $this->recreateAcmeCredentialsRequest($acmeSubscriptionId))
            ->then(static function (ApiResponse $response) {
                return $response->getData();
            });
    }

    /**
     * recreateAcmeCredentialsWithHttpInfo(), sent without waiting: the promise resolves to the ApiResponse.
     *
     * @param int $acmeSubscriptionId The ID of the ACME subscription
     * @link https://realtimeregister.com/docs/api/acme/recreateAcmeCredentials/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function recreateAcmeCredentialsAsyncWithHttpInfo(
        int $acmeSubscriptionId,
    ): PromiseInterface {
        return $this->sendAsync('recreateAcmeCredentials', $this->recreateAcmeCredentialsRequest($acmeSubscriptionId));
    }

    /**
     * The request of recreateAcmeCredentials, every parameter of the operation included.
     *
     * @throws InvalidArgumentException
     */
    private function recreateAcmeCredentialsRequest(
        int $acmeSubscriptionId,
    ): Request {
        ObjectSerializer::refuseUnrecognized($acmeSubscriptionId);
        $resourcePath = '/ssl/acme/{acmeSubscriptionId}/credentials';
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';

        $resourcePath = str_replace(
            '{acmeSubscriptionId}',
            ObjectSerializer::toPathValue($acmeSubscriptionId, 'acmeSubscriptionId'),
            $resourcePath
        );

        $headers = [
            'Accept' => HeaderSelector::accept(['application/json', ]),
        ];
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
     * Renew ACME Subscription
     *
     * Used to renew an ACME subscription
     *
     * Starts a process, so the result comes back in a ProcessResponse.
     * getResult() is the decoded body - always null, this command has none.
     * getProcessId() is the `X-Process-Id` that ties the api's notifications and
     * GET /processes/{id} to this call, null when the answer carried none. isAsync() is
     * true when the api answered 202: it accepted the command and a notification follows.
     *
     * @param int $acmeSubscriptionId The ID of the ACME subscription
     * @param \RealtimeRegister\Model\RenewACMESubscriptionCommand $command
     * @link https://realtimeregister.com/docs/api/acme/renewAcmeSubscription/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return \RealtimeRegister\ProcessResponse<null>
     */
    public function renewAcmeSubscription(
        int $acmeSubscriptionId,
        \RealtimeRegister\Model\RenewACMESubscriptionCommand $command,
    ): \RealtimeRegister\ProcessResponse {
        $response = $this->send('renewAcmeSubscription', $this->renewAcmeSubscriptionRequest($acmeSubscriptionId, $command));
        // the status and the X-Process-Id say whether and which process runs on: a bare
        // body would drop both, so the plain call keeps them next to it
        return \RealtimeRegister\ProcessResponse::fromResponse($response);
    }

    /**
     * renewAcmeSubscription(), with the status code and the response headers next to the decoded body.
     *
     * @param int $acmeSubscriptionId The ID of the ACME subscription
     * @param \RealtimeRegister\Model\RenewACMESubscriptionCommand $command
     * @link https://realtimeregister.com/docs/api/acme/renewAcmeSubscription/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return ApiResponse<null>
     */
    public function renewAcmeSubscriptionWithHttpInfo(
        int $acmeSubscriptionId,
        \RealtimeRegister\Model\RenewACMESubscriptionCommand $command,
    ): ApiResponse {
        return $this->send('renewAcmeSubscription', $this->renewAcmeSubscriptionRequest($acmeSubscriptionId, $command));
    }

    /**
     * renewAcmeSubscription(), sent without waiting: the promise resolves to what renewAcmeSubscription()
     * returns - its isAsync() is the api's 202, not how this method was called,
     * and rejects with the exception it throws.
     *
     * @param int $acmeSubscriptionId The ID of the ACME subscription
     * @param \RealtimeRegister\Model\RenewACMESubscriptionCommand $command
     * @link https://realtimeregister.com/docs/api/acme/renewAcmeSubscription/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function renewAcmeSubscriptionAsync(
        int $acmeSubscriptionId,
        \RealtimeRegister\Model\RenewACMESubscriptionCommand $command,
    ): PromiseInterface {
        return $this->sendAsync('renewAcmeSubscription', $this->renewAcmeSubscriptionRequest($acmeSubscriptionId, $command))
            ->then(static function (ApiResponse $response) {
                return \RealtimeRegister\ProcessResponse::fromResponse($response);
            });
    }

    /**
     * renewAcmeSubscriptionWithHttpInfo(), sent without waiting: the promise resolves to the ApiResponse.
     *
     * @param int $acmeSubscriptionId The ID of the ACME subscription
     * @param \RealtimeRegister\Model\RenewACMESubscriptionCommand $command
     * @link https://realtimeregister.com/docs/api/acme/renewAcmeSubscription/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function renewAcmeSubscriptionAsyncWithHttpInfo(
        int $acmeSubscriptionId,
        \RealtimeRegister\Model\RenewACMESubscriptionCommand $command,
    ): PromiseInterface {
        return $this->sendAsync('renewAcmeSubscription', $this->renewAcmeSubscriptionRequest($acmeSubscriptionId, $command));
    }

    /**
     * What renewAcmeSubscription() would cost, without performing it: the same request, which the
     * api answers with a quote instead of acting on it.
     *
     * @param int $acmeSubscriptionId The ID of the ACME subscription
     * @param \RealtimeRegister\Model\RenewACMESubscriptionCommand $command
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     */
    public function renewAcmeSubscriptionAsQuote(
        int $acmeSubscriptionId,
        \RealtimeRegister\Model\RenewACMESubscriptionCommand $command,
    ): \RealtimeRegister\Model\QuoteResponse {
        $request = $this->renewAcmeSubscriptionRequest($acmeSubscriptionId, $command);
        $request = $request->withUri(\GuzzleHttp\Psr7\Uri::withQueryValue($request->getUri(), 'quote', 'true'));
        try {
            $response = $this->client->send($request, $this->createHttpClientOption());
        } catch (TransferException $e) {
            throw $this->failure('renewAcmeSubscription', $e);
        }
        return $this->handleResponseWithDataType('\RealtimeRegister\Model\QuoteResponse', $request, $response)->getData();
    }

    /**
     * The request of renewAcmeSubscription, every parameter of the operation included.
     *
     * @throws InvalidArgumentException
     */
    private function renewAcmeSubscriptionRequest(
        int $acmeSubscriptionId,
        \RealtimeRegister\Model\RenewACMESubscriptionCommand $command,
    ): Request {
        ObjectSerializer::refuseUnrecognized($acmeSubscriptionId, $command);
        $resourcePath = '/ssl/acme/{acmeSubscriptionId}/renew';
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';

        $resourcePath = str_replace(
            '{acmeSubscriptionId}',
            ObjectSerializer::toPathValue($acmeSubscriptionId, 'acmeSubscriptionId'),
            $resourcePath
        );

        $headers = [
            'Accept' => HeaderSelector::accept(['application/json', ]),
            'Content-Type' => 'application/json',
        ];
        try {
            $httpBody = json_encode(ObjectSerializer::sanitizeForSerialization($command, '\RealtimeRegister\Model\RenewACMESubscriptionCommand'), JSON_THROW_ON_ERROR);
        } catch (\JsonException $e) {
            throw new InvalidArgumentException('renewAcmeSubscription: the command cannot be written as json: ' . $e->getMessage(), 0, $e);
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
     * Update ACME Subscription
     *
     * Used to update an ACME subscription
     *
     * Starts a process, so the result comes back in a ProcessResponse.
     * getResult() is the decoded body - always null, this command has none.
     * getProcessId() is the `X-Process-Id` that ties the api's notifications and
     * GET /processes/{id} to this call, null when the answer carried none. isAsync() is
     * true when the api answered 202: it accepted the command and a notification follows.
     *
     * @param int $acmeSubscriptionId The ID of the ACME subscription
     * @param \RealtimeRegister\Model\UpdateACMESubscriptionCommand $command
     * @link https://realtimeregister.com/docs/api/acme/updateAcmeSubscription/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return \RealtimeRegister\ProcessResponse<null>
     */
    public function updateAcmeSubscription(
        int $acmeSubscriptionId,
        \RealtimeRegister\Model\UpdateACMESubscriptionCommand $command,
    ): \RealtimeRegister\ProcessResponse {
        $response = $this->send('updateAcmeSubscription', $this->updateAcmeSubscriptionRequest($acmeSubscriptionId, $command));
        // the status and the X-Process-Id say whether and which process runs on: a bare
        // body would drop both, so the plain call keeps them next to it
        return \RealtimeRegister\ProcessResponse::fromResponse($response);
    }

    /**
     * updateAcmeSubscription(), with the status code and the response headers next to the decoded body.
     *
     * @param int $acmeSubscriptionId The ID of the ACME subscription
     * @param \RealtimeRegister\Model\UpdateACMESubscriptionCommand $command
     * @link https://realtimeregister.com/docs/api/acme/updateAcmeSubscription/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return ApiResponse<null>
     */
    public function updateAcmeSubscriptionWithHttpInfo(
        int $acmeSubscriptionId,
        \RealtimeRegister\Model\UpdateACMESubscriptionCommand $command,
    ): ApiResponse {
        return $this->send('updateAcmeSubscription', $this->updateAcmeSubscriptionRequest($acmeSubscriptionId, $command));
    }

    /**
     * updateAcmeSubscription(), sent without waiting: the promise resolves to what updateAcmeSubscription()
     * returns - its isAsync() is the api's 202, not how this method was called,
     * and rejects with the exception it throws.
     *
     * @param int $acmeSubscriptionId The ID of the ACME subscription
     * @param \RealtimeRegister\Model\UpdateACMESubscriptionCommand $command
     * @link https://realtimeregister.com/docs/api/acme/updateAcmeSubscription/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function updateAcmeSubscriptionAsync(
        int $acmeSubscriptionId,
        \RealtimeRegister\Model\UpdateACMESubscriptionCommand $command,
    ): PromiseInterface {
        return $this->sendAsync('updateAcmeSubscription', $this->updateAcmeSubscriptionRequest($acmeSubscriptionId, $command))
            ->then(static function (ApiResponse $response) {
                return \RealtimeRegister\ProcessResponse::fromResponse($response);
            });
    }

    /**
     * updateAcmeSubscriptionWithHttpInfo(), sent without waiting: the promise resolves to the ApiResponse.
     *
     * @param int $acmeSubscriptionId The ID of the ACME subscription
     * @param \RealtimeRegister\Model\UpdateACMESubscriptionCommand $command
     * @link https://realtimeregister.com/docs/api/acme/updateAcmeSubscription/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function updateAcmeSubscriptionAsyncWithHttpInfo(
        int $acmeSubscriptionId,
        \RealtimeRegister\Model\UpdateACMESubscriptionCommand $command,
    ): PromiseInterface {
        return $this->sendAsync('updateAcmeSubscription', $this->updateAcmeSubscriptionRequest($acmeSubscriptionId, $command));
    }

    /**
     * What updateAcmeSubscription() would cost, without performing it: the same request, which the
     * api answers with a quote instead of acting on it.
     *
     * @param int $acmeSubscriptionId The ID of the ACME subscription
     * @param \RealtimeRegister\Model\UpdateACMESubscriptionCommand $command
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     */
    public function updateAcmeSubscriptionAsQuote(
        int $acmeSubscriptionId,
        \RealtimeRegister\Model\UpdateACMESubscriptionCommand $command,
    ): \RealtimeRegister\Model\QuoteResponse {
        $request = $this->updateAcmeSubscriptionRequest($acmeSubscriptionId, $command);
        $request = $request->withUri(\GuzzleHttp\Psr7\Uri::withQueryValue($request->getUri(), 'quote', 'true'));
        try {
            $response = $this->client->send($request, $this->createHttpClientOption());
        } catch (TransferException $e) {
            throw $this->failure('updateAcmeSubscription', $e);
        }
        return $this->handleResponseWithDataType('\RealtimeRegister\Model\QuoteResponse', $request, $response)->getData();
    }

    /**
     * The request of updateAcmeSubscription, every parameter of the operation included.
     *
     * @throws InvalidArgumentException
     */
    private function updateAcmeSubscriptionRequest(
        int $acmeSubscriptionId,
        \RealtimeRegister\Model\UpdateACMESubscriptionCommand $command,
    ): Request {
        ObjectSerializer::refuseUnrecognized($acmeSubscriptionId, $command);
        $resourcePath = '/ssl/acme/{acmeSubscriptionId}/update';
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';

        $resourcePath = str_replace(
            '{acmeSubscriptionId}',
            ObjectSerializer::toPathValue($acmeSubscriptionId, 'acmeSubscriptionId'),
            $resourcePath
        );

        $headers = [
            'Accept' => HeaderSelector::accept(['application/json', ]),
            'Content-Type' => 'application/json',
        ];
        try {
            $httpBody = json_encode(ObjectSerializer::sanitizeForSerialization($command, '\RealtimeRegister\Model\UpdateACMESubscriptionCommand'), JSON_THROW_ON_ERROR);
        } catch (\JsonException $e) {
            throw new InvalidArgumentException('updateAcmeSubscription: the command cannot be written as json: ' . $e->getMessage(), 0, $e);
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
