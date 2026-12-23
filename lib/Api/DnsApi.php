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
 * The dns operations of the Realtime Register api: `$client->dns` of a
 * \RealtimeRegister\RealtimeRegisterClient, which builds it.
 */
class DnsApi
{
    /**
     * What each operation answers, read by answer(): `type`, the type of a 2xx (null when the
     * operation answers none); `success`, the 2xx statuses the spec declares with a type of
     * their own (null for one without a body). An error status needs no table: its body is
     * read by what it says, see error().
     */
    private const RESPONSES = [
        'ackDsUpdate' => [
            'type' => null,
            'success' => [200 => null, ],
        ],
        'createDnsTemplate' => [
            'type' => null,
            'success' => [201 => null, ],
        ],
        'createDnsZone' => [
            'type' => '\RealtimeRegister\Model\CreateDnsZoneResponse',
            'success' => [201 => '\RealtimeRegister\Model\CreateDnsZoneResponse', ],
        ],
        'deleteDnsTemplate' => [
            'type' => null,
            'success' => [200 => null, ],
        ],
        'deleteDnsZone' => [
            'type' => null,
            'success' => [200 => null, ],
        ],
        'getDnsTemplate' => [
            'type' => '\RealtimeRegister\Model\DnsTemplate',
            'success' => [200 => '\RealtimeRegister\Model\DnsTemplate', ],
        ],
        'getDnsZone' => [
            'type' => '\RealtimeRegister\Model\DnsZone',
            'success' => [200 => '\RealtimeRegister\Model\DnsZone', ],
        ],
        'getDnsZoneStatistics' => [
            'type' => '\RealtimeRegister\Model\DnsZoneStats',
            'success' => [200 => '\RealtimeRegister\Model\DnsZoneStats', ],
        ],
        'keyRolloverDnsZone' => [
            'type' => null,
            'success' => [200 => null, ],
        ],
        'listDnsTemplates' => [
            'type' => '\RealtimeRegister\Model\DnsTemplatesList',
            'success' => [200 => '\RealtimeRegister\Model\DnsTemplatesList', ],
        ],
        'listDnsZones' => [
            'type' => '\RealtimeRegister\Model\DnsZonesList',
            'success' => [200 => '\RealtimeRegister\Model\DnsZonesList', ],
        ],
        'retrieveDnsZone' => [
            'type' => null,
            'success' => [200 => null, 202 => null, ],
        ],
        'updateDnsTemplate' => [
            'type' => null,
            'success' => [200 => null, 202 => null, ],
        ],
        'updateDnsZone' => [
            'type' => null,
            'success' => [200 => null, ],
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
     * Acknowledge DS update
     *
     * Used to notify the DNS service the DS record / Key Data has been updated at the domain provider and the key rollover can continue. Only applicable to unmanaged zones.
     *
     *
     * @param int $processId The process ID
     * @link https://realtimeregister.com/docs/api/dns/ackDsUpdate/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return void
     */
    public function ackDsUpdate(
        int $processId,
    ): void {
        $response = $this->send('ackDsUpdate', $this->ackDsUpdateRequest($processId));
    }

    /**
     * ackDsUpdate(), with the status code and the response headers next to the decoded body.
     *
     * @param int $processId The process ID
     * @link https://realtimeregister.com/docs/api/dns/ackDsUpdate/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return ApiResponse<null>
     */
    public function ackDsUpdateWithHttpInfo(
        int $processId,
    ): ApiResponse {
        return $this->send('ackDsUpdate', $this->ackDsUpdateRequest($processId));
    }

    /**
     * ackDsUpdate(), sent without waiting: the promise resolves to what ackDsUpdate()
     * returns,
     * and rejects with the exception it throws.
     *
     * @param int $processId The process ID
     * @link https://realtimeregister.com/docs/api/dns/ackDsUpdate/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function ackDsUpdateAsync(
        int $processId,
    ): PromiseInterface {
        return $this->sendAsync('ackDsUpdate', $this->ackDsUpdateRequest($processId))
            ->then(static function (ApiResponse $response) {
                return $response->getData();
            });
    }

    /**
     * ackDsUpdateWithHttpInfo(), sent without waiting: the promise resolves to the ApiResponse.
     *
     * @param int $processId The process ID
     * @link https://realtimeregister.com/docs/api/dns/ackDsUpdate/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function ackDsUpdateAsyncWithHttpInfo(
        int $processId,
    ): PromiseInterface {
        return $this->sendAsync('ackDsUpdate', $this->ackDsUpdateRequest($processId));
    }

    /**
     * The request of ackDsUpdate, every parameter of the operation included.
     *
     * @throws InvalidArgumentException
     */
    private function ackDsUpdateRequest(
        int $processId,
    ): Request {
        ObjectSerializer::refuseUnrecognized($processId);
        $resourcePath = '/processes/{processId}/ack-ds-update';
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';

        $resourcePath = str_replace(
            '{processId}',
            ObjectSerializer::toPathValue($processId, 'processId'),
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
     * Create DNS template
     *
     * Used to create a DNS template.
     *
     * DNS templates are used as a template of DNS-records to create/update Premium or Basic DNS-zones when creating/updating
     * domains with a Premium or Basic DNS-zone.
     *
     *
     * Starts a process, so the result comes back in a ProcessResponse.
     * getResult() is the decoded body - always null, this command has none.
     * getProcessId() is the `X-Process-Id` that ties the api's notifications and
     * GET /processes/{id} to this call, null when the answer carried none. isAsync() is
     * true when the api answered 202: it accepted the command and a notification follows.
     *
     * @param string $name The name of the template
     * @param \RealtimeRegister\Model\CreateTemplateCommand $command
     * @link https://realtimeregister.com/docs/api/dns/createDnsTemplate/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return \RealtimeRegister\ProcessResponse<null>
     */
    public function createDnsTemplate(
        string $name,
        \RealtimeRegister\Model\CreateTemplateCommand $command,
    ): \RealtimeRegister\ProcessResponse {
        $response = $this->send('createDnsTemplate', $this->createDnsTemplateRequest($name, $command));
        // the status and the X-Process-Id say whether and which process runs on: a bare
        // body would drop both, so the plain call keeps them next to it
        return \RealtimeRegister\ProcessResponse::fromResponse($response);
    }

    /**
     * createDnsTemplate(), with the status code and the response headers next to the decoded body.
     *
     * @param string $name The name of the template
     * @param \RealtimeRegister\Model\CreateTemplateCommand $command
     * @link https://realtimeregister.com/docs/api/dns/createDnsTemplate/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return ApiResponse<null>
     */
    public function createDnsTemplateWithHttpInfo(
        string $name,
        \RealtimeRegister\Model\CreateTemplateCommand $command,
    ): ApiResponse {
        return $this->send('createDnsTemplate', $this->createDnsTemplateRequest($name, $command));
    }

    /**
     * createDnsTemplate(), sent without waiting: the promise resolves to what createDnsTemplate()
     * returns - its isAsync() is the api's 202, not how this method was called,
     * and rejects with the exception it throws.
     *
     * @param string $name The name of the template
     * @param \RealtimeRegister\Model\CreateTemplateCommand $command
     * @link https://realtimeregister.com/docs/api/dns/createDnsTemplate/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function createDnsTemplateAsync(
        string $name,
        \RealtimeRegister\Model\CreateTemplateCommand $command,
    ): PromiseInterface {
        return $this->sendAsync('createDnsTemplate', $this->createDnsTemplateRequest($name, $command))
            ->then(static function (ApiResponse $response) {
                return \RealtimeRegister\ProcessResponse::fromResponse($response);
            });
    }

    /**
     * createDnsTemplateWithHttpInfo(), sent without waiting: the promise resolves to the ApiResponse.
     *
     * @param string $name The name of the template
     * @param \RealtimeRegister\Model\CreateTemplateCommand $command
     * @link https://realtimeregister.com/docs/api/dns/createDnsTemplate/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function createDnsTemplateAsyncWithHttpInfo(
        string $name,
        \RealtimeRegister\Model\CreateTemplateCommand $command,
    ): PromiseInterface {
        return $this->sendAsync('createDnsTemplate', $this->createDnsTemplateRequest($name, $command));
    }

    /**
     * The request of createDnsTemplate, every parameter of the operation included.
     *
     * @throws InvalidArgumentException
     */
    private function createDnsTemplateRequest(
        string $name,
        \RealtimeRegister\Model\CreateTemplateCommand $command,
    ): Request {
        ObjectSerializer::refuseUnrecognized($name, $command);
        if (strlen($name) > 40) {
            throw new InvalidArgumentException('$name of createDnsTemplate is longer than 40 characters');
        }
        if (strlen($name) < 3) {
            throw new InvalidArgumentException('$name of createDnsTemplate is shorter than 3 characters');
        }
        $resourcePath = '/customers/{customer}/dnstemplates/{name}';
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
            '{name}',
            ObjectSerializer::toPathValue($name, 'name'),
            $resourcePath
        );

        $headers = [
            'Accept' => HeaderSelector::accept(['application/json', ]),
            'Content-Type' => 'application/json',
        ];
        try {
            $httpBody = json_encode(ObjectSerializer::sanitizeForSerialization($command, '\RealtimeRegister\Model\CreateTemplateCommand'), JSON_THROW_ON_ERROR);
        } catch (\JsonException $e) {
            throw new InvalidArgumentException('createDnsTemplate: the command cannot be written as json: ' . $e->getMessage(), 0, $e);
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
     * Create DNS zone
     *
     * Used to create an unmanaged DNS zone, only one zone can exist per service. If a zone exists for the specified service that is pending deletion, the existing zone is removed immediately in order to allow the creation of the new zone.
     *
     * For a description of the different DNS services and their capabilities, see our
     * [Knowledge Base](https://kb.realtimeregister.com/article/355-dns-zones).
     *
     *
     * Starts a process, so the result comes back in a ProcessResponse.
     * getResult() is the decoded body.
     * getProcessId() is the `X-Process-Id` that ties the api's notifications and
     * GET /processes/{id} to this call, null when the answer carried none. isAsync() is
     * true when the api answered 202: it accepted the command and a notification follows.
     *
     * @param \RealtimeRegister\Model\CreateZoneCommand $command
     * @link https://realtimeregister.com/docs/api/dns/createDnsZone/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return \RealtimeRegister\ProcessResponse<\RealtimeRegister\Model\CreateDnsZoneResponse>
     */
    public function createDnsZone(
        \RealtimeRegister\Model\CreateZoneCommand $command,
    ): \RealtimeRegister\ProcessResponse {
        $response = $this->send('createDnsZone', $this->createDnsZoneRequest($command));
        // the status and the X-Process-Id say whether and which process runs on: a bare
        // body would drop both, so the plain call keeps them next to it
        return \RealtimeRegister\ProcessResponse::fromResponse($response);
    }

    /**
     * createDnsZone(), with the status code and the response headers next to the decoded body.
     *
     * @param \RealtimeRegister\Model\CreateZoneCommand $command
     * @link https://realtimeregister.com/docs/api/dns/createDnsZone/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return ApiResponse<\RealtimeRegister\Model\CreateDnsZoneResponse>
     */
    public function createDnsZoneWithHttpInfo(
        \RealtimeRegister\Model\CreateZoneCommand $command,
    ): ApiResponse {
        return $this->send('createDnsZone', $this->createDnsZoneRequest($command));
    }

    /**
     * createDnsZone(), sent without waiting: the promise resolves to what createDnsZone()
     * returns - its isAsync() is the api's 202, not how this method was called,
     * and rejects with the exception it throws.
     *
     * @param \RealtimeRegister\Model\CreateZoneCommand $command
     * @link https://realtimeregister.com/docs/api/dns/createDnsZone/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function createDnsZoneAsync(
        \RealtimeRegister\Model\CreateZoneCommand $command,
    ): PromiseInterface {
        return $this->sendAsync('createDnsZone', $this->createDnsZoneRequest($command))
            ->then(static function (ApiResponse $response) {
                return \RealtimeRegister\ProcessResponse::fromResponse($response);
            });
    }

    /**
     * createDnsZoneWithHttpInfo(), sent without waiting: the promise resolves to the ApiResponse.
     *
     * @param \RealtimeRegister\Model\CreateZoneCommand $command
     * @link https://realtimeregister.com/docs/api/dns/createDnsZone/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function createDnsZoneAsyncWithHttpInfo(
        \RealtimeRegister\Model\CreateZoneCommand $command,
    ): PromiseInterface {
        return $this->sendAsync('createDnsZone', $this->createDnsZoneRequest($command));
    }

    /**
     * The request of createDnsZone, every parameter of the operation included.
     *
     * @throws InvalidArgumentException
     */
    private function createDnsZoneRequest(
        \RealtimeRegister\Model\CreateZoneCommand $command,
    ): Request {
        ObjectSerializer::refuseUnrecognized($command);
        $resourcePath = '/dns/zones';
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';


        $headers = [
            'Accept' => HeaderSelector::accept(['application/json', ]),
            'Content-Type' => 'application/json',
        ];
        try {
            $httpBody = json_encode(ObjectSerializer::sanitizeForSerialization($command, '\RealtimeRegister\Model\CreateZoneCommand'), JSON_THROW_ON_ERROR);
        } catch (\JsonException $e) {
            throw new InvalidArgumentException('createDnsZone: the command cannot be written as json: ' . $e->getMessage(), 0, $e);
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
     * Delete DNS template
     *
     * Used to delete a DNS template
     *
     * Starts a process, so the result comes back in a ProcessResponse.
     * getResult() is the decoded body - always null, this command has none.
     * getProcessId() is the `X-Process-Id` that ties the api's notifications and
     * GET /processes/{id} to this call, null when the answer carried none. isAsync() is
     * true when the api answered 202: it accepted the command and a notification follows.
     *
     * @param string $name The name of the template
     * @link https://realtimeregister.com/docs/api/dns/deleteDnsTemplate/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return \RealtimeRegister\ProcessResponse<null>
     */
    public function deleteDnsTemplate(
        string $name,
    ): \RealtimeRegister\ProcessResponse {
        $response = $this->send('deleteDnsTemplate', $this->deleteDnsTemplateRequest($name));
        // the status and the X-Process-Id say whether and which process runs on: a bare
        // body would drop both, so the plain call keeps them next to it
        return \RealtimeRegister\ProcessResponse::fromResponse($response);
    }

    /**
     * deleteDnsTemplate(), with the status code and the response headers next to the decoded body.
     *
     * @param string $name The name of the template
     * @link https://realtimeregister.com/docs/api/dns/deleteDnsTemplate/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return ApiResponse<null>
     */
    public function deleteDnsTemplateWithHttpInfo(
        string $name,
    ): ApiResponse {
        return $this->send('deleteDnsTemplate', $this->deleteDnsTemplateRequest($name));
    }

    /**
     * deleteDnsTemplate(), sent without waiting: the promise resolves to what deleteDnsTemplate()
     * returns - its isAsync() is the api's 202, not how this method was called,
     * and rejects with the exception it throws.
     *
     * @param string $name The name of the template
     * @link https://realtimeregister.com/docs/api/dns/deleteDnsTemplate/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function deleteDnsTemplateAsync(
        string $name,
    ): PromiseInterface {
        return $this->sendAsync('deleteDnsTemplate', $this->deleteDnsTemplateRequest($name))
            ->then(static function (ApiResponse $response) {
                return \RealtimeRegister\ProcessResponse::fromResponse($response);
            });
    }

    /**
     * deleteDnsTemplateWithHttpInfo(), sent without waiting: the promise resolves to the ApiResponse.
     *
     * @param string $name The name of the template
     * @link https://realtimeregister.com/docs/api/dns/deleteDnsTemplate/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function deleteDnsTemplateAsyncWithHttpInfo(
        string $name,
    ): PromiseInterface {
        return $this->sendAsync('deleteDnsTemplate', $this->deleteDnsTemplateRequest($name));
    }

    /**
     * The request of deleteDnsTemplate, every parameter of the operation included.
     *
     * @throws InvalidArgumentException
     */
    private function deleteDnsTemplateRequest(
        string $name,
    ): Request {
        ObjectSerializer::refuseUnrecognized($name);
        if (strlen($name) > 40) {
            throw new InvalidArgumentException('$name of deleteDnsTemplate is longer than 40 characters');
        }
        if (strlen($name) < 3) {
            throw new InvalidArgumentException('$name of deleteDnsTemplate is shorter than 3 characters');
        }
        $resourcePath = '/customers/{customer}/dnstemplates/{name}';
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
            '{name}',
            ObjectSerializer::toPathValue($name, 'name'),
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
     * Delete DNS zone
     *
     * Used to delete a DNS zone.
     *
     * Managed zones can only be removed through [domain update](/docs/api/domains/updateDomain/)
     * and are automatically removed when the domain is deleted or transferred out.
     *
     *
     * Starts a process, so the result comes back in a ProcessResponse.
     * getResult() is the decoded body - always null, this command has none.
     * getProcessId() is the `X-Process-Id` that ties the api's notifications and
     * GET /processes/{id} to this call, null when the answer carried none. isAsync() is
     * true when the api answered 202: it accepted the command and a notification follows.
     *
     * @param int $zoneId The DNS zone ID
     * @link https://realtimeregister.com/docs/api/dns/deleteDnsZone/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return \RealtimeRegister\ProcessResponse<null>
     */
    public function deleteDnsZone(
        int $zoneId,
    ): \RealtimeRegister\ProcessResponse {
        $response = $this->send('deleteDnsZone', $this->deleteDnsZoneRequest($zoneId));
        // the status and the X-Process-Id say whether and which process runs on: a bare
        // body would drop both, so the plain call keeps them next to it
        return \RealtimeRegister\ProcessResponse::fromResponse($response);
    }

    /**
     * deleteDnsZone(), with the status code and the response headers next to the decoded body.
     *
     * @param int $zoneId The DNS zone ID
     * @link https://realtimeregister.com/docs/api/dns/deleteDnsZone/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return ApiResponse<null>
     */
    public function deleteDnsZoneWithHttpInfo(
        int $zoneId,
    ): ApiResponse {
        return $this->send('deleteDnsZone', $this->deleteDnsZoneRequest($zoneId));
    }

    /**
     * deleteDnsZone(), sent without waiting: the promise resolves to what deleteDnsZone()
     * returns - its isAsync() is the api's 202, not how this method was called,
     * and rejects with the exception it throws.
     *
     * @param int $zoneId The DNS zone ID
     * @link https://realtimeregister.com/docs/api/dns/deleteDnsZone/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function deleteDnsZoneAsync(
        int $zoneId,
    ): PromiseInterface {
        return $this->sendAsync('deleteDnsZone', $this->deleteDnsZoneRequest($zoneId))
            ->then(static function (ApiResponse $response) {
                return \RealtimeRegister\ProcessResponse::fromResponse($response);
            });
    }

    /**
     * deleteDnsZoneWithHttpInfo(), sent without waiting: the promise resolves to the ApiResponse.
     *
     * @param int $zoneId The DNS zone ID
     * @link https://realtimeregister.com/docs/api/dns/deleteDnsZone/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function deleteDnsZoneAsyncWithHttpInfo(
        int $zoneId,
    ): PromiseInterface {
        return $this->sendAsync('deleteDnsZone', $this->deleteDnsZoneRequest($zoneId));
    }

    /**
     * The request of deleteDnsZone, every parameter of the operation included.
     *
     * @throws InvalidArgumentException
     */
    private function deleteDnsZoneRequest(
        int $zoneId,
    ): Request {
        ObjectSerializer::refuseUnrecognized($zoneId);
        $resourcePath = '/dns/zones/{zoneId}';
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';

        $resourcePath = str_replace(
            '{zoneId}',
            ObjectSerializer::toPathValue($zoneId, 'zoneId'),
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
     * Get template
     *
     * Used to get a template
     *
     * @param string $name The name of the template
     * @link https://realtimeregister.com/docs/api/dns/getDnsTemplate/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return \RealtimeRegister\Model\DnsTemplate
     */
    public function getDnsTemplate(
        string $name,
    ): \RealtimeRegister\Model\DnsTemplate {
        $response = $this->send('getDnsTemplate', $this->getDnsTemplateRequest($name, null));
        return $response->getData();
    }

    /**
     * getDnsTemplate(), with the status code and the response headers next to the decoded body.
     *
     * @param string $name The name of the template
     * @link https://realtimeregister.com/docs/api/dns/getDnsTemplate/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return ApiResponse<\RealtimeRegister\Model\DnsTemplate>
     */
    public function getDnsTemplateWithHttpInfo(
        string $name,
    ): ApiResponse {
        return $this->send('getDnsTemplate', $this->getDnsTemplateRequest($name, null));
    }

    /**
     * getDnsTemplate(), sent without waiting: the promise resolves to what getDnsTemplate()
     * returns,
     * and rejects with the exception it throws.
     *
     * @param string $name The name of the template
     * @link https://realtimeregister.com/docs/api/dns/getDnsTemplate/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function getDnsTemplateAsync(
        string $name,
    ): PromiseInterface {
        return $this->sendAsync('getDnsTemplate', $this->getDnsTemplateRequest($name, null))
            ->then(static function (ApiResponse $response) {
                return $response->getData();
            });
    }

    /**
     * getDnsTemplateWithHttpInfo(), sent without waiting: the promise resolves to the ApiResponse.
     *
     * @param string $name The name of the template
     * @link https://realtimeregister.com/docs/api/dns/getDnsTemplate/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function getDnsTemplateAsyncWithHttpInfo(
        string $name,
    ): PromiseInterface {
        return $this->sendAsync('getDnsTemplate', $this->getDnsTemplateRequest($name, null));
    }

    /**
     * getDnsTemplate() with a `fields` selection. The answer holds the selected fields and the
     * ones the api always adds, so it reads as SparseDnsTemplate: \RealtimeRegister\Model\DnsTemplate with every
     * property optional. getDnsTemplate() answers the whole model, its required properties
     * non-null.
     *
     * @param string $name The name of the template
     * @param non-empty-list<\RealtimeRegister\Model\DnsTemplateFields|\RealtimeRegister\FieldText> $fields the fields to answer with
     * @link https://realtimeregister.com/docs/api/dns/getDnsTemplate/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when $fields selects nothing
     */
    public function getDnsTemplateSparse(
        string $name,
        array $fields,
    ): \RealtimeRegister\Model\SparseDnsTemplate {
        return $this->getDnsTemplateSparseWithHttpInfo(name: $name, fields: $fields)->getData();
    }

    /**
     * getDnsTemplateSparse(), with the status code and the response headers.
     *
     * @param string $name The name of the template
     * @param non-empty-list<\RealtimeRegister\Model\DnsTemplateFields|\RealtimeRegister\FieldText> $fields the fields to answer with
     * @link https://realtimeregister.com/docs/api/dns/getDnsTemplate/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when $fields selects nothing
     * @return ApiResponse<\RealtimeRegister\Model\SparseDnsTemplate>
     */
    public function getDnsTemplateSparseWithHttpInfo(
        string $name,
        array $fields,
    ): ApiResponse {
        if ($fields === []) {
            throw new InvalidArgumentException('getDnsTemplateSparse requires a fields selection; getDnsTemplate answers the whole model');
        }
        return $this->send('getDnsTemplate', $this->getDnsTemplateRequest($name, $fields), '\RealtimeRegister\Model\SparseDnsTemplate');
    }

    /**
     * The request of getDnsTemplate, every parameter of the operation included.
     *
     * @throws InvalidArgumentException
     */
    private function getDnsTemplateRequest(
        string $name,
        ?array $fields = null,
    ): Request {
        ObjectSerializer::refuseUnrecognized($name, $fields);
        if (strlen($name) > 40) {
            throw new InvalidArgumentException('$name of getDnsTemplate is longer than 40 characters');
        }
        if (strlen($name) < 3) {
            throw new InvalidArgumentException('$name of getDnsTemplate is shorter than 3 characters');
        }
        $resourcePath = '/customers/{customer}/dnstemplates/{name}';
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';

        $queryParams = \RealtimeRegister\FieldText::addToQuery($queryParams, $fields, \RealtimeRegister\Model\DnsTemplateFields::class);
        // the customer is the client's, not an argument: the `{customer}` segment is filled
        // in here, encoded as every path segment is
        $resourcePath = str_replace(
            '{' . 'customer' . '}',
            ObjectSerializer::toPathValue($this->config->requireCustomer(), 'customer'),
            $resourcePath
        );
        $resourcePath = str_replace(
            '{name}',
            ObjectSerializer::toPathValue($name, 'name'),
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
     * Get DNS zone
     *
     * Used to get a DNS zone. For managed zones this call is also available on the url `/domains/{domainName}/zone`.
     *
     * @param int $zoneId The DNS zone ID
     * @link https://realtimeregister.com/docs/api/dns/getDnsZone/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return \RealtimeRegister\Model\DnsZone
     */
    public function getDnsZone(
        int $zoneId,
    ): \RealtimeRegister\Model\DnsZone {
        $response = $this->send('getDnsZone', $this->getDnsZoneRequest($zoneId, null));
        return $response->getData();
    }

    /**
     * getDnsZone(), with the status code and the response headers next to the decoded body.
     *
     * @param int $zoneId The DNS zone ID
     * @link https://realtimeregister.com/docs/api/dns/getDnsZone/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return ApiResponse<\RealtimeRegister\Model\DnsZone>
     */
    public function getDnsZoneWithHttpInfo(
        int $zoneId,
    ): ApiResponse {
        return $this->send('getDnsZone', $this->getDnsZoneRequest($zoneId, null));
    }

    /**
     * getDnsZone(), sent without waiting: the promise resolves to what getDnsZone()
     * returns,
     * and rejects with the exception it throws.
     *
     * @param int $zoneId The DNS zone ID
     * @link https://realtimeregister.com/docs/api/dns/getDnsZone/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function getDnsZoneAsync(
        int $zoneId,
    ): PromiseInterface {
        return $this->sendAsync('getDnsZone', $this->getDnsZoneRequest($zoneId, null))
            ->then(static function (ApiResponse $response) {
                return $response->getData();
            });
    }

    /**
     * getDnsZoneWithHttpInfo(), sent without waiting: the promise resolves to the ApiResponse.
     *
     * @param int $zoneId The DNS zone ID
     * @link https://realtimeregister.com/docs/api/dns/getDnsZone/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function getDnsZoneAsyncWithHttpInfo(
        int $zoneId,
    ): PromiseInterface {
        return $this->sendAsync('getDnsZone', $this->getDnsZoneRequest($zoneId, null));
    }

    /**
     * getDnsZone() with a `fields` selection. The answer holds the selected fields and the
     * ones the api always adds, so it reads as SparseDnsZone: \RealtimeRegister\Model\DnsZone with every
     * property optional. getDnsZone() answers the whole model, its required properties
     * non-null.
     *
     * @param int $zoneId The DNS zone ID
     * @param non-empty-list<\RealtimeRegister\Model\DnsZoneFields|\RealtimeRegister\FieldText> $fields the fields to answer with
     * @link https://realtimeregister.com/docs/api/dns/getDnsZone/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when $fields selects nothing
     */
    public function getDnsZoneSparse(
        int $zoneId,
        array $fields,
    ): \RealtimeRegister\Model\SparseDnsZone {
        return $this->getDnsZoneSparseWithHttpInfo(zoneId: $zoneId, fields: $fields)->getData();
    }

    /**
     * getDnsZoneSparse(), with the status code and the response headers.
     *
     * @param int $zoneId The DNS zone ID
     * @param non-empty-list<\RealtimeRegister\Model\DnsZoneFields|\RealtimeRegister\FieldText> $fields the fields to answer with
     * @link https://realtimeregister.com/docs/api/dns/getDnsZone/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when $fields selects nothing
     * @return ApiResponse<\RealtimeRegister\Model\SparseDnsZone>
     */
    public function getDnsZoneSparseWithHttpInfo(
        int $zoneId,
        array $fields,
    ): ApiResponse {
        if ($fields === []) {
            throw new InvalidArgumentException('getDnsZoneSparse requires a fields selection; getDnsZone answers the whole model');
        }
        return $this->send('getDnsZone', $this->getDnsZoneRequest($zoneId, $fields), '\RealtimeRegister\Model\SparseDnsZone');
    }

    /**
     * The request of getDnsZone, every parameter of the operation included.
     *
     * @throws InvalidArgumentException
     */
    private function getDnsZoneRequest(
        int $zoneId,
        ?array $fields = null,
    ): Request {
        ObjectSerializer::refuseUnrecognized($zoneId, $fields);
        $resourcePath = '/dns/zones/{zoneId}';
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';

        $queryParams = \RealtimeRegister\FieldText::addToQuery($queryParams, $fields, \RealtimeRegister\Model\DnsZoneFields::class);
        $resourcePath = str_replace(
            '{zoneId}',
            ObjectSerializer::toPathValue($zoneId, 'zoneId'),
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
     * Get DNS zone statistics
     *
     * Used to get DNS zone statistics
     *
     * @param int $zoneId The DNS zone ID
     * @link https://realtimeregister.com/docs/api/dns/getDnsZoneStatistics/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return \RealtimeRegister\Model\DnsZoneStats
     */
    public function getDnsZoneStatistics(
        int $zoneId,
    ): \RealtimeRegister\Model\DnsZoneStats {
        $response = $this->send('getDnsZoneStatistics', $this->getDnsZoneStatisticsRequest($zoneId, null));
        return $response->getData();
    }

    /**
     * getDnsZoneStatistics(), with the status code and the response headers next to the decoded body.
     *
     * @param int $zoneId The DNS zone ID
     * @link https://realtimeregister.com/docs/api/dns/getDnsZoneStatistics/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return ApiResponse<\RealtimeRegister\Model\DnsZoneStats>
     */
    public function getDnsZoneStatisticsWithHttpInfo(
        int $zoneId,
    ): ApiResponse {
        return $this->send('getDnsZoneStatistics', $this->getDnsZoneStatisticsRequest($zoneId, null));
    }

    /**
     * getDnsZoneStatistics(), sent without waiting: the promise resolves to what getDnsZoneStatistics()
     * returns,
     * and rejects with the exception it throws.
     *
     * @param int $zoneId The DNS zone ID
     * @link https://realtimeregister.com/docs/api/dns/getDnsZoneStatistics/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function getDnsZoneStatisticsAsync(
        int $zoneId,
    ): PromiseInterface {
        return $this->sendAsync('getDnsZoneStatistics', $this->getDnsZoneStatisticsRequest($zoneId, null))
            ->then(static function (ApiResponse $response) {
                return $response->getData();
            });
    }

    /**
     * getDnsZoneStatisticsWithHttpInfo(), sent without waiting: the promise resolves to the ApiResponse.
     *
     * @param int $zoneId The DNS zone ID
     * @link https://realtimeregister.com/docs/api/dns/getDnsZoneStatistics/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function getDnsZoneStatisticsAsyncWithHttpInfo(
        int $zoneId,
    ): PromiseInterface {
        return $this->sendAsync('getDnsZoneStatistics', $this->getDnsZoneStatisticsRequest($zoneId, null));
    }

    /**
     * getDnsZoneStatistics() with a `fields` selection. The answer holds the selected fields and the
     * ones the api always adds, so it reads as SparseDnsZoneStats: \RealtimeRegister\Model\DnsZoneStats with every
     * property optional. getDnsZoneStatistics() answers the whole model, its required properties
     * non-null.
     *
     * @param int $zoneId The DNS zone ID
     * @param non-empty-list<\RealtimeRegister\Model\DnsZoneStatsFields|\RealtimeRegister\FieldText> $fields the fields to answer with
     * @link https://realtimeregister.com/docs/api/dns/getDnsZoneStatistics/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when $fields selects nothing
     */
    public function getDnsZoneStatisticsSparse(
        int $zoneId,
        array $fields,
    ): \RealtimeRegister\Model\SparseDnsZoneStats {
        return $this->getDnsZoneStatisticsSparseWithHttpInfo(zoneId: $zoneId, fields: $fields)->getData();
    }

    /**
     * getDnsZoneStatisticsSparse(), with the status code and the response headers.
     *
     * @param int $zoneId The DNS zone ID
     * @param non-empty-list<\RealtimeRegister\Model\DnsZoneStatsFields|\RealtimeRegister\FieldText> $fields the fields to answer with
     * @link https://realtimeregister.com/docs/api/dns/getDnsZoneStatistics/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when $fields selects nothing
     * @return ApiResponse<\RealtimeRegister\Model\SparseDnsZoneStats>
     */
    public function getDnsZoneStatisticsSparseWithHttpInfo(
        int $zoneId,
        array $fields,
    ): ApiResponse {
        if ($fields === []) {
            throw new InvalidArgumentException('getDnsZoneStatisticsSparse requires a fields selection; getDnsZoneStatistics answers the whole model');
        }
        return $this->send('getDnsZoneStatistics', $this->getDnsZoneStatisticsRequest($zoneId, $fields), '\RealtimeRegister\Model\SparseDnsZoneStats');
    }

    /**
     * The request of getDnsZoneStatistics, every parameter of the operation included.
     *
     * @throws InvalidArgumentException
     */
    private function getDnsZoneStatisticsRequest(
        int $zoneId,
        ?array $fields = null,
    ): Request {
        ObjectSerializer::refuseUnrecognized($zoneId, $fields);
        $resourcePath = '/dns/zones/{zoneId}/stats';
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';

        $queryParams = \RealtimeRegister\FieldText::addToQuery($queryParams, $fields, \RealtimeRegister\Model\DnsZoneStatsFields::class);
        $resourcePath = str_replace(
            '{zoneId}',
            ObjectSerializer::toPathValue($zoneId, 'zoneId'),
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
     * Request a key rollover for a DNSSEC signed zone
     *
     * Request a key rollover for a DNSSEC signed zone. Normally this is initiated by the DNS service when necessary, this call can however be used to initiate the process to test your key rollover automation for unmanaged zones.
     *
     *
     * @param int $zoneId The DNS zone ID
     * @link https://realtimeregister.com/docs/api/dns/keyRolloverDnsZone/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return void
     */
    public function keyRolloverDnsZone(
        int $zoneId,
    ): void {
        $response = $this->send('keyRolloverDnsZone', $this->keyRolloverDnsZoneRequest($zoneId));
    }

    /**
     * keyRolloverDnsZone(), with the status code and the response headers next to the decoded body.
     *
     * @param int $zoneId The DNS zone ID
     * @link https://realtimeregister.com/docs/api/dns/keyRolloverDnsZone/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return ApiResponse<null>
     */
    public function keyRolloverDnsZoneWithHttpInfo(
        int $zoneId,
    ): ApiResponse {
        return $this->send('keyRolloverDnsZone', $this->keyRolloverDnsZoneRequest($zoneId));
    }

    /**
     * keyRolloverDnsZone(), sent without waiting: the promise resolves to what keyRolloverDnsZone()
     * returns,
     * and rejects with the exception it throws.
     *
     * @param int $zoneId The DNS zone ID
     * @link https://realtimeregister.com/docs/api/dns/keyRolloverDnsZone/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function keyRolloverDnsZoneAsync(
        int $zoneId,
    ): PromiseInterface {
        return $this->sendAsync('keyRolloverDnsZone', $this->keyRolloverDnsZoneRequest($zoneId))
            ->then(static function (ApiResponse $response) {
                return $response->getData();
            });
    }

    /**
     * keyRolloverDnsZoneWithHttpInfo(), sent without waiting: the promise resolves to the ApiResponse.
     *
     * @param int $zoneId The DNS zone ID
     * @link https://realtimeregister.com/docs/api/dns/keyRolloverDnsZone/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function keyRolloverDnsZoneAsyncWithHttpInfo(
        int $zoneId,
    ): PromiseInterface {
        return $this->sendAsync('keyRolloverDnsZone', $this->keyRolloverDnsZoneRequest($zoneId));
    }

    /**
     * The request of keyRolloverDnsZone, every parameter of the operation included.
     *
     * @throws InvalidArgumentException
     */
    private function keyRolloverDnsZoneRequest(
        int $zoneId,
    ): Request {
        ObjectSerializer::refuseUnrecognized($zoneId);
        $resourcePath = '/dns/zones/{zoneId}/key-rollover';
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';

        $resourcePath = str_replace(
            '{zoneId}',
            ObjectSerializer::toPathValue($zoneId, 'zoneId'),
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
     * List templates
     *
     * Used to list and search templates.
     *
     * The request parameters are expected in the generic listing request format, available filter and order fields are
     * listed below.
     *
     * | Name        | Type      | Sortable |
     * | ----------- | --------- | -------- |
     * | name        | String    | ✓        |
     * | createdDate | Timestamp | ✓        |
     * | updatedDate | Timestamp | ✓        |
     *
     *
     * `$filter` takes the conditions the field handles of
     * \RealtimeRegister\Model\DnsTemplateFilter make, each sent as one query parameter in the order
     * given, and `$order` the values of \RealtimeRegister\Model\DnsTemplateOrder.
     *
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\DnsTemplateFilter>>|null $filter Filtering is used to select a subset of entities. The specific fields that support filtering differ
     * per listing. Specifying multiple filters on the same field is supported.
     *
     * Filter parameters are structured so that the key contains the field to filter and the operator
     * separated by a colon (":") and the value is the value to apply the operator to. The colon and
     * operator are optional and will default to the equal ("eq") operator, the allowed operator types
     * differ per field type.
     *
     * @param list<\RealtimeRegister\Model\DnsTemplateOrder|\RealtimeRegister\OrderText>|null $order The field to use for ordering, default differs per listing. When prefixed with a minus sign ("-") ordering will be descending. To order by multiple fields, pass them as a comma separated list ("order=-createdDate,domainName"); they are applied in the order they appear. For backwards compatibility the parameter may also be repeated ("order=-createdDate&order=domainName").
     * @param int|null $offset The offset to start at (the api's default: 0)
     * @param int|null $limit The number of entities to request, defaults to 10. A count only query can be done with a limit of 0. (the api's default: 10)
     * @param string|null $q Generic search over all fields
     * @param bool|null $total The default is to return a total count of all matched entities in the result, if this is not necessary it can be omitted with this flag. This will result in a speed improvement (the api's default: true)
     * @link https://realtimeregister.com/docs/api/dns/listDnsTemplates/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return \RealtimeRegister\Model\DnsTemplatesList
     */
    public function listDnsTemplates(
        ?array $filter = null,
        ?array $order = null,
        ?int $offset = null,
        ?int $limit = null,
        ?string $q = null,
        ?bool $total = null,
    ): \RealtimeRegister\Model\DnsTemplatesList {
        $response = $this->send('listDnsTemplates', $this->listDnsTemplatesRequest($filter, $order, $offset, $limit, null, $q, $total, null));
        return $response->getData();
    }

    /**
     * listDnsTemplates(), with the status code and the response headers next to the decoded body.
     *
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\DnsTemplateFilter>>|null $filter Filtering is used to select a subset of entities. The specific fields that support filtering differ
     * per listing. Specifying multiple filters on the same field is supported.
     *
     * Filter parameters are structured so that the key contains the field to filter and the operator
     * separated by a colon (":") and the value is the value to apply the operator to. The colon and
     * operator are optional and will default to the equal ("eq") operator, the allowed operator types
     * differ per field type.
     *
     * @param list<\RealtimeRegister\Model\DnsTemplateOrder|\RealtimeRegister\OrderText>|null $order The field to use for ordering, default differs per listing. When prefixed with a minus sign ("-") ordering will be descending. To order by multiple fields, pass them as a comma separated list ("order=-createdDate,domainName"); they are applied in the order they appear. For backwards compatibility the parameter may also be repeated ("order=-createdDate&order=domainName").
     * @param int|null $offset The offset to start at (the api's default: 0)
     * @param int|null $limit The number of entities to request, defaults to 10. A count only query can be done with a limit of 0. (the api's default: 10)
     * @param string|null $q Generic search over all fields
     * @param bool|null $total The default is to return a total count of all matched entities in the result, if this is not necessary it can be omitted with this flag. This will result in a speed improvement (the api's default: true)
     * @link https://realtimeregister.com/docs/api/dns/listDnsTemplates/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return ApiResponse<\RealtimeRegister\Model\DnsTemplatesList>
     */
    public function listDnsTemplatesWithHttpInfo(
        ?array $filter = null,
        ?array $order = null,
        ?int $offset = null,
        ?int $limit = null,
        ?string $q = null,
        ?bool $total = null,
    ): ApiResponse {
        return $this->send('listDnsTemplates', $this->listDnsTemplatesRequest($filter, $order, $offset, $limit, null, $q, $total, null));
    }

    /**
     * listDnsTemplates(), sent without waiting: the promise resolves to what listDnsTemplates()
     * returns,
     * and rejects with the exception it throws.
     *
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\DnsTemplateFilter>>|null $filter Filtering is used to select a subset of entities. The specific fields that support filtering differ
     * per listing. Specifying multiple filters on the same field is supported.
     *
     * Filter parameters are structured so that the key contains the field to filter and the operator
     * separated by a colon (":") and the value is the value to apply the operator to. The colon and
     * operator are optional and will default to the equal ("eq") operator, the allowed operator types
     * differ per field type.
     *
     * @param list<\RealtimeRegister\Model\DnsTemplateOrder|\RealtimeRegister\OrderText>|null $order The field to use for ordering, default differs per listing. When prefixed with a minus sign ("-") ordering will be descending. To order by multiple fields, pass them as a comma separated list ("order=-createdDate,domainName"); they are applied in the order they appear. For backwards compatibility the parameter may also be repeated ("order=-createdDate&order=domainName").
     * @param int|null $offset The offset to start at (the api's default: 0)
     * @param int|null $limit The number of entities to request, defaults to 10. A count only query can be done with a limit of 0. (the api's default: 10)
     * @param string|null $q Generic search over all fields
     * @param bool|null $total The default is to return a total count of all matched entities in the result, if this is not necessary it can be omitted with this flag. This will result in a speed improvement (the api's default: true)
     * @link https://realtimeregister.com/docs/api/dns/listDnsTemplates/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function listDnsTemplatesAsync(
        ?array $filter = null,
        ?array $order = null,
        ?int $offset = null,
        ?int $limit = null,
        ?string $q = null,
        ?bool $total = null,
    ): PromiseInterface {
        return $this->sendAsync('listDnsTemplates', $this->listDnsTemplatesRequest($filter, $order, $offset, $limit, null, $q, $total, null))
            ->then(static function (ApiResponse $response) {
                return $response->getData();
            });
    }

    /**
     * listDnsTemplatesWithHttpInfo(), sent without waiting: the promise resolves to the ApiResponse.
     *
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\DnsTemplateFilter>>|null $filter Filtering is used to select a subset of entities. The specific fields that support filtering differ
     * per listing. Specifying multiple filters on the same field is supported.
     *
     * Filter parameters are structured so that the key contains the field to filter and the operator
     * separated by a colon (":") and the value is the value to apply the operator to. The colon and
     * operator are optional and will default to the equal ("eq") operator, the allowed operator types
     * differ per field type.
     *
     * @param list<\RealtimeRegister\Model\DnsTemplateOrder|\RealtimeRegister\OrderText>|null $order The field to use for ordering, default differs per listing. When prefixed with a minus sign ("-") ordering will be descending. To order by multiple fields, pass them as a comma separated list ("order=-createdDate,domainName"); they are applied in the order they appear. For backwards compatibility the parameter may also be repeated ("order=-createdDate&order=domainName").
     * @param int|null $offset The offset to start at (the api's default: 0)
     * @param int|null $limit The number of entities to request, defaults to 10. A count only query can be done with a limit of 0. (the api's default: 10)
     * @param string|null $q Generic search over all fields
     * @param bool|null $total The default is to return a total count of all matched entities in the result, if this is not necessary it can be omitted with this flag. This will result in a speed improvement (the api's default: true)
     * @link https://realtimeregister.com/docs/api/dns/listDnsTemplates/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function listDnsTemplatesAsyncWithHttpInfo(
        ?array $filter = null,
        ?array $order = null,
        ?int $offset = null,
        ?int $limit = null,
        ?string $q = null,
        ?bool $total = null,
    ): PromiseInterface {
        return $this->sendAsync('listDnsTemplates', $this->listDnsTemplatesRequest($filter, $order, $offset, $limit, null, $q, $total, null));
    }

    /**
     * listDnsTemplates() with a `fields` selection. The answer holds the selected fields and the
     * ones the api always adds, so it reads as SparseDnsTemplatesList: \RealtimeRegister\Model\DnsTemplatesList with every
     * property optional. listDnsTemplates() answers the whole model, its required properties
     * non-null.
     *
     * @param non-empty-list<\RealtimeRegister\Model\DnsTemplateFields|\RealtimeRegister\FieldText> $fields the fields to answer with
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\DnsTemplateFilter>>|null $filter Filtering is used to select a subset of entities. The specific fields that support filtering differ
     * per listing. Specifying multiple filters on the same field is supported.
     *
     * Filter parameters are structured so that the key contains the field to filter and the operator
     * separated by a colon (":") and the value is the value to apply the operator to. The colon and
     * operator are optional and will default to the equal ("eq") operator, the allowed operator types
     * differ per field type.
     *
     * @param list<\RealtimeRegister\Model\DnsTemplateOrder|\RealtimeRegister\OrderText>|null $order The field to use for ordering, default differs per listing. When prefixed with a minus sign ("-") ordering will be descending. To order by multiple fields, pass them as a comma separated list ("order=-createdDate,domainName"); they are applied in the order they appear. For backwards compatibility the parameter may also be repeated ("order=-createdDate&order=domainName").
     * @param int|null $offset The offset to start at (the api's default: 0)
     * @param int|null $limit The number of entities to request, defaults to 10. A count only query can be done with a limit of 0. (the api's default: 10)
     * @param string|null $q Generic search over all fields
     * @param bool|null $total The default is to return a total count of all matched entities in the result, if this is not necessary it can be omitted with this flag. This will result in a speed improvement (the api's default: true)
     * @link https://realtimeregister.com/docs/api/dns/listDnsTemplates/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when $fields selects nothing
     */
    public function listDnsTemplatesSparse(
        array $fields,
        ?array $filter = null,
        ?array $order = null,
        ?int $offset = null,
        ?int $limit = null,
        ?string $q = null,
        ?bool $total = null,
    ): \RealtimeRegister\Model\SparseDnsTemplatesList {
        return $this->listDnsTemplatesSparseWithHttpInfo(filter: $filter, order: $order, offset: $offset, limit: $limit, fields: $fields, q: $q, total: $total, )->getData();
    }

    /**
     * listDnsTemplatesSparse(), with the status code and the response headers.
     *
     * @param non-empty-list<\RealtimeRegister\Model\DnsTemplateFields|\RealtimeRegister\FieldText> $fields the fields to answer with
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\DnsTemplateFilter>>|null $filter Filtering is used to select a subset of entities. The specific fields that support filtering differ
     * per listing. Specifying multiple filters on the same field is supported.
     *
     * Filter parameters are structured so that the key contains the field to filter and the operator
     * separated by a colon (":") and the value is the value to apply the operator to. The colon and
     * operator are optional and will default to the equal ("eq") operator, the allowed operator types
     * differ per field type.
     *
     * @param list<\RealtimeRegister\Model\DnsTemplateOrder|\RealtimeRegister\OrderText>|null $order The field to use for ordering, default differs per listing. When prefixed with a minus sign ("-") ordering will be descending. To order by multiple fields, pass them as a comma separated list ("order=-createdDate,domainName"); they are applied in the order they appear. For backwards compatibility the parameter may also be repeated ("order=-createdDate&order=domainName").
     * @param int|null $offset The offset to start at (the api's default: 0)
     * @param int|null $limit The number of entities to request, defaults to 10. A count only query can be done with a limit of 0. (the api's default: 10)
     * @param string|null $q Generic search over all fields
     * @param bool|null $total The default is to return a total count of all matched entities in the result, if this is not necessary it can be omitted with this flag. This will result in a speed improvement (the api's default: true)
     * @link https://realtimeregister.com/docs/api/dns/listDnsTemplates/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when $fields selects nothing
     * @return ApiResponse<\RealtimeRegister\Model\SparseDnsTemplatesList>
     */
    public function listDnsTemplatesSparseWithHttpInfo(
        array $fields,
        ?array $filter = null,
        ?array $order = null,
        ?int $offset = null,
        ?int $limit = null,
        ?string $q = null,
        ?bool $total = null,
    ): ApiResponse {
        if ($fields === []) {
            throw new InvalidArgumentException('listDnsTemplatesSparse requires a fields selection; listDnsTemplates answers the whole model');
        }
        return $this->send('listDnsTemplates', $this->listDnsTemplatesRequest($filter, $order, $offset, $limit, $fields, $q, $total, null), '\RealtimeRegister\Model\SparseDnsTemplatesList');
    }

    /**
     * How many records listDnsTemplates() matches, without reading any: `$filter` and `$q`
     * select them as they do on the listing. It asks with `limit=0`, which the api answers
     * with the count alone.
     *
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\DnsTemplateFilter>>|null $filter
     * @param string|null $q generic search over all fields
     *
     * @throws ApiException on an error status, or an answer that holds no total
     */
    public function countDnsTemplates(?array $filter = null, ?string $q = null): int
    {
        $listing = $this->listDnsTemplates(filter: $filter, q: $q, limit: 0);
        $total = $listing->getPagination()->getTotal();
        if ($total === null) {
            throw new ApiException("listDnsTemplates: the api's answer to a count holds no total");
        }
        return $total;
    }

    /**
     * Every page of listDnsTemplates(), fetched one at a time as the loop asks for the next.
     * `$offset` is where the walk starts and `$limit` the page size; the other arguments are
     * listDnsTemplates()'s. The walk ends on a short or empty page, or at the total.
     *
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\DnsTemplateFilter>>|null $filter Filtering is used to select a subset of entities. The specific fields that support filtering differ
     * per listing. Specifying multiple filters on the same field is supported.
     *
     * Filter parameters are structured so that the key contains the field to filter and the operator
     * separated by a colon (":") and the value is the value to apply the operator to. The colon and
     * operator are optional and will default to the equal ("eq") operator, the allowed operator types
     * differ per field type.
     *
     * @param list<\RealtimeRegister\Model\DnsTemplateOrder|\RealtimeRegister\OrderText>|null $order The field to use for ordering, default differs per listing. When prefixed with a minus sign ("-") ordering will be descending. To order by multiple fields, pass them as a comma separated list ("order=-createdDate,domainName"); they are applied in the order they appear. For backwards compatibility the parameter may also be repeated ("order=-createdDate&order=domainName").
     * @param int|null $offset The offset to start at (the api's default: 0)
     * @param int|null $limit The number of entities to request, defaults to 10. A count only query can be done with a limit of 0. (the api's default: 10)
     * @param string|null $q Generic search over all fields
     * @param bool|null $total The default is to return a total count of all matched entities in the result, if this is not necessary it can be omitted with this flag. This will result in a speed improvement (the api's default: true)
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @return \Generator<int, \RealtimeRegister\Page<\RealtimeRegister\Model\DnsTemplate>>
     */
    public function listDnsTemplatesPages(
        ?array $filter = null,
        ?array $order = null,
        ?int $offset = null,
        ?int $limit = null,
        ?string $q = null,
        ?bool $total = null,
    ): \Generator {
        $arguments = ['filter' => $filter, 'order' => $order, 'offset' => $offset, 'limit' => $limit, 'q' => $q, 'total' => $total, ];
        yield from \RealtimeRegister\Pagination::paginate(fn (array $parameters) => $this->listDnsTemplates(...$parameters), $arguments);
    }

    /**
     * Every DnsTemplate of every page of listDnsTemplates(), one at a time: the pages of
     * listDnsTemplatesPages(), flattened.
     *
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\DnsTemplateFilter>>|null $filter Filtering is used to select a subset of entities. The specific fields that support filtering differ
     * per listing. Specifying multiple filters on the same field is supported.
     *
     * Filter parameters are structured so that the key contains the field to filter and the operator
     * separated by a colon (":") and the value is the value to apply the operator to. The colon and
     * operator are optional and will default to the equal ("eq") operator, the allowed operator types
     * differ per field type.
     *
     * @param list<\RealtimeRegister\Model\DnsTemplateOrder|\RealtimeRegister\OrderText>|null $order The field to use for ordering, default differs per listing. When prefixed with a minus sign ("-") ordering will be descending. To order by multiple fields, pass them as a comma separated list ("order=-createdDate,domainName"); they are applied in the order they appear. For backwards compatibility the parameter may also be repeated ("order=-createdDate&order=domainName").
     * @param int|null $offset The offset to start at (the api's default: 0)
     * @param int|null $limit The number of entities to request, defaults to 10. A count only query can be done with a limit of 0. (the api's default: 10)
     * @param string|null $q Generic search over all fields
     * @param bool|null $total The default is to return a total count of all matched entities in the result, if this is not necessary it can be omitted with this flag. This will result in a speed improvement (the api's default: true)
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @return \Generator<int, \RealtimeRegister\Model\DnsTemplate>
     */
    public function listDnsTemplatesAll(
        ?array $filter = null,
        ?array $order = null,
        ?int $offset = null,
        ?int $limit = null,
        ?string $q = null,
        ?bool $total = null,
    ): \Generator {
        foreach ($this->listDnsTemplatesPages(filter: $filter, order: $order, offset: $offset, limit: $limit, q: $q, total: $total, ) as $page) {
            // yielded one by one, so the keys run on across pages: iterator_to_array() keeps them all
            foreach ($page as $entity) {
                yield $entity;
            }
        }
    }

    /**
     * Every record listDnsTemplates() matches, in one request, its rows read off the response
     * one at a time as the loop asks for them - the body is never held whole. A row holds the
     * identifying fields and the ones `$fields` selects, so it is a SparseDnsTemplate.
     *
     * The api answers an export as one snapshot, where walking the pages can see a record
     * twice or miss one that moved while it walked.
     *
     * @param non-empty-list<\RealtimeRegister\Model\DnsTemplateFields|\RealtimeRegister\FieldText> $fields the fields each row holds
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\DnsTemplateFilter>>|null $filter
     * @param list<\RealtimeRegister\Model\DnsTemplateOrder|\RealtimeRegister\OrderText>|null $order
     * @param string|null $q generic search over all fields
     *
     * @throws ApiException on an error status, or an answer that ends before the export does
     *     or holds a row that is not json; a TransportException when no answer came back, or
     *     the connection closed before the whole export did
     * @throws InvalidArgumentException when $fields selects nothing
     * @return \Generator<int, \RealtimeRegister\Model\SparseDnsTemplate>
     */
    public function exportDnsTemplates(array $fields, ?array $filter = null, ?array $order = null, ?string $q = null): \Generator
    {
        if ($fields === []) {
            throw new InvalidArgumentException('exportDnsTemplates requires a fields selection');
        }
        yield from $this->streamExport(
            'listDnsTemplates',
            $this->listDnsTemplatesRequest(filter: $filter, order: $order, fields: $fields, q: $q, export: true),
            '\RealtimeRegister\Model\SparseDnsTemplate'
        );
    }

    /**
     * Every record listDnsTemplates() matches, in one request, written to `$sink` as it arrives:
     * no model, nothing held whole, the bytes exactly what the api sent. For putting an export
     * on disk or through a pipe.
     *
     * @param resource $sink a writable stream: an fopen() handle, php://temp, php://stdout
     * @param list<\RealtimeRegister\Model\DnsTemplateFields|\RealtimeRegister\FieldText>|null $fields what each row holds besides the identifying fields
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\DnsTemplateFilter>>|null $filter
     * @param list<\RealtimeRegister\Model\DnsTemplateOrder|\RealtimeRegister\OrderText>|null $order
     * @param string|null $q generic search over all fields
     *
     * @throws ApiException on an error status; a TransportException when no answer came back,
     *     or the connection closed before the whole export did
     * @throws \RuntimeException when $sink refuses a write
     * @return int the number of bytes written
     */
    public function exportDnsTemplatesTo($sink, ?array $fields = null, ?array $filter = null, ?array $order = null, ?string $q = null): int
    {
        return $this->copyExport(
            'listDnsTemplates',
            $sink,
            $this->listDnsTemplatesRequest(filter: $filter, order: $order, fields: $fields, q: $q, export: true)
        );
    }

    /**
     * The request of listDnsTemplates, every parameter of the operation included.
     *
     * @throws InvalidArgumentException
     */
    private function listDnsTemplatesRequest(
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
            throw new InvalidArgumentException('$offset of listDnsTemplates must be at least 0');
        }
        if ($limit !== null && $limit > 250) {
            throw new InvalidArgumentException('$limit of listDnsTemplates must be at most 250');
        }
        if ($limit !== null && $limit < 0) {
            throw new InvalidArgumentException('$limit of listDnsTemplates must be at least 0');
        }
        $resourcePath = '/customers/{customer}/dnstemplates';
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';

        // filter conditions: one query pair each, in the order given - a repeated key repeats
        $queryParams = \RealtimeRegister\Filter::addToQuery($queryParams, $filter, \RealtimeRegister\Model\DnsTemplateFilter::class);
        // the fields in the order given, comma separated: the form the api documents
        $queryParams = \RealtimeRegister\OrderText::addToQuery($queryParams, $order, \RealtimeRegister\Model\DnsTemplateOrder::class);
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
        $queryParams = \RealtimeRegister\FieldText::addToQuery($queryParams, $fields, \RealtimeRegister\Model\DnsTemplateFields::class);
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
     * List DNS zones
     *
     * Used to list and search DNS zones.
     *
     * The request parameters are expected in the generic listing request format, available filter and order fields are
     * listed below.
     *
     * | Name         | Type                | Sortable |
     * | ------------ | ------------------- | -------- |
     * | id           | Integer             | ✓        |
     * | name         | String              | ✓        |
     * | createdDate  | Timestamp           | ✓        |
     * | updatedDate  | Timestamp           | ✓        |
     * | deletionDate | Timestamp           | ✓        |
     * | service      | Enum                | ✓        |
     * | template     | String              | ✓        |
     * | master       | String              | ✓        |
     * | dnssec       | Boolean             | ✓        |
     * | ns           | List <String> |          |
     * | managed      | Boolean             | ✓        |
     * | content      | List <String> |          |
     * | publicKey    | List <String> |          |
     *
     *
     * `$filter` takes the conditions the field handles of
     * \RealtimeRegister\Model\DnsZoneFilter make, each sent as one query parameter in the order
     * given, and `$order` the values of \RealtimeRegister\Model\DnsZoneOrder.
     *
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\DnsZoneFilter>>|null $filter Filtering is used to select a subset of entities. The specific fields that support filtering differ
     * per listing. Specifying multiple filters on the same field is supported.
     *
     * Filter parameters are structured so that the key contains the field to filter and the operator
     * separated by a colon (":") and the value is the value to apply the operator to. The colon and
     * operator are optional and will default to the equal ("eq") operator, the allowed operator types
     * differ per field type.
     *
     * @param list<\RealtimeRegister\Model\DnsZoneOrder|\RealtimeRegister\OrderText>|null $order The field to use for ordering, default differs per listing. When prefixed with a minus sign ("-") ordering will be descending. To order by multiple fields, pass them as a comma separated list ("order=-createdDate,domainName"); they are applied in the order they appear. For backwards compatibility the parameter may also be repeated ("order=-createdDate&order=domainName").
     * @param int|null $offset The offset to start at (the api's default: 0)
     * @param int|null $limit The number of entities to request, defaults to 10. A count only query can be done with a limit of 0. (the api's default: 10)
     * @param string|null $q Generic search over all fields
     * @param bool|null $total The default is to return a total count of all matched entities in the result, if this is not necessary it can be omitted with this flag. This will result in a speed improvement (the api's default: true)
     * @link https://realtimeregister.com/docs/api/dns/listDnsZones/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return \RealtimeRegister\Model\DnsZonesList
     */
    public function listDnsZones(
        ?array $filter = null,
        ?array $order = null,
        ?int $offset = null,
        ?int $limit = null,
        ?string $q = null,
        ?bool $total = null,
    ): \RealtimeRegister\Model\DnsZonesList {
        $response = $this->send('listDnsZones', $this->listDnsZonesRequest($filter, $order, $offset, $limit, null, $q, $total, null));
        return $response->getData();
    }

    /**
     * listDnsZones(), with the status code and the response headers next to the decoded body.
     *
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\DnsZoneFilter>>|null $filter Filtering is used to select a subset of entities. The specific fields that support filtering differ
     * per listing. Specifying multiple filters on the same field is supported.
     *
     * Filter parameters are structured so that the key contains the field to filter and the operator
     * separated by a colon (":") and the value is the value to apply the operator to. The colon and
     * operator are optional and will default to the equal ("eq") operator, the allowed operator types
     * differ per field type.
     *
     * @param list<\RealtimeRegister\Model\DnsZoneOrder|\RealtimeRegister\OrderText>|null $order The field to use for ordering, default differs per listing. When prefixed with a minus sign ("-") ordering will be descending. To order by multiple fields, pass them as a comma separated list ("order=-createdDate,domainName"); they are applied in the order they appear. For backwards compatibility the parameter may also be repeated ("order=-createdDate&order=domainName").
     * @param int|null $offset The offset to start at (the api's default: 0)
     * @param int|null $limit The number of entities to request, defaults to 10. A count only query can be done with a limit of 0. (the api's default: 10)
     * @param string|null $q Generic search over all fields
     * @param bool|null $total The default is to return a total count of all matched entities in the result, if this is not necessary it can be omitted with this flag. This will result in a speed improvement (the api's default: true)
     * @link https://realtimeregister.com/docs/api/dns/listDnsZones/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return ApiResponse<\RealtimeRegister\Model\DnsZonesList>
     */
    public function listDnsZonesWithHttpInfo(
        ?array $filter = null,
        ?array $order = null,
        ?int $offset = null,
        ?int $limit = null,
        ?string $q = null,
        ?bool $total = null,
    ): ApiResponse {
        return $this->send('listDnsZones', $this->listDnsZonesRequest($filter, $order, $offset, $limit, null, $q, $total, null));
    }

    /**
     * listDnsZones(), sent without waiting: the promise resolves to what listDnsZones()
     * returns,
     * and rejects with the exception it throws.
     *
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\DnsZoneFilter>>|null $filter Filtering is used to select a subset of entities. The specific fields that support filtering differ
     * per listing. Specifying multiple filters on the same field is supported.
     *
     * Filter parameters are structured so that the key contains the field to filter and the operator
     * separated by a colon (":") and the value is the value to apply the operator to. The colon and
     * operator are optional and will default to the equal ("eq") operator, the allowed operator types
     * differ per field type.
     *
     * @param list<\RealtimeRegister\Model\DnsZoneOrder|\RealtimeRegister\OrderText>|null $order The field to use for ordering, default differs per listing. When prefixed with a minus sign ("-") ordering will be descending. To order by multiple fields, pass them as a comma separated list ("order=-createdDate,domainName"); they are applied in the order they appear. For backwards compatibility the parameter may also be repeated ("order=-createdDate&order=domainName").
     * @param int|null $offset The offset to start at (the api's default: 0)
     * @param int|null $limit The number of entities to request, defaults to 10. A count only query can be done with a limit of 0. (the api's default: 10)
     * @param string|null $q Generic search over all fields
     * @param bool|null $total The default is to return a total count of all matched entities in the result, if this is not necessary it can be omitted with this flag. This will result in a speed improvement (the api's default: true)
     * @link https://realtimeregister.com/docs/api/dns/listDnsZones/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function listDnsZonesAsync(
        ?array $filter = null,
        ?array $order = null,
        ?int $offset = null,
        ?int $limit = null,
        ?string $q = null,
        ?bool $total = null,
    ): PromiseInterface {
        return $this->sendAsync('listDnsZones', $this->listDnsZonesRequest($filter, $order, $offset, $limit, null, $q, $total, null))
            ->then(static function (ApiResponse $response) {
                return $response->getData();
            });
    }

    /**
     * listDnsZonesWithHttpInfo(), sent without waiting: the promise resolves to the ApiResponse.
     *
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\DnsZoneFilter>>|null $filter Filtering is used to select a subset of entities. The specific fields that support filtering differ
     * per listing. Specifying multiple filters on the same field is supported.
     *
     * Filter parameters are structured so that the key contains the field to filter and the operator
     * separated by a colon (":") and the value is the value to apply the operator to. The colon and
     * operator are optional and will default to the equal ("eq") operator, the allowed operator types
     * differ per field type.
     *
     * @param list<\RealtimeRegister\Model\DnsZoneOrder|\RealtimeRegister\OrderText>|null $order The field to use for ordering, default differs per listing. When prefixed with a minus sign ("-") ordering will be descending. To order by multiple fields, pass them as a comma separated list ("order=-createdDate,domainName"); they are applied in the order they appear. For backwards compatibility the parameter may also be repeated ("order=-createdDate&order=domainName").
     * @param int|null $offset The offset to start at (the api's default: 0)
     * @param int|null $limit The number of entities to request, defaults to 10. A count only query can be done with a limit of 0. (the api's default: 10)
     * @param string|null $q Generic search over all fields
     * @param bool|null $total The default is to return a total count of all matched entities in the result, if this is not necessary it can be omitted with this flag. This will result in a speed improvement (the api's default: true)
     * @link https://realtimeregister.com/docs/api/dns/listDnsZones/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function listDnsZonesAsyncWithHttpInfo(
        ?array $filter = null,
        ?array $order = null,
        ?int $offset = null,
        ?int $limit = null,
        ?string $q = null,
        ?bool $total = null,
    ): PromiseInterface {
        return $this->sendAsync('listDnsZones', $this->listDnsZonesRequest($filter, $order, $offset, $limit, null, $q, $total, null));
    }

    /**
     * listDnsZones() with a `fields` selection. The answer holds the selected fields and the
     * ones the api always adds, so it reads as SparseDnsZonesList: \RealtimeRegister\Model\DnsZonesList with every
     * property optional. listDnsZones() answers the whole model, its required properties
     * non-null.
     *
     * @param non-empty-list<\RealtimeRegister\Model\DnsZoneFields|\RealtimeRegister\FieldText> $fields the fields to answer with
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\DnsZoneFilter>>|null $filter Filtering is used to select a subset of entities. The specific fields that support filtering differ
     * per listing. Specifying multiple filters on the same field is supported.
     *
     * Filter parameters are structured so that the key contains the field to filter and the operator
     * separated by a colon (":") and the value is the value to apply the operator to. The colon and
     * operator are optional and will default to the equal ("eq") operator, the allowed operator types
     * differ per field type.
     *
     * @param list<\RealtimeRegister\Model\DnsZoneOrder|\RealtimeRegister\OrderText>|null $order The field to use for ordering, default differs per listing. When prefixed with a minus sign ("-") ordering will be descending. To order by multiple fields, pass them as a comma separated list ("order=-createdDate,domainName"); they are applied in the order they appear. For backwards compatibility the parameter may also be repeated ("order=-createdDate&order=domainName").
     * @param int|null $offset The offset to start at (the api's default: 0)
     * @param int|null $limit The number of entities to request, defaults to 10. A count only query can be done with a limit of 0. (the api's default: 10)
     * @param string|null $q Generic search over all fields
     * @param bool|null $total The default is to return a total count of all matched entities in the result, if this is not necessary it can be omitted with this flag. This will result in a speed improvement (the api's default: true)
     * @link https://realtimeregister.com/docs/api/dns/listDnsZones/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when $fields selects nothing
     */
    public function listDnsZonesSparse(
        array $fields,
        ?array $filter = null,
        ?array $order = null,
        ?int $offset = null,
        ?int $limit = null,
        ?string $q = null,
        ?bool $total = null,
    ): \RealtimeRegister\Model\SparseDnsZonesList {
        return $this->listDnsZonesSparseWithHttpInfo(filter: $filter, order: $order, offset: $offset, limit: $limit, fields: $fields, q: $q, total: $total, )->getData();
    }

    /**
     * listDnsZonesSparse(), with the status code and the response headers.
     *
     * @param non-empty-list<\RealtimeRegister\Model\DnsZoneFields|\RealtimeRegister\FieldText> $fields the fields to answer with
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\DnsZoneFilter>>|null $filter Filtering is used to select a subset of entities. The specific fields that support filtering differ
     * per listing. Specifying multiple filters on the same field is supported.
     *
     * Filter parameters are structured so that the key contains the field to filter and the operator
     * separated by a colon (":") and the value is the value to apply the operator to. The colon and
     * operator are optional and will default to the equal ("eq") operator, the allowed operator types
     * differ per field type.
     *
     * @param list<\RealtimeRegister\Model\DnsZoneOrder|\RealtimeRegister\OrderText>|null $order The field to use for ordering, default differs per listing. When prefixed with a minus sign ("-") ordering will be descending. To order by multiple fields, pass them as a comma separated list ("order=-createdDate,domainName"); they are applied in the order they appear. For backwards compatibility the parameter may also be repeated ("order=-createdDate&order=domainName").
     * @param int|null $offset The offset to start at (the api's default: 0)
     * @param int|null $limit The number of entities to request, defaults to 10. A count only query can be done with a limit of 0. (the api's default: 10)
     * @param string|null $q Generic search over all fields
     * @param bool|null $total The default is to return a total count of all matched entities in the result, if this is not necessary it can be omitted with this flag. This will result in a speed improvement (the api's default: true)
     * @link https://realtimeregister.com/docs/api/dns/listDnsZones/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when $fields selects nothing
     * @return ApiResponse<\RealtimeRegister\Model\SparseDnsZonesList>
     */
    public function listDnsZonesSparseWithHttpInfo(
        array $fields,
        ?array $filter = null,
        ?array $order = null,
        ?int $offset = null,
        ?int $limit = null,
        ?string $q = null,
        ?bool $total = null,
    ): ApiResponse {
        if ($fields === []) {
            throw new InvalidArgumentException('listDnsZonesSparse requires a fields selection; listDnsZones answers the whole model');
        }
        return $this->send('listDnsZones', $this->listDnsZonesRequest($filter, $order, $offset, $limit, $fields, $q, $total, null), '\RealtimeRegister\Model\SparseDnsZonesList');
    }

    /**
     * How many records listDnsZones() matches, without reading any: `$filter` and `$q`
     * select them as they do on the listing. It asks with `limit=0`, which the api answers
     * with the count alone.
     *
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\DnsZoneFilter>>|null $filter
     * @param string|null $q generic search over all fields
     *
     * @throws ApiException on an error status, or an answer that holds no total
     */
    public function countDnsZones(?array $filter = null, ?string $q = null): int
    {
        $listing = $this->listDnsZones(filter: $filter, q: $q, limit: 0);
        $total = $listing->getPagination()->getTotal();
        if ($total === null) {
            throw new ApiException("listDnsZones: the api's answer to a count holds no total");
        }
        return $total;
    }

    /**
     * Every page of listDnsZones(), fetched one at a time as the loop asks for the next.
     * `$offset` is where the walk starts and `$limit` the page size; the other arguments are
     * listDnsZones()'s. The walk ends on a short or empty page, or at the total.
     *
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\DnsZoneFilter>>|null $filter Filtering is used to select a subset of entities. The specific fields that support filtering differ
     * per listing. Specifying multiple filters on the same field is supported.
     *
     * Filter parameters are structured so that the key contains the field to filter and the operator
     * separated by a colon (":") and the value is the value to apply the operator to. The colon and
     * operator are optional and will default to the equal ("eq") operator, the allowed operator types
     * differ per field type.
     *
     * @param list<\RealtimeRegister\Model\DnsZoneOrder|\RealtimeRegister\OrderText>|null $order The field to use for ordering, default differs per listing. When prefixed with a minus sign ("-") ordering will be descending. To order by multiple fields, pass them as a comma separated list ("order=-createdDate,domainName"); they are applied in the order they appear. For backwards compatibility the parameter may also be repeated ("order=-createdDate&order=domainName").
     * @param int|null $offset The offset to start at (the api's default: 0)
     * @param int|null $limit The number of entities to request, defaults to 10. A count only query can be done with a limit of 0. (the api's default: 10)
     * @param string|null $q Generic search over all fields
     * @param bool|null $total The default is to return a total count of all matched entities in the result, if this is not necessary it can be omitted with this flag. This will result in a speed improvement (the api's default: true)
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @return \Generator<int, \RealtimeRegister\Page<\RealtimeRegister\Model\DnsZone>>
     */
    public function listDnsZonesPages(
        ?array $filter = null,
        ?array $order = null,
        ?int $offset = null,
        ?int $limit = null,
        ?string $q = null,
        ?bool $total = null,
    ): \Generator {
        $arguments = ['filter' => $filter, 'order' => $order, 'offset' => $offset, 'limit' => $limit, 'q' => $q, 'total' => $total, ];
        yield from \RealtimeRegister\Pagination::paginate(fn (array $parameters) => $this->listDnsZones(...$parameters), $arguments);
    }

    /**
     * Every DnsZone of every page of listDnsZones(), one at a time: the pages of
     * listDnsZonesPages(), flattened.
     *
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\DnsZoneFilter>>|null $filter Filtering is used to select a subset of entities. The specific fields that support filtering differ
     * per listing. Specifying multiple filters on the same field is supported.
     *
     * Filter parameters are structured so that the key contains the field to filter and the operator
     * separated by a colon (":") and the value is the value to apply the operator to. The colon and
     * operator are optional and will default to the equal ("eq") operator, the allowed operator types
     * differ per field type.
     *
     * @param list<\RealtimeRegister\Model\DnsZoneOrder|\RealtimeRegister\OrderText>|null $order The field to use for ordering, default differs per listing. When prefixed with a minus sign ("-") ordering will be descending. To order by multiple fields, pass them as a comma separated list ("order=-createdDate,domainName"); they are applied in the order they appear. For backwards compatibility the parameter may also be repeated ("order=-createdDate&order=domainName").
     * @param int|null $offset The offset to start at (the api's default: 0)
     * @param int|null $limit The number of entities to request, defaults to 10. A count only query can be done with a limit of 0. (the api's default: 10)
     * @param string|null $q Generic search over all fields
     * @param bool|null $total The default is to return a total count of all matched entities in the result, if this is not necessary it can be omitted with this flag. This will result in a speed improvement (the api's default: true)
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @return \Generator<int, \RealtimeRegister\Model\DnsZone>
     */
    public function listDnsZonesAll(
        ?array $filter = null,
        ?array $order = null,
        ?int $offset = null,
        ?int $limit = null,
        ?string $q = null,
        ?bool $total = null,
    ): \Generator {
        foreach ($this->listDnsZonesPages(filter: $filter, order: $order, offset: $offset, limit: $limit, q: $q, total: $total, ) as $page) {
            // yielded one by one, so the keys run on across pages: iterator_to_array() keeps them all
            foreach ($page as $entity) {
                yield $entity;
            }
        }
    }

    /**
     * Every record listDnsZones() matches, in one request, its rows read off the response
     * one at a time as the loop asks for them - the body is never held whole. A row holds the
     * identifying fields and the ones `$fields` selects, so it is a SparseDnsZone.
     *
     * The api answers an export as one snapshot, where walking the pages can see a record
     * twice or miss one that moved while it walked.
     *
     * @param non-empty-list<\RealtimeRegister\Model\DnsZoneFields|\RealtimeRegister\FieldText> $fields the fields each row holds
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\DnsZoneFilter>>|null $filter
     * @param list<\RealtimeRegister\Model\DnsZoneOrder|\RealtimeRegister\OrderText>|null $order
     * @param string|null $q generic search over all fields
     *
     * @throws ApiException on an error status, or an answer that ends before the export does
     *     or holds a row that is not json; a TransportException when no answer came back, or
     *     the connection closed before the whole export did
     * @throws InvalidArgumentException when $fields selects nothing
     * @return \Generator<int, \RealtimeRegister\Model\SparseDnsZone>
     */
    public function exportDnsZones(array $fields, ?array $filter = null, ?array $order = null, ?string $q = null): \Generator
    {
        if ($fields === []) {
            throw new InvalidArgumentException('exportDnsZones requires a fields selection');
        }
        yield from $this->streamExport(
            'listDnsZones',
            $this->listDnsZonesRequest(filter: $filter, order: $order, fields: $fields, q: $q, export: true),
            '\RealtimeRegister\Model\SparseDnsZone'
        );
    }

    /**
     * Every record listDnsZones() matches, in one request, written to `$sink` as it arrives:
     * no model, nothing held whole, the bytes exactly what the api sent. For putting an export
     * on disk or through a pipe.
     *
     * @param resource $sink a writable stream: an fopen() handle, php://temp, php://stdout
     * @param list<\RealtimeRegister\Model\DnsZoneFields|\RealtimeRegister\FieldText>|null $fields what each row holds besides the identifying fields
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\DnsZoneFilter>>|null $filter
     * @param list<\RealtimeRegister\Model\DnsZoneOrder|\RealtimeRegister\OrderText>|null $order
     * @param string|null $q generic search over all fields
     *
     * @throws ApiException on an error status; a TransportException when no answer came back,
     *     or the connection closed before the whole export did
     * @throws \RuntimeException when $sink refuses a write
     * @return int the number of bytes written
     */
    public function exportDnsZonesTo($sink, ?array $fields = null, ?array $filter = null, ?array $order = null, ?string $q = null): int
    {
        return $this->copyExport(
            'listDnsZones',
            $sink,
            $this->listDnsZonesRequest(filter: $filter, order: $order, fields: $fields, q: $q, export: true)
        );
    }

    /**
     * The request of listDnsZones, every parameter of the operation included.
     *
     * @throws InvalidArgumentException
     */
    private function listDnsZonesRequest(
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
            throw new InvalidArgumentException('$offset of listDnsZones must be at least 0');
        }
        if ($limit !== null && $limit > 250) {
            throw new InvalidArgumentException('$limit of listDnsZones must be at most 250');
        }
        if ($limit !== null && $limit < 0) {
            throw new InvalidArgumentException('$limit of listDnsZones must be at least 0');
        }
        $resourcePath = '/dns/zones';
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';

        // filter conditions: one query pair each, in the order given - a repeated key repeats
        $queryParams = \RealtimeRegister\Filter::addToQuery($queryParams, $filter, \RealtimeRegister\Model\DnsZoneFilter::class);
        // the fields in the order given, comma separated: the form the api documents
        $queryParams = \RealtimeRegister\OrderText::addToQuery($queryParams, $order, \RealtimeRegister\Model\DnsZoneOrder::class);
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
        $queryParams = \RealtimeRegister\FieldText::addToQuery($queryParams, $fields, \RealtimeRegister\Model\DnsZoneFields::class);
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
     * Retrieve a zone from its master
     *
     * Initiate a retrieval from the master. Normally this is initiated via DNS NOTIFY, this call can however be used for debugging purposes.
     *
     *
     * Starts a process, so the result comes back in a ProcessResponse.
     * getResult() is the decoded body - always null, this command has none.
     * getProcessId() is the `X-Process-Id` that ties the api's notifications and
     * GET /processes/{id} to this call, null when the answer carried none. isAsync() is
     * true when the api answered 202: it accepted the command and a notification follows.
     *
     * @param int $zoneId The DNS zone ID
     * @link https://realtimeregister.com/docs/api/dns/retrieveDnsZone/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return \RealtimeRegister\ProcessResponse<null>
     */
    public function retrieveDnsZone(
        int $zoneId,
    ): \RealtimeRegister\ProcessResponse {
        $response = $this->send('retrieveDnsZone', $this->retrieveDnsZoneRequest($zoneId));
        // the status and the X-Process-Id say whether and which process runs on: a bare
        // body would drop both, so the plain call keeps them next to it
        return \RealtimeRegister\ProcessResponse::fromResponse($response);
    }

    /**
     * retrieveDnsZone(), with the status code and the response headers next to the decoded body.
     *
     * @param int $zoneId The DNS zone ID
     * @link https://realtimeregister.com/docs/api/dns/retrieveDnsZone/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return ApiResponse<null>
     */
    public function retrieveDnsZoneWithHttpInfo(
        int $zoneId,
    ): ApiResponse {
        return $this->send('retrieveDnsZone', $this->retrieveDnsZoneRequest($zoneId));
    }

    /**
     * retrieveDnsZone(), sent without waiting: the promise resolves to what retrieveDnsZone()
     * returns - its isAsync() is the api's 202, not how this method was called,
     * and rejects with the exception it throws.
     *
     * @param int $zoneId The DNS zone ID
     * @link https://realtimeregister.com/docs/api/dns/retrieveDnsZone/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function retrieveDnsZoneAsync(
        int $zoneId,
    ): PromiseInterface {
        return $this->sendAsync('retrieveDnsZone', $this->retrieveDnsZoneRequest($zoneId))
            ->then(static function (ApiResponse $response) {
                return \RealtimeRegister\ProcessResponse::fromResponse($response);
            });
    }

    /**
     * retrieveDnsZoneWithHttpInfo(), sent without waiting: the promise resolves to the ApiResponse.
     *
     * @param int $zoneId The DNS zone ID
     * @link https://realtimeregister.com/docs/api/dns/retrieveDnsZone/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function retrieveDnsZoneAsyncWithHttpInfo(
        int $zoneId,
    ): PromiseInterface {
        return $this->sendAsync('retrieveDnsZone', $this->retrieveDnsZoneRequest($zoneId));
    }

    /**
     * The request of retrieveDnsZone, every parameter of the operation included.
     *
     * @throws InvalidArgumentException
     */
    private function retrieveDnsZoneRequest(
        int $zoneId,
    ): Request {
        ObjectSerializer::refuseUnrecognized($zoneId);
        $resourcePath = '/dns/zones/{zoneId}/retrieve';
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';

        $resourcePath = str_replace(
            '{zoneId}',
            ObjectSerializer::toPathValue($zoneId, 'zoneId'),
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
     * Update DNS template
     *
     * Used to update a DNS template.
     *
     * DNS templates can be linked to multiple zones. When a DNS-template is then updated, the update will be forced to all
     * zones connected to that template.
     *
     *
     * Starts a process, so the result comes back in a ProcessResponse.
     * getResult() is the decoded body - always null, this command has none.
     * getProcessId() is the `X-Process-Id` that ties the api's notifications and
     * GET /processes/{id} to this call, null when the answer carried none. isAsync() is
     * true when the api answered 202: it accepted the command and a notification follows.
     *
     * @param string $name The name of the template
     * @param \RealtimeRegister\Model\UpdateTemplateCommand $command
     * @link https://realtimeregister.com/docs/api/dns/updateDnsTemplate/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return \RealtimeRegister\ProcessResponse<null>
     */
    public function updateDnsTemplate(
        string $name,
        \RealtimeRegister\Model\UpdateTemplateCommand $command,
    ): \RealtimeRegister\ProcessResponse {
        $response = $this->send('updateDnsTemplate', $this->updateDnsTemplateRequest($name, $command));
        // the status and the X-Process-Id say whether and which process runs on: a bare
        // body would drop both, so the plain call keeps them next to it
        return \RealtimeRegister\ProcessResponse::fromResponse($response);
    }

    /**
     * updateDnsTemplate(), with the status code and the response headers next to the decoded body.
     *
     * @param string $name The name of the template
     * @param \RealtimeRegister\Model\UpdateTemplateCommand $command
     * @link https://realtimeregister.com/docs/api/dns/updateDnsTemplate/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return ApiResponse<null>
     */
    public function updateDnsTemplateWithHttpInfo(
        string $name,
        \RealtimeRegister\Model\UpdateTemplateCommand $command,
    ): ApiResponse {
        return $this->send('updateDnsTemplate', $this->updateDnsTemplateRequest($name, $command));
    }

    /**
     * updateDnsTemplate(), sent without waiting: the promise resolves to what updateDnsTemplate()
     * returns - its isAsync() is the api's 202, not how this method was called,
     * and rejects with the exception it throws.
     *
     * @param string $name The name of the template
     * @param \RealtimeRegister\Model\UpdateTemplateCommand $command
     * @link https://realtimeregister.com/docs/api/dns/updateDnsTemplate/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function updateDnsTemplateAsync(
        string $name,
        \RealtimeRegister\Model\UpdateTemplateCommand $command,
    ): PromiseInterface {
        return $this->sendAsync('updateDnsTemplate', $this->updateDnsTemplateRequest($name, $command))
            ->then(static function (ApiResponse $response) {
                return \RealtimeRegister\ProcessResponse::fromResponse($response);
            });
    }

    /**
     * updateDnsTemplateWithHttpInfo(), sent without waiting: the promise resolves to the ApiResponse.
     *
     * @param string $name The name of the template
     * @param \RealtimeRegister\Model\UpdateTemplateCommand $command
     * @link https://realtimeregister.com/docs/api/dns/updateDnsTemplate/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function updateDnsTemplateAsyncWithHttpInfo(
        string $name,
        \RealtimeRegister\Model\UpdateTemplateCommand $command,
    ): PromiseInterface {
        return $this->sendAsync('updateDnsTemplate', $this->updateDnsTemplateRequest($name, $command));
    }

    /**
     * The request of updateDnsTemplate, every parameter of the operation included.
     *
     * @throws InvalidArgumentException
     */
    private function updateDnsTemplateRequest(
        string $name,
        \RealtimeRegister\Model\UpdateTemplateCommand $command,
    ): Request {
        ObjectSerializer::refuseUnrecognized($name, $command);
        if (strlen($name) > 40) {
            throw new InvalidArgumentException('$name of updateDnsTemplate is longer than 40 characters');
        }
        if (strlen($name) < 3) {
            throw new InvalidArgumentException('$name of updateDnsTemplate is shorter than 3 characters');
        }
        $resourcePath = '/customers/{customer}/dnstemplates/{name}/update';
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
            '{name}',
            ObjectSerializer::toPathValue($name, 'name'),
            $resourcePath
        );

        $headers = [
            'Accept' => HeaderSelector::accept(['application/json', ]),
            'Content-Type' => 'application/json',
        ];
        try {
            $httpBody = json_encode(ObjectSerializer::sanitizeForSerialization($command, '\RealtimeRegister\Model\UpdateTemplateCommand'), JSON_THROW_ON_ERROR);
        } catch (\JsonException $e) {
            throw new InvalidArgumentException('updateDnsTemplate: the command cannot be written as json: ' . $e->getMessage(), 0, $e);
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
     * Update DNS zone
     *
     * Used to update a DNS zone. For managed zones this call is also available on the url `/domains/{domainName}/zone/update`.
     *
     * For managed zones the name servers and DNSSEC settings can only be changed through
     * [domain update](/docs/api/domains/updateDomain/).
     *
     *
     * Starts a process, so the result comes back in a ProcessResponse.
     * getResult() is the decoded body - always null, this command has none.
     * getProcessId() is the `X-Process-Id` that ties the api's notifications and
     * GET /processes/{id} to this call, null when the answer carried none. isAsync() is
     * true when the api answered 202: it accepted the command and a notification follows.
     *
     * @param int $zoneId The DNS zone ID
     * @param \RealtimeRegister\Model\UpdateZoneCommand $command
     * @link https://realtimeregister.com/docs/api/dns/updateDnsZone/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return \RealtimeRegister\ProcessResponse<null>
     */
    public function updateDnsZone(
        int $zoneId,
        \RealtimeRegister\Model\UpdateZoneCommand $command,
    ): \RealtimeRegister\ProcessResponse {
        $response = $this->send('updateDnsZone', $this->updateDnsZoneRequest($zoneId, $command));
        // the status and the X-Process-Id say whether and which process runs on: a bare
        // body would drop both, so the plain call keeps them next to it
        return \RealtimeRegister\ProcessResponse::fromResponse($response);
    }

    /**
     * updateDnsZone(), with the status code and the response headers next to the decoded body.
     *
     * @param int $zoneId The DNS zone ID
     * @param \RealtimeRegister\Model\UpdateZoneCommand $command
     * @link https://realtimeregister.com/docs/api/dns/updateDnsZone/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return ApiResponse<null>
     */
    public function updateDnsZoneWithHttpInfo(
        int $zoneId,
        \RealtimeRegister\Model\UpdateZoneCommand $command,
    ): ApiResponse {
        return $this->send('updateDnsZone', $this->updateDnsZoneRequest($zoneId, $command));
    }

    /**
     * updateDnsZone(), sent without waiting: the promise resolves to what updateDnsZone()
     * returns - its isAsync() is the api's 202, not how this method was called,
     * and rejects with the exception it throws.
     *
     * @param int $zoneId The DNS zone ID
     * @param \RealtimeRegister\Model\UpdateZoneCommand $command
     * @link https://realtimeregister.com/docs/api/dns/updateDnsZone/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function updateDnsZoneAsync(
        int $zoneId,
        \RealtimeRegister\Model\UpdateZoneCommand $command,
    ): PromiseInterface {
        return $this->sendAsync('updateDnsZone', $this->updateDnsZoneRequest($zoneId, $command))
            ->then(static function (ApiResponse $response) {
                return \RealtimeRegister\ProcessResponse::fromResponse($response);
            });
    }

    /**
     * updateDnsZoneWithHttpInfo(), sent without waiting: the promise resolves to the ApiResponse.
     *
     * @param int $zoneId The DNS zone ID
     * @param \RealtimeRegister\Model\UpdateZoneCommand $command
     * @link https://realtimeregister.com/docs/api/dns/updateDnsZone/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function updateDnsZoneAsyncWithHttpInfo(
        int $zoneId,
        \RealtimeRegister\Model\UpdateZoneCommand $command,
    ): PromiseInterface {
        return $this->sendAsync('updateDnsZone', $this->updateDnsZoneRequest($zoneId, $command));
    }

    /**
     * The request of updateDnsZone, every parameter of the operation included.
     *
     * @throws InvalidArgumentException
     */
    private function updateDnsZoneRequest(
        int $zoneId,
        \RealtimeRegister\Model\UpdateZoneCommand $command,
    ): Request {
        ObjectSerializer::refuseUnrecognized($zoneId, $command);
        $resourcePath = '/dns/zones/{zoneId}/update';
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';

        $resourcePath = str_replace(
            '{zoneId}',
            ObjectSerializer::toPathValue($zoneId, 'zoneId'),
            $resourcePath
        );

        $headers = [
            'Accept' => HeaderSelector::accept(['application/json', ]),
            'Content-Type' => 'application/json',
        ];
        try {
            $httpBody = json_encode(ObjectSerializer::sanitizeForSerialization($command, '\RealtimeRegister\Model\UpdateZoneCommand'), JSON_THROW_ON_ERROR);
        } catch (\JsonException $e) {
            throw new InvalidArgumentException('updateDnsZone: the command cannot be written as json: ' . $e->getMessage(), 0, $e);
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
