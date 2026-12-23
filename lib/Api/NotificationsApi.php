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
 * The notifications operations of the Realtime Register api: `$client->notifications` of a
 * \RealtimeRegister\RealtimeRegisterClient, which builds it.
 */
class NotificationsApi
{
    /**
     * What each operation answers, read by answer(): `type`, the type of a 2xx (null when the
     * operation answers none); `success`, the 2xx statuses the spec declares with a type of
     * their own (null for one without a body). An error status needs no table: its body is
     * read by what it says, see error().
     */
    private const RESPONSES = [
        'ackNotification' => [
            'type' => null,
            'success' => [200 => null, ],
        ],
        'getNotification' => [
            'type' => '\RealtimeRegister\Model\Notification',
            'success' => [200 => '\RealtimeRegister\Model\Notification', ],
        ],
        'listNotifications' => [
            'type' => '\RealtimeRegister\Model\NotificationsList',
            'success' => [200 => '\RealtimeRegister\Model\NotificationsList', ],
        ],
        'pollNotification' => [
            'type' => '\RealtimeRegister\Model\NotificationPoll',
            'success' => [200 => '\RealtimeRegister\Model\NotificationPoll', ],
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
     * Acknowledge notification
     *
     * Used to ack a single notification
     *
     * @param int $id The ID of the notification
     * @link https://realtimeregister.com/docs/api/notifications/ackNotification/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return void
     */
    public function ackNotification(
        int $id,
    ): void {
        $response = $this->send('ackNotification', $this->ackNotificationRequest($id));
    }

    /**
     * ackNotification(), with the status code and the response headers next to the decoded body.
     *
     * @param int $id The ID of the notification
     * @link https://realtimeregister.com/docs/api/notifications/ackNotification/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return ApiResponse<null>
     */
    public function ackNotificationWithHttpInfo(
        int $id,
    ): ApiResponse {
        return $this->send('ackNotification', $this->ackNotificationRequest($id));
    }

    /**
     * ackNotification(), sent without waiting: the promise resolves to what ackNotification()
     * returns,
     * and rejects with the exception it throws.
     *
     * @param int $id The ID of the notification
     * @link https://realtimeregister.com/docs/api/notifications/ackNotification/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function ackNotificationAsync(
        int $id,
    ): PromiseInterface {
        return $this->sendAsync('ackNotification', $this->ackNotificationRequest($id))
            ->then(static function (ApiResponse $response) {
                return $response->getData();
            });
    }

    /**
     * ackNotificationWithHttpInfo(), sent without waiting: the promise resolves to the ApiResponse.
     *
     * @param int $id The ID of the notification
     * @link https://realtimeregister.com/docs/api/notifications/ackNotification/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function ackNotificationAsyncWithHttpInfo(
        int $id,
    ): PromiseInterface {
        return $this->sendAsync('ackNotification', $this->ackNotificationRequest($id));
    }

    /**
     * The request of ackNotification, every parameter of the operation included.
     *
     * @throws InvalidArgumentException
     */
    private function ackNotificationRequest(
        int $id,
    ): Request {
        ObjectSerializer::refuseUnrecognized($id);
        $resourcePath = '/customers/{customer}/notifications/{id}/ack';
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
            '{id}',
            ObjectSerializer::toPathValue($id, 'id'),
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
     * Get notification
     *
     * Used to retrieve a single notification
     *
     * @param int $id The ID of the notification
     * @link https://realtimeregister.com/docs/api/notifications/getNotification/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return \RealtimeRegister\Model\Notification
     */
    public function getNotification(
        int $id,
    ): \RealtimeRegister\Model\Notification {
        $response = $this->send('getNotification', $this->getNotificationRequest($id, null));
        return $response->getData();
    }

    /**
     * getNotification(), with the status code and the response headers next to the decoded body.
     *
     * @param int $id The ID of the notification
     * @link https://realtimeregister.com/docs/api/notifications/getNotification/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return ApiResponse<\RealtimeRegister\Model\Notification>
     */
    public function getNotificationWithHttpInfo(
        int $id,
    ): ApiResponse {
        return $this->send('getNotification', $this->getNotificationRequest($id, null));
    }

    /**
     * getNotification(), sent without waiting: the promise resolves to what getNotification()
     * returns,
     * and rejects with the exception it throws.
     *
     * @param int $id The ID of the notification
     * @link https://realtimeregister.com/docs/api/notifications/getNotification/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function getNotificationAsync(
        int $id,
    ): PromiseInterface {
        return $this->sendAsync('getNotification', $this->getNotificationRequest($id, null))
            ->then(static function (ApiResponse $response) {
                return $response->getData();
            });
    }

    /**
     * getNotificationWithHttpInfo(), sent without waiting: the promise resolves to the ApiResponse.
     *
     * @param int $id The ID of the notification
     * @link https://realtimeregister.com/docs/api/notifications/getNotification/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function getNotificationAsyncWithHttpInfo(
        int $id,
    ): PromiseInterface {
        return $this->sendAsync('getNotification', $this->getNotificationRequest($id, null));
    }

    /**
     * getNotification() with a `fields` selection. The answer holds the selected fields and the
     * ones the api always adds, so it reads as SparseNotification: \RealtimeRegister\Model\Notification with every
     * property optional. getNotification() answers the whole model, its required properties
     * non-null.
     *
     * @param int $id The ID of the notification
     * @param non-empty-list<\RealtimeRegister\Model\NotificationFields|\RealtimeRegister\FieldText> $fields the fields to answer with
     * @link https://realtimeregister.com/docs/api/notifications/getNotification/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when $fields selects nothing
     */
    public function getNotificationSparse(
        int $id,
        array $fields,
    ): \RealtimeRegister\Model\SparseNotification {
        return $this->getNotificationSparseWithHttpInfo(id: $id, fields: $fields)->getData();
    }

    /**
     * getNotificationSparse(), with the status code and the response headers.
     *
     * @param int $id The ID of the notification
     * @param non-empty-list<\RealtimeRegister\Model\NotificationFields|\RealtimeRegister\FieldText> $fields the fields to answer with
     * @link https://realtimeregister.com/docs/api/notifications/getNotification/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when $fields selects nothing
     * @return ApiResponse<\RealtimeRegister\Model\SparseNotification>
     */
    public function getNotificationSparseWithHttpInfo(
        int $id,
        array $fields,
    ): ApiResponse {
        if ($fields === []) {
            throw new InvalidArgumentException('getNotificationSparse requires a fields selection; getNotification answers the whole model');
        }
        return $this->send('getNotification', $this->getNotificationRequest($id, $fields), '\RealtimeRegister\Model\SparseNotification');
    }

    /**
     * The request of getNotification, every parameter of the operation included.
     *
     * @throws InvalidArgumentException
     */
    private function getNotificationRequest(
        int $id,
        ?array $fields = null,
    ): Request {
        ObjectSerializer::refuseUnrecognized($id, $fields);
        $resourcePath = '/customers/{customer}/notifications/{id}';
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';

        $queryParams = \RealtimeRegister\FieldText::addToQuery($queryParams, $fields, \RealtimeRegister\Model\NotificationFields::class);
        // the customer is the client's, not an argument: the `{customer}` segment is filled
        // in here, encoded as every path segment is
        $resourcePath = str_replace(
            '{' . 'customer' . '}',
            ObjectSerializer::toPathValue($this->config->requireCustomer(), 'customer'),
            $resourcePath
        );
        $resourcePath = str_replace(
            '{id}',
            ObjectSerializer::toPathValue($id, 'id'),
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
     * List notifications
     *
     * Used to list and search notifications.
     *
     * The request parameters are expected in the generic listing request format, available filter and order fields are
     * listed below.
     *
     * | Name             | Type      | Sortable |
     * | ---------------- | --------- | -------- |
     * | eventType        | String    | ✓        |
     * | notificationType | String    | ✓        |
     * | id               | Integer   | ✓        |
     * | process          | Integer   | ✓        |
     * | fireDate         | Timestamp | ✓        |
     * | readDate         | Timestamp | ✓        |
     * | acknowledgeDate  | Timestamp | ✓        |
     * | message          | String    | ✓        |
     * | reason           | String    | ✓        |
     * | isAsync          | Boolean   | ✓        |
     *
     *
     * `$filter` takes the conditions the field handles of
     * \RealtimeRegister\Model\NotificationFilter make, each sent as one query parameter in the order
     * given, and `$order` the values of \RealtimeRegister\Model\NotificationOrder.
     *
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\NotificationFilter>>|null $filter Filtering is used to select a subset of entities. The specific fields that support filtering differ
     * per listing. Specifying multiple filters on the same field is supported.
     *
     * Filter parameters are structured so that the key contains the field to filter and the operator
     * separated by a colon (":") and the value is the value to apply the operator to. The colon and
     * operator are optional and will default to the equal ("eq") operator, the allowed operator types
     * differ per field type.
     *
     * @param list<\RealtimeRegister\Model\NotificationOrder|\RealtimeRegister\OrderText>|null $order The field to use for ordering, default differs per listing. When prefixed with a minus sign ("-") ordering will be descending. To order by multiple fields, pass them as a comma separated list ("order=-createdDate,domainName"); they are applied in the order they appear. For backwards compatibility the parameter may also be repeated ("order=-createdDate&order=domainName").
     * @param int|null $offset The offset to start at (the api's default: 0)
     * @param int|null $limit The number of entities to request, defaults to 10. A count only query can be done with a limit of 0. (the api's default: 10)
     * @param string|null $q Generic search over all fields
     * @param bool|null $total The default is to return a total count of all matched entities in the result, if this is not necessary it can be omitted with this flag. This will result in a speed improvement (the api's default: true)
     * @link https://realtimeregister.com/docs/api/notifications/listNotifications/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return \RealtimeRegister\Model\NotificationsList
     */
    public function listNotifications(
        ?array $filter = null,
        ?array $order = null,
        ?int $offset = null,
        ?int $limit = null,
        ?string $q = null,
        ?bool $total = null,
    ): \RealtimeRegister\Model\NotificationsList {
        $response = $this->send('listNotifications', $this->listNotificationsRequest($filter, $order, $offset, $limit, null, $q, $total, null));
        return $response->getData();
    }

    /**
     * listNotifications(), with the status code and the response headers next to the decoded body.
     *
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\NotificationFilter>>|null $filter Filtering is used to select a subset of entities. The specific fields that support filtering differ
     * per listing. Specifying multiple filters on the same field is supported.
     *
     * Filter parameters are structured so that the key contains the field to filter and the operator
     * separated by a colon (":") and the value is the value to apply the operator to. The colon and
     * operator are optional and will default to the equal ("eq") operator, the allowed operator types
     * differ per field type.
     *
     * @param list<\RealtimeRegister\Model\NotificationOrder|\RealtimeRegister\OrderText>|null $order The field to use for ordering, default differs per listing. When prefixed with a minus sign ("-") ordering will be descending. To order by multiple fields, pass them as a comma separated list ("order=-createdDate,domainName"); they are applied in the order they appear. For backwards compatibility the parameter may also be repeated ("order=-createdDate&order=domainName").
     * @param int|null $offset The offset to start at (the api's default: 0)
     * @param int|null $limit The number of entities to request, defaults to 10. A count only query can be done with a limit of 0. (the api's default: 10)
     * @param string|null $q Generic search over all fields
     * @param bool|null $total The default is to return a total count of all matched entities in the result, if this is not necessary it can be omitted with this flag. This will result in a speed improvement (the api's default: true)
     * @link https://realtimeregister.com/docs/api/notifications/listNotifications/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return ApiResponse<\RealtimeRegister\Model\NotificationsList>
     */
    public function listNotificationsWithHttpInfo(
        ?array $filter = null,
        ?array $order = null,
        ?int $offset = null,
        ?int $limit = null,
        ?string $q = null,
        ?bool $total = null,
    ): ApiResponse {
        return $this->send('listNotifications', $this->listNotificationsRequest($filter, $order, $offset, $limit, null, $q, $total, null));
    }

    /**
     * listNotifications(), sent without waiting: the promise resolves to what listNotifications()
     * returns,
     * and rejects with the exception it throws.
     *
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\NotificationFilter>>|null $filter Filtering is used to select a subset of entities. The specific fields that support filtering differ
     * per listing. Specifying multiple filters on the same field is supported.
     *
     * Filter parameters are structured so that the key contains the field to filter and the operator
     * separated by a colon (":") and the value is the value to apply the operator to. The colon and
     * operator are optional and will default to the equal ("eq") operator, the allowed operator types
     * differ per field type.
     *
     * @param list<\RealtimeRegister\Model\NotificationOrder|\RealtimeRegister\OrderText>|null $order The field to use for ordering, default differs per listing. When prefixed with a minus sign ("-") ordering will be descending. To order by multiple fields, pass them as a comma separated list ("order=-createdDate,domainName"); they are applied in the order they appear. For backwards compatibility the parameter may also be repeated ("order=-createdDate&order=domainName").
     * @param int|null $offset The offset to start at (the api's default: 0)
     * @param int|null $limit The number of entities to request, defaults to 10. A count only query can be done with a limit of 0. (the api's default: 10)
     * @param string|null $q Generic search over all fields
     * @param bool|null $total The default is to return a total count of all matched entities in the result, if this is not necessary it can be omitted with this flag. This will result in a speed improvement (the api's default: true)
     * @link https://realtimeregister.com/docs/api/notifications/listNotifications/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function listNotificationsAsync(
        ?array $filter = null,
        ?array $order = null,
        ?int $offset = null,
        ?int $limit = null,
        ?string $q = null,
        ?bool $total = null,
    ): PromiseInterface {
        return $this->sendAsync('listNotifications', $this->listNotificationsRequest($filter, $order, $offset, $limit, null, $q, $total, null))
            ->then(static function (ApiResponse $response) {
                return $response->getData();
            });
    }

    /**
     * listNotificationsWithHttpInfo(), sent without waiting: the promise resolves to the ApiResponse.
     *
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\NotificationFilter>>|null $filter Filtering is used to select a subset of entities. The specific fields that support filtering differ
     * per listing. Specifying multiple filters on the same field is supported.
     *
     * Filter parameters are structured so that the key contains the field to filter and the operator
     * separated by a colon (":") and the value is the value to apply the operator to. The colon and
     * operator are optional and will default to the equal ("eq") operator, the allowed operator types
     * differ per field type.
     *
     * @param list<\RealtimeRegister\Model\NotificationOrder|\RealtimeRegister\OrderText>|null $order The field to use for ordering, default differs per listing. When prefixed with a minus sign ("-") ordering will be descending. To order by multiple fields, pass them as a comma separated list ("order=-createdDate,domainName"); they are applied in the order they appear. For backwards compatibility the parameter may also be repeated ("order=-createdDate&order=domainName").
     * @param int|null $offset The offset to start at (the api's default: 0)
     * @param int|null $limit The number of entities to request, defaults to 10. A count only query can be done with a limit of 0. (the api's default: 10)
     * @param string|null $q Generic search over all fields
     * @param bool|null $total The default is to return a total count of all matched entities in the result, if this is not necessary it can be omitted with this flag. This will result in a speed improvement (the api's default: true)
     * @link https://realtimeregister.com/docs/api/notifications/listNotifications/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function listNotificationsAsyncWithHttpInfo(
        ?array $filter = null,
        ?array $order = null,
        ?int $offset = null,
        ?int $limit = null,
        ?string $q = null,
        ?bool $total = null,
    ): PromiseInterface {
        return $this->sendAsync('listNotifications', $this->listNotificationsRequest($filter, $order, $offset, $limit, null, $q, $total, null));
    }

    /**
     * listNotifications() with a `fields` selection. The answer holds the selected fields and the
     * ones the api always adds, so it reads as SparseNotificationsList: \RealtimeRegister\Model\NotificationsList with every
     * property optional. listNotifications() answers the whole model, its required properties
     * non-null.
     *
     * @param non-empty-list<\RealtimeRegister\Model\NotificationFields|\RealtimeRegister\FieldText> $fields the fields to answer with
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\NotificationFilter>>|null $filter Filtering is used to select a subset of entities. The specific fields that support filtering differ
     * per listing. Specifying multiple filters on the same field is supported.
     *
     * Filter parameters are structured so that the key contains the field to filter and the operator
     * separated by a colon (":") and the value is the value to apply the operator to. The colon and
     * operator are optional and will default to the equal ("eq") operator, the allowed operator types
     * differ per field type.
     *
     * @param list<\RealtimeRegister\Model\NotificationOrder|\RealtimeRegister\OrderText>|null $order The field to use for ordering, default differs per listing. When prefixed with a minus sign ("-") ordering will be descending. To order by multiple fields, pass them as a comma separated list ("order=-createdDate,domainName"); they are applied in the order they appear. For backwards compatibility the parameter may also be repeated ("order=-createdDate&order=domainName").
     * @param int|null $offset The offset to start at (the api's default: 0)
     * @param int|null $limit The number of entities to request, defaults to 10. A count only query can be done with a limit of 0. (the api's default: 10)
     * @param string|null $q Generic search over all fields
     * @param bool|null $total The default is to return a total count of all matched entities in the result, if this is not necessary it can be omitted with this flag. This will result in a speed improvement (the api's default: true)
     * @link https://realtimeregister.com/docs/api/notifications/listNotifications/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when $fields selects nothing
     */
    public function listNotificationsSparse(
        array $fields,
        ?array $filter = null,
        ?array $order = null,
        ?int $offset = null,
        ?int $limit = null,
        ?string $q = null,
        ?bool $total = null,
    ): \RealtimeRegister\Model\SparseNotificationsList {
        return $this->listNotificationsSparseWithHttpInfo(filter: $filter, order: $order, offset: $offset, limit: $limit, fields: $fields, q: $q, total: $total, )->getData();
    }

    /**
     * listNotificationsSparse(), with the status code and the response headers.
     *
     * @param non-empty-list<\RealtimeRegister\Model\NotificationFields|\RealtimeRegister\FieldText> $fields the fields to answer with
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\NotificationFilter>>|null $filter Filtering is used to select a subset of entities. The specific fields that support filtering differ
     * per listing. Specifying multiple filters on the same field is supported.
     *
     * Filter parameters are structured so that the key contains the field to filter and the operator
     * separated by a colon (":") and the value is the value to apply the operator to. The colon and
     * operator are optional and will default to the equal ("eq") operator, the allowed operator types
     * differ per field type.
     *
     * @param list<\RealtimeRegister\Model\NotificationOrder|\RealtimeRegister\OrderText>|null $order The field to use for ordering, default differs per listing. When prefixed with a minus sign ("-") ordering will be descending. To order by multiple fields, pass them as a comma separated list ("order=-createdDate,domainName"); they are applied in the order they appear. For backwards compatibility the parameter may also be repeated ("order=-createdDate&order=domainName").
     * @param int|null $offset The offset to start at (the api's default: 0)
     * @param int|null $limit The number of entities to request, defaults to 10. A count only query can be done with a limit of 0. (the api's default: 10)
     * @param string|null $q Generic search over all fields
     * @param bool|null $total The default is to return a total count of all matched entities in the result, if this is not necessary it can be omitted with this flag. This will result in a speed improvement (the api's default: true)
     * @link https://realtimeregister.com/docs/api/notifications/listNotifications/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when $fields selects nothing
     * @return ApiResponse<\RealtimeRegister\Model\SparseNotificationsList>
     */
    public function listNotificationsSparseWithHttpInfo(
        array $fields,
        ?array $filter = null,
        ?array $order = null,
        ?int $offset = null,
        ?int $limit = null,
        ?string $q = null,
        ?bool $total = null,
    ): ApiResponse {
        if ($fields === []) {
            throw new InvalidArgumentException('listNotificationsSparse requires a fields selection; listNotifications answers the whole model');
        }
        return $this->send('listNotifications', $this->listNotificationsRequest($filter, $order, $offset, $limit, $fields, $q, $total, null), '\RealtimeRegister\Model\SparseNotificationsList');
    }

    /**
     * How many records listNotifications() matches, without reading any: `$filter` and `$q`
     * select them as they do on the listing. It asks with `limit=0`, which the api answers
     * with the count alone.
     *
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\NotificationFilter>>|null $filter
     * @param string|null $q generic search over all fields
     *
     * @throws ApiException on an error status, or an answer that holds no total
     */
    public function countNotifications(?array $filter = null, ?string $q = null): int
    {
        $listing = $this->listNotifications(filter: $filter, q: $q, limit: 0);
        $total = $listing->getPagination()->getTotal();
        if ($total === null) {
            throw new ApiException("listNotifications: the api's answer to a count holds no total");
        }
        return $total;
    }

    /**
     * Every page of listNotifications(), fetched one at a time as the loop asks for the next.
     * `$offset` is where the walk starts and `$limit` the page size; the other arguments are
     * listNotifications()'s. The walk ends on a short or empty page, or at the total.
     *
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\NotificationFilter>>|null $filter Filtering is used to select a subset of entities. The specific fields that support filtering differ
     * per listing. Specifying multiple filters on the same field is supported.
     *
     * Filter parameters are structured so that the key contains the field to filter and the operator
     * separated by a colon (":") and the value is the value to apply the operator to. The colon and
     * operator are optional and will default to the equal ("eq") operator, the allowed operator types
     * differ per field type.
     *
     * @param list<\RealtimeRegister\Model\NotificationOrder|\RealtimeRegister\OrderText>|null $order The field to use for ordering, default differs per listing. When prefixed with a minus sign ("-") ordering will be descending. To order by multiple fields, pass them as a comma separated list ("order=-createdDate,domainName"); they are applied in the order they appear. For backwards compatibility the parameter may also be repeated ("order=-createdDate&order=domainName").
     * @param int|null $offset The offset to start at (the api's default: 0)
     * @param int|null $limit The number of entities to request, defaults to 10. A count only query can be done with a limit of 0. (the api's default: 10)
     * @param string|null $q Generic search over all fields
     * @param bool|null $total The default is to return a total count of all matched entities in the result, if this is not necessary it can be omitted with this flag. This will result in a speed improvement (the api's default: true)
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @return \Generator<int, \RealtimeRegister\Page<\RealtimeRegister\Model\Notification>>
     */
    public function listNotificationsPages(
        ?array $filter = null,
        ?array $order = null,
        ?int $offset = null,
        ?int $limit = null,
        ?string $q = null,
        ?bool $total = null,
    ): \Generator {
        $arguments = ['filter' => $filter, 'order' => $order, 'offset' => $offset, 'limit' => $limit, 'q' => $q, 'total' => $total, ];
        yield from \RealtimeRegister\Pagination::paginate(fn (array $parameters) => $this->listNotifications(...$parameters), $arguments);
    }

    /**
     * Every Notification of every page of listNotifications(), one at a time: the pages of
     * listNotificationsPages(), flattened.
     *
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\NotificationFilter>>|null $filter Filtering is used to select a subset of entities. The specific fields that support filtering differ
     * per listing. Specifying multiple filters on the same field is supported.
     *
     * Filter parameters are structured so that the key contains the field to filter and the operator
     * separated by a colon (":") and the value is the value to apply the operator to. The colon and
     * operator are optional and will default to the equal ("eq") operator, the allowed operator types
     * differ per field type.
     *
     * @param list<\RealtimeRegister\Model\NotificationOrder|\RealtimeRegister\OrderText>|null $order The field to use for ordering, default differs per listing. When prefixed with a minus sign ("-") ordering will be descending. To order by multiple fields, pass them as a comma separated list ("order=-createdDate,domainName"); they are applied in the order they appear. For backwards compatibility the parameter may also be repeated ("order=-createdDate&order=domainName").
     * @param int|null $offset The offset to start at (the api's default: 0)
     * @param int|null $limit The number of entities to request, defaults to 10. A count only query can be done with a limit of 0. (the api's default: 10)
     * @param string|null $q Generic search over all fields
     * @param bool|null $total The default is to return a total count of all matched entities in the result, if this is not necessary it can be omitted with this flag. This will result in a speed improvement (the api's default: true)
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @return \Generator<int, \RealtimeRegister\Model\Notification>
     */
    public function listNotificationsAll(
        ?array $filter = null,
        ?array $order = null,
        ?int $offset = null,
        ?int $limit = null,
        ?string $q = null,
        ?bool $total = null,
    ): \Generator {
        foreach ($this->listNotificationsPages(filter: $filter, order: $order, offset: $offset, limit: $limit, q: $q, total: $total, ) as $page) {
            // yielded one by one, so the keys run on across pages: iterator_to_array() keeps them all
            foreach ($page as $entity) {
                yield $entity;
            }
        }
    }

    /**
     * Every record listNotifications() matches, in one request, its rows read off the response
     * one at a time as the loop asks for them - the body is never held whole. A row holds the
     * identifying fields and the ones `$fields` selects, so it is a SparseNotification.
     *
     * The api answers an export as one snapshot, where walking the pages can see a record
     * twice or miss one that moved while it walked.
     *
     * @param non-empty-list<\RealtimeRegister\Model\NotificationFields|\RealtimeRegister\FieldText> $fields the fields each row holds
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\NotificationFilter>>|null $filter
     * @param list<\RealtimeRegister\Model\NotificationOrder|\RealtimeRegister\OrderText>|null $order
     * @param string|null $q generic search over all fields
     *
     * @throws ApiException on an error status, or an answer that ends before the export does
     *     or holds a row that is not json; a TransportException when no answer came back, or
     *     the connection closed before the whole export did
     * @throws InvalidArgumentException when $fields selects nothing
     * @return \Generator<int, \RealtimeRegister\Model\SparseNotification>
     */
    public function exportNotifications(array $fields, ?array $filter = null, ?array $order = null, ?string $q = null): \Generator
    {
        if ($fields === []) {
            throw new InvalidArgumentException('exportNotifications requires a fields selection');
        }
        yield from $this->streamExport(
            'listNotifications',
            $this->listNotificationsRequest(filter: $filter, order: $order, fields: $fields, q: $q, export: true),
            '\RealtimeRegister\Model\SparseNotification'
        );
    }

    /**
     * Every record listNotifications() matches, in one request, written to `$sink` as it arrives:
     * no model, nothing held whole, the bytes exactly what the api sent. For putting an export
     * on disk or through a pipe.
     *
     * @param resource $sink a writable stream: an fopen() handle, php://temp, php://stdout
     * @param list<\RealtimeRegister\Model\NotificationFields|\RealtimeRegister\FieldText>|null $fields what each row holds besides the identifying fields
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\NotificationFilter>>|null $filter
     * @param list<\RealtimeRegister\Model\NotificationOrder|\RealtimeRegister\OrderText>|null $order
     * @param string|null $q generic search over all fields
     *
     * @throws ApiException on an error status; a TransportException when no answer came back,
     *     or the connection closed before the whole export did
     * @throws \RuntimeException when $sink refuses a write
     * @return int the number of bytes written
     */
    public function exportNotificationsTo($sink, ?array $fields = null, ?array $filter = null, ?array $order = null, ?string $q = null): int
    {
        return $this->copyExport(
            'listNotifications',
            $sink,
            $this->listNotificationsRequest(filter: $filter, order: $order, fields: $fields, q: $q, export: true)
        );
    }

    /**
     * The request of listNotifications, every parameter of the operation included.
     *
     * @throws InvalidArgumentException
     */
    private function listNotificationsRequest(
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
            throw new InvalidArgumentException('$offset of listNotifications must be at least 0');
        }
        if ($limit !== null && $limit > 250) {
            throw new InvalidArgumentException('$limit of listNotifications must be at most 250');
        }
        if ($limit !== null && $limit < 0) {
            throw new InvalidArgumentException('$limit of listNotifications must be at least 0');
        }
        $resourcePath = '/customers/{customer}/notifications';
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';

        // filter conditions: one query pair each, in the order given - a repeated key repeats
        $queryParams = \RealtimeRegister\Filter::addToQuery($queryParams, $filter, \RealtimeRegister\Model\NotificationFilter::class);
        // the fields in the order given, comma separated: the form the api documents
        $queryParams = \RealtimeRegister\OrderText::addToQuery($queryParams, $order, \RealtimeRegister\Model\NotificationOrder::class);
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
        $queryParams = \RealtimeRegister\FieldText::addToQuery($queryParams, $fields, \RealtimeRegister\Model\NotificationFields::class);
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
     * Poll notifications
     *
     * Used to poll for notifications
     *
     * @link https://realtimeregister.com/docs/api/notifications/pollNotification/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return \RealtimeRegister\Model\NotificationPoll
     */
    public function pollNotification(
    ): \RealtimeRegister\Model\NotificationPoll {
        $response = $this->send('pollNotification', $this->pollNotificationRequest());
        return $response->getData();
    }

    /**
     * pollNotification(), with the status code and the response headers next to the decoded body.
     *
     * @link https://realtimeregister.com/docs/api/notifications/pollNotification/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return ApiResponse<\RealtimeRegister\Model\NotificationPoll>
     */
    public function pollNotificationWithHttpInfo(
    ): ApiResponse {
        return $this->send('pollNotification', $this->pollNotificationRequest());
    }

    /**
     * pollNotification(), sent without waiting: the promise resolves to what pollNotification()
     * returns,
     * and rejects with the exception it throws.
     *
     * @link https://realtimeregister.com/docs/api/notifications/pollNotification/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function pollNotificationAsync(
    ): PromiseInterface {
        return $this->sendAsync('pollNotification', $this->pollNotificationRequest())
            ->then(static function (ApiResponse $response) {
                return $response->getData();
            });
    }

    /**
     * pollNotificationWithHttpInfo(), sent without waiting: the promise resolves to the ApiResponse.
     *
     * @link https://realtimeregister.com/docs/api/notifications/pollNotification/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function pollNotificationAsyncWithHttpInfo(
    ): PromiseInterface {
        return $this->sendAsync('pollNotification', $this->pollNotificationRequest());
    }

    /**
     * The request of pollNotification, every parameter of the operation included.
     *
     * @throws InvalidArgumentException
     */
    private function pollNotificationRequest(
    ): Request {
        $resourcePath = '/customers/{customer}/notifications/poll';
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
