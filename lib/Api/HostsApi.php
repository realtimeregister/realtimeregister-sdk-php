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
 * The hosts operations of the Realtime Register api: `$client->hosts` of a
 * \RealtimeRegister\RealtimeRegisterClient, which builds it.
 */
class HostsApi
{
    /**
     * What each operation answers, read by answer(): `type`, the type of a 2xx (null when the
     * operation answers none); `success`, the 2xx statuses the spec declares with a type of
     * their own (null for one without a body). An error status needs no table: its body is
     * read by what it says, see error().
     */
    private const RESPONSES = [
        'createHost' => [
            'type' => null,
            'success' => [201 => null, 202 => null, ],
        ],
        'deleteHost' => [
            'type' => null,
            'success' => [200 => null, 202 => null, ],
        ],
        'getHost' => [
            'type' => '\RealtimeRegister\Model\Host',
            'success' => [200 => '\RealtimeRegister\Model\Host', ],
        ],
        'listHosts' => [
            'type' => '\RealtimeRegister\Model\HostsList',
            'success' => [200 => '\RealtimeRegister\Model\HostsList', ],
        ],
        'updateHost' => [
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
     * Create a host
     *
     * Used to create a host
     *
     * Starts a process, so the result comes back in a ProcessResponse.
     * getResult() is the decoded body - always null, this command has none.
     * getProcessId() is the `X-Process-Id` that ties the api's notifications and
     * GET /processes/{id} to this call, null when the answer carried none. isAsync() is
     * true when the api answered 202: it accepted the command and a notification follows.
     *
     * @param string $hostName The host name
     * @param \RealtimeRegister\Model\CreateHostCommand $command
     * @link https://realtimeregister.com/docs/api/hosts/createHost/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return \RealtimeRegister\ProcessResponse<null>
     */
    public function createHost(
        string $hostName,
        \RealtimeRegister\Model\CreateHostCommand $command,
    ): \RealtimeRegister\ProcessResponse {
        $response = $this->send('createHost', $this->createHostRequest($hostName, $command));
        // the status and the X-Process-Id say whether and which process runs on: a bare
        // body would drop both, so the plain call keeps them next to it
        return \RealtimeRegister\ProcessResponse::fromResponse($response);
    }

    /**
     * createHost(), with the status code and the response headers next to the decoded body.
     *
     * @param string $hostName The host name
     * @param \RealtimeRegister\Model\CreateHostCommand $command
     * @link https://realtimeregister.com/docs/api/hosts/createHost/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return ApiResponse<null>
     */
    public function createHostWithHttpInfo(
        string $hostName,
        \RealtimeRegister\Model\CreateHostCommand $command,
    ): ApiResponse {
        return $this->send('createHost', $this->createHostRequest($hostName, $command));
    }

    /**
     * createHost(), sent without waiting: the promise resolves to what createHost()
     * returns - its isAsync() is the api's 202, not how this method was called,
     * and rejects with the exception it throws.
     *
     * @param string $hostName The host name
     * @param \RealtimeRegister\Model\CreateHostCommand $command
     * @link https://realtimeregister.com/docs/api/hosts/createHost/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function createHostAsync(
        string $hostName,
        \RealtimeRegister\Model\CreateHostCommand $command,
    ): PromiseInterface {
        return $this->sendAsync('createHost', $this->createHostRequest($hostName, $command))
            ->then(static function (ApiResponse $response) {
                return \RealtimeRegister\ProcessResponse::fromResponse($response);
            });
    }

    /**
     * createHostWithHttpInfo(), sent without waiting: the promise resolves to the ApiResponse.
     *
     * @param string $hostName The host name
     * @param \RealtimeRegister\Model\CreateHostCommand $command
     * @link https://realtimeregister.com/docs/api/hosts/createHost/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function createHostAsyncWithHttpInfo(
        string $hostName,
        \RealtimeRegister\Model\CreateHostCommand $command,
    ): PromiseInterface {
        return $this->sendAsync('createHost', $this->createHostRequest($hostName, $command));
    }

    /**
     * The request of createHost, every parameter of the operation included.
     *
     * @throws InvalidArgumentException
     */
    private function createHostRequest(
        string $hostName,
        \RealtimeRegister\Model\CreateHostCommand $command,
    ): Request {
        ObjectSerializer::refuseUnrecognized($hostName, $command);
        if (strlen($hostName) > 255) {
            throw new InvalidArgumentException('$hostName of createHost is longer than 255 characters');
        }
        if (strlen($hostName) < 4) {
            throw new InvalidArgumentException('$hostName of createHost is shorter than 4 characters');
        }
        $resourcePath = '/hosts/{hostName}';
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';

        $resourcePath = str_replace(
            '{hostName}',
            ObjectSerializer::toPathValue($hostName, 'hostName'),
            $resourcePath
        );

        $headers = [
            'Accept' => HeaderSelector::accept(['application/json', ]),
            'Content-Type' => 'application/json',
        ];
        try {
            $httpBody = json_encode(ObjectSerializer::sanitizeForSerialization($command, '\RealtimeRegister\Model\CreateHostCommand'), JSON_THROW_ON_ERROR);
        } catch (\JsonException $e) {
            throw new InvalidArgumentException('createHost: the command cannot be written as json: ' . $e->getMessage(), 0, $e);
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
     * Delete host
     *
     * Used to delete a host
     *
     * Starts a process, so the result comes back in a ProcessResponse.
     * getResult() is the decoded body - always null, this command has none.
     * getProcessId() is the `X-Process-Id` that ties the api's notifications and
     * GET /processes/{id} to this call, null when the answer carried none. isAsync() is
     * true when the api answered 202: it accepted the command and a notification follows.
     *
     * @param string $hostName The host name
     * @link https://realtimeregister.com/docs/api/hosts/deleteHost/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return \RealtimeRegister\ProcessResponse<null>
     */
    public function deleteHost(
        string $hostName,
    ): \RealtimeRegister\ProcessResponse {
        $response = $this->send('deleteHost', $this->deleteHostRequest($hostName));
        // the status and the X-Process-Id say whether and which process runs on: a bare
        // body would drop both, so the plain call keeps them next to it
        return \RealtimeRegister\ProcessResponse::fromResponse($response);
    }

    /**
     * deleteHost(), with the status code and the response headers next to the decoded body.
     *
     * @param string $hostName The host name
     * @link https://realtimeregister.com/docs/api/hosts/deleteHost/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return ApiResponse<null>
     */
    public function deleteHostWithHttpInfo(
        string $hostName,
    ): ApiResponse {
        return $this->send('deleteHost', $this->deleteHostRequest($hostName));
    }

    /**
     * deleteHost(), sent without waiting: the promise resolves to what deleteHost()
     * returns - its isAsync() is the api's 202, not how this method was called,
     * and rejects with the exception it throws.
     *
     * @param string $hostName The host name
     * @link https://realtimeregister.com/docs/api/hosts/deleteHost/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function deleteHostAsync(
        string $hostName,
    ): PromiseInterface {
        return $this->sendAsync('deleteHost', $this->deleteHostRequest($hostName))
            ->then(static function (ApiResponse $response) {
                return \RealtimeRegister\ProcessResponse::fromResponse($response);
            });
    }

    /**
     * deleteHostWithHttpInfo(), sent without waiting: the promise resolves to the ApiResponse.
     *
     * @param string $hostName The host name
     * @link https://realtimeregister.com/docs/api/hosts/deleteHost/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function deleteHostAsyncWithHttpInfo(
        string $hostName,
    ): PromiseInterface {
        return $this->sendAsync('deleteHost', $this->deleteHostRequest($hostName));
    }

    /**
     * The request of deleteHost, every parameter of the operation included.
     *
     * @throws InvalidArgumentException
     */
    private function deleteHostRequest(
        string $hostName,
    ): Request {
        ObjectSerializer::refuseUnrecognized($hostName);
        if (strlen($hostName) > 255) {
            throw new InvalidArgumentException('$hostName of deleteHost is longer than 255 characters');
        }
        if (strlen($hostName) < 4) {
            throw new InvalidArgumentException('$hostName of deleteHost is shorter than 4 characters');
        }
        $resourcePath = '/hosts/{hostName}';
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';

        $resourcePath = str_replace(
            '{hostName}',
            ObjectSerializer::toPathValue($hostName, 'hostName'),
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
     * Get host
     *
     * Used to get a host
     *
     * @param string $hostName The host name
     * @link https://realtimeregister.com/docs/api/hosts/getHost/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return \RealtimeRegister\Model\Host
     */
    public function getHost(
        string $hostName,
    ): \RealtimeRegister\Model\Host {
        $response = $this->send('getHost', $this->getHostRequest($hostName, null));
        return $response->getData();
    }

    /**
     * getHost(), with the status code and the response headers next to the decoded body.
     *
     * @param string $hostName The host name
     * @link https://realtimeregister.com/docs/api/hosts/getHost/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return ApiResponse<\RealtimeRegister\Model\Host>
     */
    public function getHostWithHttpInfo(
        string $hostName,
    ): ApiResponse {
        return $this->send('getHost', $this->getHostRequest($hostName, null));
    }

    /**
     * getHost(), sent without waiting: the promise resolves to what getHost()
     * returns,
     * and rejects with the exception it throws.
     *
     * @param string $hostName The host name
     * @link https://realtimeregister.com/docs/api/hosts/getHost/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function getHostAsync(
        string $hostName,
    ): PromiseInterface {
        return $this->sendAsync('getHost', $this->getHostRequest($hostName, null))
            ->then(static function (ApiResponse $response) {
                return $response->getData();
            });
    }

    /**
     * getHostWithHttpInfo(), sent without waiting: the promise resolves to the ApiResponse.
     *
     * @param string $hostName The host name
     * @link https://realtimeregister.com/docs/api/hosts/getHost/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function getHostAsyncWithHttpInfo(
        string $hostName,
    ): PromiseInterface {
        return $this->sendAsync('getHost', $this->getHostRequest($hostName, null));
    }

    /**
     * getHost() with a `fields` selection. The answer holds the selected fields and the
     * ones the api always adds, so it reads as SparseHost: \RealtimeRegister\Model\Host with every
     * property optional. getHost() answers the whole model, its required properties
     * non-null.
     *
     * @param string $hostName The host name
     * @param non-empty-list<\RealtimeRegister\Model\HostFields|\RealtimeRegister\FieldText> $fields the fields to answer with
     * @link https://realtimeregister.com/docs/api/hosts/getHost/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when $fields selects nothing
     */
    public function getHostSparse(
        string $hostName,
        array $fields,
    ): \RealtimeRegister\Model\SparseHost {
        return $this->getHostSparseWithHttpInfo(hostName: $hostName, fields: $fields)->getData();
    }

    /**
     * getHostSparse(), with the status code and the response headers.
     *
     * @param string $hostName The host name
     * @param non-empty-list<\RealtimeRegister\Model\HostFields|\RealtimeRegister\FieldText> $fields the fields to answer with
     * @link https://realtimeregister.com/docs/api/hosts/getHost/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when $fields selects nothing
     * @return ApiResponse<\RealtimeRegister\Model\SparseHost>
     */
    public function getHostSparseWithHttpInfo(
        string $hostName,
        array $fields,
    ): ApiResponse {
        if ($fields === []) {
            throw new InvalidArgumentException('getHostSparse requires a fields selection; getHost answers the whole model');
        }
        return $this->send('getHost', $this->getHostRequest($hostName, $fields), '\RealtimeRegister\Model\SparseHost');
    }

    /**
     * The request of getHost, every parameter of the operation included.
     *
     * @throws InvalidArgumentException
     */
    private function getHostRequest(
        string $hostName,
        ?array $fields = null,
    ): Request {
        ObjectSerializer::refuseUnrecognized($hostName, $fields);
        if (strlen($hostName) > 255) {
            throw new InvalidArgumentException('$hostName of getHost is longer than 255 characters');
        }
        if (strlen($hostName) < 4) {
            throw new InvalidArgumentException('$hostName of getHost is shorter than 4 characters');
        }
        $resourcePath = '/hosts/{hostName}';
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';

        $queryParams = \RealtimeRegister\FieldText::addToQuery($queryParams, $fields, \RealtimeRegister\Model\HostFields::class);
        $resourcePath = str_replace(
            '{hostName}',
            ObjectSerializer::toPathValue($hostName, 'hostName'),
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
     * List hosts
     *
     * Used to list and search hosts.
     *
     * The request parameters are expected in the generic listing request format, available filter and order fields are
     * listed below.
     *
     * | Name        | Type      | Sortable |
     * | ----------- | --------- | -------- |
     * | hostName    | String    | ✓        |
     * | domain      | String    | ✓        |
     * | createdDate | Timestamp | ✓        |
     * | updatedDate | Timestamp | ✓        |
     *
     *
     * `$filter` takes the conditions the field handles of
     * \RealtimeRegister\Model\HostFilter make, each sent as one query parameter in the order
     * given, and `$order` the values of \RealtimeRegister\Model\HostOrder.
     *
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\HostFilter>>|null $filter Filtering is used to select a subset of entities. The specific fields that support filtering differ
     * per listing. Specifying multiple filters on the same field is supported.
     *
     * Filter parameters are structured so that the key contains the field to filter and the operator
     * separated by a colon (":") and the value is the value to apply the operator to. The colon and
     * operator are optional and will default to the equal ("eq") operator, the allowed operator types
     * differ per field type.
     *
     * @param list<\RealtimeRegister\Model\HostOrder|\RealtimeRegister\OrderText>|null $order The field to use for ordering, default differs per listing. When prefixed with a minus sign ("-") ordering will be descending. To order by multiple fields, pass them as a comma separated list ("order=-createdDate,domainName"); they are applied in the order they appear. For backwards compatibility the parameter may also be repeated ("order=-createdDate&order=domainName").
     * @param int|null $offset The offset to start at (the api's default: 0)
     * @param int|null $limit The number of entities to request, defaults to 10. A count only query can be done with a limit of 0. (the api's default: 10)
     * @param string|null $q Generic search over all fields
     * @param bool|null $total The default is to return a total count of all matched entities in the result, if this is not necessary it can be omitted with this flag. This will result in a speed improvement (the api's default: true)
     * @link https://realtimeregister.com/docs/api/hosts/listHosts/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return \RealtimeRegister\Model\HostsList
     */
    public function listHosts(
        ?array $filter = null,
        ?array $order = null,
        ?int $offset = null,
        ?int $limit = null,
        ?string $q = null,
        ?bool $total = null,
    ): \RealtimeRegister\Model\HostsList {
        $response = $this->send('listHosts', $this->listHostsRequest($filter, $order, $offset, $limit, null, $q, $total, null));
        return $response->getData();
    }

    /**
     * listHosts(), with the status code and the response headers next to the decoded body.
     *
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\HostFilter>>|null $filter Filtering is used to select a subset of entities. The specific fields that support filtering differ
     * per listing. Specifying multiple filters on the same field is supported.
     *
     * Filter parameters are structured so that the key contains the field to filter and the operator
     * separated by a colon (":") and the value is the value to apply the operator to. The colon and
     * operator are optional and will default to the equal ("eq") operator, the allowed operator types
     * differ per field type.
     *
     * @param list<\RealtimeRegister\Model\HostOrder|\RealtimeRegister\OrderText>|null $order The field to use for ordering, default differs per listing. When prefixed with a minus sign ("-") ordering will be descending. To order by multiple fields, pass them as a comma separated list ("order=-createdDate,domainName"); they are applied in the order they appear. For backwards compatibility the parameter may also be repeated ("order=-createdDate&order=domainName").
     * @param int|null $offset The offset to start at (the api's default: 0)
     * @param int|null $limit The number of entities to request, defaults to 10. A count only query can be done with a limit of 0. (the api's default: 10)
     * @param string|null $q Generic search over all fields
     * @param bool|null $total The default is to return a total count of all matched entities in the result, if this is not necessary it can be omitted with this flag. This will result in a speed improvement (the api's default: true)
     * @link https://realtimeregister.com/docs/api/hosts/listHosts/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return ApiResponse<\RealtimeRegister\Model\HostsList>
     */
    public function listHostsWithHttpInfo(
        ?array $filter = null,
        ?array $order = null,
        ?int $offset = null,
        ?int $limit = null,
        ?string $q = null,
        ?bool $total = null,
    ): ApiResponse {
        return $this->send('listHosts', $this->listHostsRequest($filter, $order, $offset, $limit, null, $q, $total, null));
    }

    /**
     * listHosts(), sent without waiting: the promise resolves to what listHosts()
     * returns,
     * and rejects with the exception it throws.
     *
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\HostFilter>>|null $filter Filtering is used to select a subset of entities. The specific fields that support filtering differ
     * per listing. Specifying multiple filters on the same field is supported.
     *
     * Filter parameters are structured so that the key contains the field to filter and the operator
     * separated by a colon (":") and the value is the value to apply the operator to. The colon and
     * operator are optional and will default to the equal ("eq") operator, the allowed operator types
     * differ per field type.
     *
     * @param list<\RealtimeRegister\Model\HostOrder|\RealtimeRegister\OrderText>|null $order The field to use for ordering, default differs per listing. When prefixed with a minus sign ("-") ordering will be descending. To order by multiple fields, pass them as a comma separated list ("order=-createdDate,domainName"); they are applied in the order they appear. For backwards compatibility the parameter may also be repeated ("order=-createdDate&order=domainName").
     * @param int|null $offset The offset to start at (the api's default: 0)
     * @param int|null $limit The number of entities to request, defaults to 10. A count only query can be done with a limit of 0. (the api's default: 10)
     * @param string|null $q Generic search over all fields
     * @param bool|null $total The default is to return a total count of all matched entities in the result, if this is not necessary it can be omitted with this flag. This will result in a speed improvement (the api's default: true)
     * @link https://realtimeregister.com/docs/api/hosts/listHosts/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function listHostsAsync(
        ?array $filter = null,
        ?array $order = null,
        ?int $offset = null,
        ?int $limit = null,
        ?string $q = null,
        ?bool $total = null,
    ): PromiseInterface {
        return $this->sendAsync('listHosts', $this->listHostsRequest($filter, $order, $offset, $limit, null, $q, $total, null))
            ->then(static function (ApiResponse $response) {
                return $response->getData();
            });
    }

    /**
     * listHostsWithHttpInfo(), sent without waiting: the promise resolves to the ApiResponse.
     *
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\HostFilter>>|null $filter Filtering is used to select a subset of entities. The specific fields that support filtering differ
     * per listing. Specifying multiple filters on the same field is supported.
     *
     * Filter parameters are structured so that the key contains the field to filter and the operator
     * separated by a colon (":") and the value is the value to apply the operator to. The colon and
     * operator are optional and will default to the equal ("eq") operator, the allowed operator types
     * differ per field type.
     *
     * @param list<\RealtimeRegister\Model\HostOrder|\RealtimeRegister\OrderText>|null $order The field to use for ordering, default differs per listing. When prefixed with a minus sign ("-") ordering will be descending. To order by multiple fields, pass them as a comma separated list ("order=-createdDate,domainName"); they are applied in the order they appear. For backwards compatibility the parameter may also be repeated ("order=-createdDate&order=domainName").
     * @param int|null $offset The offset to start at (the api's default: 0)
     * @param int|null $limit The number of entities to request, defaults to 10. A count only query can be done with a limit of 0. (the api's default: 10)
     * @param string|null $q Generic search over all fields
     * @param bool|null $total The default is to return a total count of all matched entities in the result, if this is not necessary it can be omitted with this flag. This will result in a speed improvement (the api's default: true)
     * @link https://realtimeregister.com/docs/api/hosts/listHosts/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function listHostsAsyncWithHttpInfo(
        ?array $filter = null,
        ?array $order = null,
        ?int $offset = null,
        ?int $limit = null,
        ?string $q = null,
        ?bool $total = null,
    ): PromiseInterface {
        return $this->sendAsync('listHosts', $this->listHostsRequest($filter, $order, $offset, $limit, null, $q, $total, null));
    }

    /**
     * listHosts() with a `fields` selection. The answer holds the selected fields and the
     * ones the api always adds, so it reads as SparseHostsList: \RealtimeRegister\Model\HostsList with every
     * property optional. listHosts() answers the whole model, its required properties
     * non-null.
     *
     * @param non-empty-list<\RealtimeRegister\Model\HostFields|\RealtimeRegister\FieldText> $fields the fields to answer with
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\HostFilter>>|null $filter Filtering is used to select a subset of entities. The specific fields that support filtering differ
     * per listing. Specifying multiple filters on the same field is supported.
     *
     * Filter parameters are structured so that the key contains the field to filter and the operator
     * separated by a colon (":") and the value is the value to apply the operator to. The colon and
     * operator are optional and will default to the equal ("eq") operator, the allowed operator types
     * differ per field type.
     *
     * @param list<\RealtimeRegister\Model\HostOrder|\RealtimeRegister\OrderText>|null $order The field to use for ordering, default differs per listing. When prefixed with a minus sign ("-") ordering will be descending. To order by multiple fields, pass them as a comma separated list ("order=-createdDate,domainName"); they are applied in the order they appear. For backwards compatibility the parameter may also be repeated ("order=-createdDate&order=domainName").
     * @param int|null $offset The offset to start at (the api's default: 0)
     * @param int|null $limit The number of entities to request, defaults to 10. A count only query can be done with a limit of 0. (the api's default: 10)
     * @param string|null $q Generic search over all fields
     * @param bool|null $total The default is to return a total count of all matched entities in the result, if this is not necessary it can be omitted with this flag. This will result in a speed improvement (the api's default: true)
     * @link https://realtimeregister.com/docs/api/hosts/listHosts/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when $fields selects nothing
     */
    public function listHostsSparse(
        array $fields,
        ?array $filter = null,
        ?array $order = null,
        ?int $offset = null,
        ?int $limit = null,
        ?string $q = null,
        ?bool $total = null,
    ): \RealtimeRegister\Model\SparseHostsList {
        return $this->listHostsSparseWithHttpInfo(filter: $filter, order: $order, offset: $offset, limit: $limit, fields: $fields, q: $q, total: $total, )->getData();
    }

    /**
     * listHostsSparse(), with the status code and the response headers.
     *
     * @param non-empty-list<\RealtimeRegister\Model\HostFields|\RealtimeRegister\FieldText> $fields the fields to answer with
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\HostFilter>>|null $filter Filtering is used to select a subset of entities. The specific fields that support filtering differ
     * per listing. Specifying multiple filters on the same field is supported.
     *
     * Filter parameters are structured so that the key contains the field to filter and the operator
     * separated by a colon (":") and the value is the value to apply the operator to. The colon and
     * operator are optional and will default to the equal ("eq") operator, the allowed operator types
     * differ per field type.
     *
     * @param list<\RealtimeRegister\Model\HostOrder|\RealtimeRegister\OrderText>|null $order The field to use for ordering, default differs per listing. When prefixed with a minus sign ("-") ordering will be descending. To order by multiple fields, pass them as a comma separated list ("order=-createdDate,domainName"); they are applied in the order they appear. For backwards compatibility the parameter may also be repeated ("order=-createdDate&order=domainName").
     * @param int|null $offset The offset to start at (the api's default: 0)
     * @param int|null $limit The number of entities to request, defaults to 10. A count only query can be done with a limit of 0. (the api's default: 10)
     * @param string|null $q Generic search over all fields
     * @param bool|null $total The default is to return a total count of all matched entities in the result, if this is not necessary it can be omitted with this flag. This will result in a speed improvement (the api's default: true)
     * @link https://realtimeregister.com/docs/api/hosts/listHosts/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when $fields selects nothing
     * @return ApiResponse<\RealtimeRegister\Model\SparseHostsList>
     */
    public function listHostsSparseWithHttpInfo(
        array $fields,
        ?array $filter = null,
        ?array $order = null,
        ?int $offset = null,
        ?int $limit = null,
        ?string $q = null,
        ?bool $total = null,
    ): ApiResponse {
        if ($fields === []) {
            throw new InvalidArgumentException('listHostsSparse requires a fields selection; listHosts answers the whole model');
        }
        return $this->send('listHosts', $this->listHostsRequest($filter, $order, $offset, $limit, $fields, $q, $total, null), '\RealtimeRegister\Model\SparseHostsList');
    }

    /**
     * How many records listHosts() matches, without reading any: `$filter` and `$q`
     * select them as they do on the listing. It asks with `limit=0`, which the api answers
     * with the count alone.
     *
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\HostFilter>>|null $filter
     * @param string|null $q generic search over all fields
     *
     * @throws ApiException on an error status, or an answer that holds no total
     */
    public function countHosts(?array $filter = null, ?string $q = null): int
    {
        $listing = $this->listHosts(filter: $filter, q: $q, limit: 0);
        $total = $listing->getPagination()->getTotal();
        if ($total === null) {
            throw new ApiException("listHosts: the api's answer to a count holds no total");
        }
        return $total;
    }

    /**
     * Every page of listHosts(), fetched one at a time as the loop asks for the next.
     * `$offset` is where the walk starts and `$limit` the page size; the other arguments are
     * listHosts()'s. The walk ends on a short or empty page, or at the total.
     *
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\HostFilter>>|null $filter Filtering is used to select a subset of entities. The specific fields that support filtering differ
     * per listing. Specifying multiple filters on the same field is supported.
     *
     * Filter parameters are structured so that the key contains the field to filter and the operator
     * separated by a colon (":") and the value is the value to apply the operator to. The colon and
     * operator are optional and will default to the equal ("eq") operator, the allowed operator types
     * differ per field type.
     *
     * @param list<\RealtimeRegister\Model\HostOrder|\RealtimeRegister\OrderText>|null $order The field to use for ordering, default differs per listing. When prefixed with a minus sign ("-") ordering will be descending. To order by multiple fields, pass them as a comma separated list ("order=-createdDate,domainName"); they are applied in the order they appear. For backwards compatibility the parameter may also be repeated ("order=-createdDate&order=domainName").
     * @param int|null $offset The offset to start at (the api's default: 0)
     * @param int|null $limit The number of entities to request, defaults to 10. A count only query can be done with a limit of 0. (the api's default: 10)
     * @param string|null $q Generic search over all fields
     * @param bool|null $total The default is to return a total count of all matched entities in the result, if this is not necessary it can be omitted with this flag. This will result in a speed improvement (the api's default: true)
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @return \Generator<int, \RealtimeRegister\Page<\RealtimeRegister\Model\Host>>
     */
    public function listHostsPages(
        ?array $filter = null,
        ?array $order = null,
        ?int $offset = null,
        ?int $limit = null,
        ?string $q = null,
        ?bool $total = null,
    ): \Generator {
        $arguments = ['filter' => $filter, 'order' => $order, 'offset' => $offset, 'limit' => $limit, 'q' => $q, 'total' => $total, ];
        yield from \RealtimeRegister\Pagination::paginate(fn (array $parameters) => $this->listHosts(...$parameters), $arguments);
    }

    /**
     * Every Host of every page of listHosts(), one at a time: the pages of
     * listHostsPages(), flattened.
     *
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\HostFilter>>|null $filter Filtering is used to select a subset of entities. The specific fields that support filtering differ
     * per listing. Specifying multiple filters on the same field is supported.
     *
     * Filter parameters are structured so that the key contains the field to filter and the operator
     * separated by a colon (":") and the value is the value to apply the operator to. The colon and
     * operator are optional and will default to the equal ("eq") operator, the allowed operator types
     * differ per field type.
     *
     * @param list<\RealtimeRegister\Model\HostOrder|\RealtimeRegister\OrderText>|null $order The field to use for ordering, default differs per listing. When prefixed with a minus sign ("-") ordering will be descending. To order by multiple fields, pass them as a comma separated list ("order=-createdDate,domainName"); they are applied in the order they appear. For backwards compatibility the parameter may also be repeated ("order=-createdDate&order=domainName").
     * @param int|null $offset The offset to start at (the api's default: 0)
     * @param int|null $limit The number of entities to request, defaults to 10. A count only query can be done with a limit of 0. (the api's default: 10)
     * @param string|null $q Generic search over all fields
     * @param bool|null $total The default is to return a total count of all matched entities in the result, if this is not necessary it can be omitted with this flag. This will result in a speed improvement (the api's default: true)
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @return \Generator<int, \RealtimeRegister\Model\Host>
     */
    public function listHostsAll(
        ?array $filter = null,
        ?array $order = null,
        ?int $offset = null,
        ?int $limit = null,
        ?string $q = null,
        ?bool $total = null,
    ): \Generator {
        foreach ($this->listHostsPages(filter: $filter, order: $order, offset: $offset, limit: $limit, q: $q, total: $total, ) as $page) {
            // yielded one by one, so the keys run on across pages: iterator_to_array() keeps them all
            foreach ($page as $entity) {
                yield $entity;
            }
        }
    }

    /**
     * Every record listHosts() matches, in one request, its rows read off the response
     * one at a time as the loop asks for them - the body is never held whole. A row holds the
     * identifying fields and the ones `$fields` selects, so it is a SparseHost.
     *
     * The api answers an export as one snapshot, where walking the pages can see a record
     * twice or miss one that moved while it walked.
     *
     * @param non-empty-list<\RealtimeRegister\Model\HostFields|\RealtimeRegister\FieldText> $fields the fields each row holds
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\HostFilter>>|null $filter
     * @param list<\RealtimeRegister\Model\HostOrder|\RealtimeRegister\OrderText>|null $order
     * @param string|null $q generic search over all fields
     *
     * @throws ApiException on an error status, or an answer that ends before the export does
     *     or holds a row that is not json; a TransportException when no answer came back, or
     *     the connection closed before the whole export did
     * @throws InvalidArgumentException when $fields selects nothing
     * @return \Generator<int, \RealtimeRegister\Model\SparseHost>
     */
    public function exportHosts(array $fields, ?array $filter = null, ?array $order = null, ?string $q = null): \Generator
    {
        if ($fields === []) {
            throw new InvalidArgumentException('exportHosts requires a fields selection');
        }
        yield from $this->streamExport(
            'listHosts',
            $this->listHostsRequest(filter: $filter, order: $order, fields: $fields, q: $q, export: true),
            '\RealtimeRegister\Model\SparseHost'
        );
    }

    /**
     * Every record listHosts() matches, in one request, written to `$sink` as it arrives:
     * no model, nothing held whole, the bytes exactly what the api sent. For putting an export
     * on disk or through a pipe.
     *
     * @param resource $sink a writable stream: an fopen() handle, php://temp, php://stdout
     * @param list<\RealtimeRegister\Model\HostFields|\RealtimeRegister\FieldText>|null $fields what each row holds besides the identifying fields
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\HostFilter>>|null $filter
     * @param list<\RealtimeRegister\Model\HostOrder|\RealtimeRegister\OrderText>|null $order
     * @param string|null $q generic search over all fields
     *
     * @throws ApiException on an error status; a TransportException when no answer came back,
     *     or the connection closed before the whole export did
     * @throws \RuntimeException when $sink refuses a write
     * @return int the number of bytes written
     */
    public function exportHostsTo($sink, ?array $fields = null, ?array $filter = null, ?array $order = null, ?string $q = null): int
    {
        return $this->copyExport(
            'listHosts',
            $sink,
            $this->listHostsRequest(filter: $filter, order: $order, fields: $fields, q: $q, export: true)
        );
    }

    /**
     * The request of listHosts, every parameter of the operation included.
     *
     * @throws InvalidArgumentException
     */
    private function listHostsRequest(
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
            throw new InvalidArgumentException('$offset of listHosts must be at least 0');
        }
        if ($limit !== null && $limit > 250) {
            throw new InvalidArgumentException('$limit of listHosts must be at most 250');
        }
        if ($limit !== null && $limit < 0) {
            throw new InvalidArgumentException('$limit of listHosts must be at least 0');
        }
        $resourcePath = '/hosts';
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';

        // filter conditions: one query pair each, in the order given - a repeated key repeats
        $queryParams = \RealtimeRegister\Filter::addToQuery($queryParams, $filter, \RealtimeRegister\Model\HostFilter::class);
        // the fields in the order given, comma separated: the form the api documents
        $queryParams = \RealtimeRegister\OrderText::addToQuery($queryParams, $order, \RealtimeRegister\Model\HostOrder::class);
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
        $queryParams = \RealtimeRegister\FieldText::addToQuery($queryParams, $fields, \RealtimeRegister\Model\HostFields::class);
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
     * Update host
     *
     * Used to update a host.
     *
     * Starts a process, so the result comes back in a ProcessResponse.
     * getResult() is the decoded body - always null, this command has none.
     * getProcessId() is the `X-Process-Id` that ties the api's notifications and
     * GET /processes/{id} to this call, null when the answer carried none. isAsync() is
     * true when the api answered 202: it accepted the command and a notification follows.
     *
     * @param string $hostName The host name
     * @param \RealtimeRegister\Model\UpdateHostCommand $command
     * @link https://realtimeregister.com/docs/api/hosts/updateHost/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return \RealtimeRegister\ProcessResponse<null>
     */
    public function updateHost(
        string $hostName,
        \RealtimeRegister\Model\UpdateHostCommand $command,
    ): \RealtimeRegister\ProcessResponse {
        $response = $this->send('updateHost', $this->updateHostRequest($hostName, $command));
        // the status and the X-Process-Id say whether and which process runs on: a bare
        // body would drop both, so the plain call keeps them next to it
        return \RealtimeRegister\ProcessResponse::fromResponse($response);
    }

    /**
     * updateHost(), with the status code and the response headers next to the decoded body.
     *
     * @param string $hostName The host name
     * @param \RealtimeRegister\Model\UpdateHostCommand $command
     * @link https://realtimeregister.com/docs/api/hosts/updateHost/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return ApiResponse<null>
     */
    public function updateHostWithHttpInfo(
        string $hostName,
        \RealtimeRegister\Model\UpdateHostCommand $command,
    ): ApiResponse {
        return $this->send('updateHost', $this->updateHostRequest($hostName, $command));
    }

    /**
     * updateHost(), sent without waiting: the promise resolves to what updateHost()
     * returns - its isAsync() is the api's 202, not how this method was called,
     * and rejects with the exception it throws.
     *
     * @param string $hostName The host name
     * @param \RealtimeRegister\Model\UpdateHostCommand $command
     * @link https://realtimeregister.com/docs/api/hosts/updateHost/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function updateHostAsync(
        string $hostName,
        \RealtimeRegister\Model\UpdateHostCommand $command,
    ): PromiseInterface {
        return $this->sendAsync('updateHost', $this->updateHostRequest($hostName, $command))
            ->then(static function (ApiResponse $response) {
                return \RealtimeRegister\ProcessResponse::fromResponse($response);
            });
    }

    /**
     * updateHostWithHttpInfo(), sent without waiting: the promise resolves to the ApiResponse.
     *
     * @param string $hostName The host name
     * @param \RealtimeRegister\Model\UpdateHostCommand $command
     * @link https://realtimeregister.com/docs/api/hosts/updateHost/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function updateHostAsyncWithHttpInfo(
        string $hostName,
        \RealtimeRegister\Model\UpdateHostCommand $command,
    ): PromiseInterface {
        return $this->sendAsync('updateHost', $this->updateHostRequest($hostName, $command));
    }

    /**
     * The request of updateHost, every parameter of the operation included.
     *
     * @throws InvalidArgumentException
     */
    private function updateHostRequest(
        string $hostName,
        \RealtimeRegister\Model\UpdateHostCommand $command,
    ): Request {
        ObjectSerializer::refuseUnrecognized($hostName, $command);
        if (strlen($hostName) > 255) {
            throw new InvalidArgumentException('$hostName of updateHost is longer than 255 characters');
        }
        if (strlen($hostName) < 4) {
            throw new InvalidArgumentException('$hostName of updateHost is shorter than 4 characters');
        }
        $resourcePath = '/hosts/{hostName}/update';
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';

        $resourcePath = str_replace(
            '{hostName}',
            ObjectSerializer::toPathValue($hostName, 'hostName'),
            $resourcePath
        );

        $headers = [
            'Accept' => HeaderSelector::accept(['application/json', ]),
            'Content-Type' => 'application/json',
        ];
        try {
            $httpBody = json_encode(ObjectSerializer::sanitizeForSerialization($command, '\RealtimeRegister\Model\UpdateHostCommand'), JSON_THROW_ON_ERROR);
        } catch (\JsonException $e) {
            throw new InvalidArgumentException('updateHost: the command cannot be written as json: ' . $e->getMessage(), 0, $e);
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
