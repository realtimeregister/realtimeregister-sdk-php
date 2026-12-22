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
 * The domains operations of the Realtime Register api: `$client->domains` of a
 * \RealtimeRegister\RealtimeRegisterClient, which builds it.
 */
class DomainsApi
{
    /**
     * What each operation answers, read by answer(): `type`, the type of a 2xx (null when the
     * operation answers none); `success`, the 2xx statuses the spec declares with a type of
     * their own (null for one without a body). An error status needs no table: its body is
     * read by what it says, see error().
     */
    private const RESPONSES = [
        'authorizeDomainTransfer' => [
            'type' => null,
            'success' => [200 => null, ],
        ],
        'checkDomain' => [
            'type' => '\RealtimeRegister\Model\CheckDomainResponse',
            'success' => [200 => '\RealtimeRegister\Model\CheckDomainResponse', ],
        ],
        'createDomain' => [
            'type' => '\RealtimeRegister\Model\CreateDomainResponse',
            'success' => [201 => '\RealtimeRegister\Model\CreateDomainResponse', 202 => '\RealtimeRegister\Model\CreateDomainResponse', ],
        ],
        'deleteDomain' => [
            'type' => '\RealtimeRegister\Model\DomainResponse',
            'success' => [200 => '\RealtimeRegister\Model\DomainResponse', 202 => '\RealtimeRegister\Model\DomainResponse', ],
        ],
        'getDomain' => [
            'type' => '\RealtimeRegister\Model\Domain',
            'success' => [200 => '\RealtimeRegister\Model\Domain', ],
        ],
        'getDomainTransferInfo' => [
            'type' => '\RealtimeRegister\Model\TransferDomainResponse',
            'success' => [200 => '\RealtimeRegister\Model\TransferDomainResponse', ],
        ],
        'getDomainZone' => [
            'type' => '\RealtimeRegister\Model\DnsZone',
            'success' => [200 => '\RealtimeRegister\Model\DnsZone', ],
        ],
        'getLatestDomainTransferInfo' => [
            'type' => '\RealtimeRegister\Model\TransferDomainResponse',
            'success' => [200 => '\RealtimeRegister\Model\TransferDomainResponse', ],
        ],
        'infoDomain' => [
            'type' => '\RealtimeRegister\Model\DomainInfo',
            'success' => [200 => '\RealtimeRegister\Model\DomainInfo', ],
        ],
        'listDomains' => [
            'type' => '\RealtimeRegister\Model\DomainsList',
            'success' => [200 => '\RealtimeRegister\Model\DomainsList', ],
        ],
        'pushTransferDomain' => [
            'type' => '\RealtimeRegister\Model\TransferDomainResponse',
            'success' => [200 => '\RealtimeRegister\Model\TransferDomainResponse', 202 => '\RealtimeRegister\Model\TransferDomainResponse', ],
        ],
        'renewDomain' => [
            'type' => '\RealtimeRegister\Model\DomainResponse',
            'success' => [200 => '\RealtimeRegister\Model\DomainResponse', 202 => '\RealtimeRegister\Model\DomainResponse', ],
        ],
        'restoreDomain' => [
            'type' => '\RealtimeRegister\Model\DomainResponse',
            'success' => [200 => '\RealtimeRegister\Model\DomainResponse', 202 => '\RealtimeRegister\Model\DomainResponse', ],
        ],
        'transferDomain' => [
            'type' => '\RealtimeRegister\Model\TransferDomainResponse',
            'success' => [200 => '\RealtimeRegister\Model\TransferDomainResponse', 202 => '\RealtimeRegister\Model\TransferDomainResponse', ],
        ],
        'updateDomain' => [
            'type' => '\RealtimeRegister\Model\DomainResponse',
            'success' => [200 => '\RealtimeRegister\Model\DomainResponse', 202 => '\RealtimeRegister\Model\DomainResponse', ],
        ],
        'updateDomainZone' => [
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
     * Transfer authorization
     *
     * Used to approve or reject a domain transfer
     *
     * Starts a process, so the result comes back in a ProcessResponse.
     * getResult() is the decoded body - always null, this command has none.
     * getProcessId() is the `X-Process-Id` that ties the api's notifications and
     * GET /processes/{id} to this call, null when the answer carried none. isAsync() is
     * true when the api answered 202: it accepted the command and a notification follows.
     *
     * @param string $domainName The domain name
     * @param int $processId Process ID of the transfer
     * @param \RealtimeRegister\Model\TransferAction $action The action
     * @link https://realtimeregister.com/docs/api/domains/authorizeDomainTransfer/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return \RealtimeRegister\ProcessResponse<null>
     */
    public function authorizeDomainTransfer(
        string $domainName,
        int $processId,
        \RealtimeRegister\Model\TransferAction $action,
    ): \RealtimeRegister\ProcessResponse {
        $response = $this->send('authorizeDomainTransfer', $this->authorizeDomainTransferRequest($domainName, $processId, $action));
        // the status and the X-Process-Id say whether and which process runs on: a bare
        // body would drop both, so the plain call keeps them next to it
        return \RealtimeRegister\ProcessResponse::fromResponse($response);
    }

    /**
     * authorizeDomainTransfer(), with the status code and the response headers next to the decoded body.
     *
     * @param string $domainName The domain name
     * @param int $processId Process ID of the transfer
     * @param \RealtimeRegister\Model\TransferAction $action The action
     * @link https://realtimeregister.com/docs/api/domains/authorizeDomainTransfer/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return ApiResponse<null>
     */
    public function authorizeDomainTransferWithHttpInfo(
        string $domainName,
        int $processId,
        \RealtimeRegister\Model\TransferAction $action,
    ): ApiResponse {
        return $this->send('authorizeDomainTransfer', $this->authorizeDomainTransferRequest($domainName, $processId, $action));
    }

    /**
     * authorizeDomainTransfer(), sent without waiting: the promise resolves to what authorizeDomainTransfer()
     * returns - its isAsync() is the api's 202, not how this method was called,
     * and rejects with the exception it throws.
     *
     * @param string $domainName The domain name
     * @param int $processId Process ID of the transfer
     * @param \RealtimeRegister\Model\TransferAction $action The action
     * @link https://realtimeregister.com/docs/api/domains/authorizeDomainTransfer/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function authorizeDomainTransferAsync(
        string $domainName,
        int $processId,
        \RealtimeRegister\Model\TransferAction $action,
    ): PromiseInterface {
        return $this->sendAsync('authorizeDomainTransfer', $this->authorizeDomainTransferRequest($domainName, $processId, $action))
            ->then(static function (ApiResponse $response) {
                return \RealtimeRegister\ProcessResponse::fromResponse($response);
            });
    }

    /**
     * authorizeDomainTransferWithHttpInfo(), sent without waiting: the promise resolves to the ApiResponse.
     *
     * @param string $domainName The domain name
     * @param int $processId Process ID of the transfer
     * @param \RealtimeRegister\Model\TransferAction $action The action
     * @link https://realtimeregister.com/docs/api/domains/authorizeDomainTransfer/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function authorizeDomainTransferAsyncWithHttpInfo(
        string $domainName,
        int $processId,
        \RealtimeRegister\Model\TransferAction $action,
    ): PromiseInterface {
        return $this->sendAsync('authorizeDomainTransfer', $this->authorizeDomainTransferRequest($domainName, $processId, $action));
    }

    /**
     * The request of authorizeDomainTransfer, every parameter of the operation included.
     *
     * @throws InvalidArgumentException
     */
    private function authorizeDomainTransferRequest(
        string $domainName,
        int $processId,
        \RealtimeRegister\Model\TransferAction $action,
    ): Request {
        ObjectSerializer::refuseUnrecognized($domainName, $processId, $action);
        if (strlen($domainName) > 255) {
            throw new InvalidArgumentException('$domainName of authorizeDomainTransfer is longer than 255 characters');
        }
        if (strlen($domainName) < 3) {
            throw new InvalidArgumentException('$domainName of authorizeDomainTransfer is shorter than 3 characters');
        }
        $resourcePath = '/domains/{domainName}/transfer/{processId}/{action}';
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';

        $resourcePath = str_replace(
            '{domainName}',
            ObjectSerializer::toPathValue($domainName, 'domainName'),
            $resourcePath
        );
        $resourcePath = str_replace(
            '{processId}',
            ObjectSerializer::toPathValue($processId, 'processId'),
            $resourcePath
        );
        $resourcePath = str_replace(
            '{action}',
            ObjectSerializer::toPathValue($action->value, 'action'),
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
     * Check Domain Availability
     *
     * Used to check availability of a domain name
     *
     * @param string $domainName The domain name
     * @param string|null $languageCode For IDN domains, the TLD specific language code for the domain name
     * @param bool|null $renewPrice If true, for available premium domains include a renewal price alongside the acquisition price
     * @link https://realtimeregister.com/docs/api/domains/checkDomain/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return \RealtimeRegister\Model\CheckDomainResponse
     */
    public function checkDomain(
        string $domainName,
        ?string $languageCode = null,
        ?bool $renewPrice = null,
    ): \RealtimeRegister\Model\CheckDomainResponse {
        $response = $this->send('checkDomain', $this->checkDomainRequest($domainName, $languageCode, $renewPrice));
        return $response->getData();
    }

    /**
     * checkDomain(), with the status code and the response headers next to the decoded body.
     *
     * @param string $domainName The domain name
     * @param string|null $languageCode For IDN domains, the TLD specific language code for the domain name
     * @param bool|null $renewPrice If true, for available premium domains include a renewal price alongside the acquisition price
     * @link https://realtimeregister.com/docs/api/domains/checkDomain/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return ApiResponse<\RealtimeRegister\Model\CheckDomainResponse>
     */
    public function checkDomainWithHttpInfo(
        string $domainName,
        ?string $languageCode = null,
        ?bool $renewPrice = null,
    ): ApiResponse {
        return $this->send('checkDomain', $this->checkDomainRequest($domainName, $languageCode, $renewPrice));
    }

    /**
     * checkDomain(), sent without waiting: the promise resolves to what checkDomain()
     * returns,
     * and rejects with the exception it throws.
     *
     * @param string $domainName The domain name
     * @param string|null $languageCode For IDN domains, the TLD specific language code for the domain name
     * @param bool|null $renewPrice If true, for available premium domains include a renewal price alongside the acquisition price
     * @link https://realtimeregister.com/docs/api/domains/checkDomain/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function checkDomainAsync(
        string $domainName,
        ?string $languageCode = null,
        ?bool $renewPrice = null,
    ): PromiseInterface {
        return $this->sendAsync('checkDomain', $this->checkDomainRequest($domainName, $languageCode, $renewPrice))
            ->then(static function (ApiResponse $response) {
                return $response->getData();
            });
    }

    /**
     * checkDomainWithHttpInfo(), sent without waiting: the promise resolves to the ApiResponse.
     *
     * @param string $domainName The domain name
     * @param string|null $languageCode For IDN domains, the TLD specific language code for the domain name
     * @param bool|null $renewPrice If true, for available premium domains include a renewal price alongside the acquisition price
     * @link https://realtimeregister.com/docs/api/domains/checkDomain/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function checkDomainAsyncWithHttpInfo(
        string $domainName,
        ?string $languageCode = null,
        ?bool $renewPrice = null,
    ): PromiseInterface {
        return $this->sendAsync('checkDomain', $this->checkDomainRequest($domainName, $languageCode, $renewPrice));
    }

    /**
     * The request of checkDomain, every parameter of the operation included.
     *
     * @throws InvalidArgumentException
     */
    private function checkDomainRequest(
        string $domainName,
        ?string $languageCode = null,
        ?bool $renewPrice = null,
    ): Request {
        ObjectSerializer::refuseUnrecognized($domainName, $languageCode, $renewPrice);
        if (strlen($domainName) > 255) {
            throw new InvalidArgumentException('$domainName of checkDomain is longer than 255 characters');
        }
        if (strlen($domainName) < 3) {
            throw new InvalidArgumentException('$domainName of checkDomain is shorter than 3 characters');
        }
        if ($languageCode !== null && strlen($languageCode) > 10) {
            throw new InvalidArgumentException('$languageCode of checkDomain is longer than 10 characters');
        }
        if ($languageCode !== null && strlen($languageCode) < 1) {
            throw new InvalidArgumentException('$languageCode of checkDomain is shorter than 1 characters');
        }
        $resourcePath = '/domains/{domainName}/check';
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';

        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $languageCode,
            'languageCode',
            false
        ));
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $renewPrice,
            'renewPrice',
            false
        ));
        $resourcePath = str_replace(
            '{domainName}',
            ObjectSerializer::toPathValue($domainName, 'domainName'),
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
     * Create Domain
     *
     * Used to register a new domain name
     *
     * For more information about DNS zone operations and the interactions with domains see our
     * [Knowledge Base](https://kb.realtimeregister.com/article/355-dns-zones).
     *
     *
     * Starts a process, so the result comes back in a ProcessResponse.
     * getResult() is the decoded body.
     * getProcessId() is the `X-Process-Id` that ties the api's notifications and
     * GET /processes/{id} to this call, null when the answer carried none. isAsync() is
     * true when the api answered 202: it accepted the command and a notification follows.
     *
     * @param string $domainName The domain name
     * @param \RealtimeRegister\Model\CreateDomainCommand $command
     * @link https://realtimeregister.com/docs/api/domains/createDomain/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return \RealtimeRegister\ProcessResponse<\RealtimeRegister\Model\CreateDomainResponse>
     */
    public function createDomain(
        string $domainName,
        \RealtimeRegister\Model\CreateDomainCommand $command,
    ): \RealtimeRegister\ProcessResponse {
        $response = $this->send('createDomain', $this->createDomainRequest($domainName, $command));
        // the status and the X-Process-Id say whether and which process runs on: a bare
        // body would drop both, so the plain call keeps them next to it
        return \RealtimeRegister\ProcessResponse::fromResponse($response);
    }

    /**
     * createDomain(), with the status code and the response headers next to the decoded body.
     *
     * @param string $domainName The domain name
     * @param \RealtimeRegister\Model\CreateDomainCommand $command
     * @link https://realtimeregister.com/docs/api/domains/createDomain/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return ApiResponse<\RealtimeRegister\Model\CreateDomainResponse>
     */
    public function createDomainWithHttpInfo(
        string $domainName,
        \RealtimeRegister\Model\CreateDomainCommand $command,
    ): ApiResponse {
        return $this->send('createDomain', $this->createDomainRequest($domainName, $command));
    }

    /**
     * createDomain(), sent without waiting: the promise resolves to what createDomain()
     * returns - its isAsync() is the api's 202, not how this method was called,
     * and rejects with the exception it throws.
     *
     * @param string $domainName The domain name
     * @param \RealtimeRegister\Model\CreateDomainCommand $command
     * @link https://realtimeregister.com/docs/api/domains/createDomain/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function createDomainAsync(
        string $domainName,
        \RealtimeRegister\Model\CreateDomainCommand $command,
    ): PromiseInterface {
        return $this->sendAsync('createDomain', $this->createDomainRequest($domainName, $command))
            ->then(static function (ApiResponse $response) {
                return \RealtimeRegister\ProcessResponse::fromResponse($response);
            });
    }

    /**
     * createDomainWithHttpInfo(), sent without waiting: the promise resolves to the ApiResponse.
     *
     * @param string $domainName The domain name
     * @param \RealtimeRegister\Model\CreateDomainCommand $command
     * @link https://realtimeregister.com/docs/api/domains/createDomain/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function createDomainAsyncWithHttpInfo(
        string $domainName,
        \RealtimeRegister\Model\CreateDomainCommand $command,
    ): PromiseInterface {
        return $this->sendAsync('createDomain', $this->createDomainRequest($domainName, $command));
    }

    /**
     * What createDomain() would cost, without performing it: the same request, which the
     * api answers with a quote instead of acting on it.
     *
     * @param string $domainName The domain name
     * @param \RealtimeRegister\Model\CreateDomainCommand $command
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     */
    public function createDomainAsQuote(
        string $domainName,
        \RealtimeRegister\Model\CreateDomainCommand $command,
    ): \RealtimeRegister\Model\QuoteResponse {
        $request = $this->createDomainRequest($domainName, $command);
        $request = $request->withUri(\GuzzleHttp\Psr7\Uri::withQueryValue($request->getUri(), 'quote', 'true'));
        try {
            $response = $this->client->send($request, $this->createHttpClientOption());
        } catch (TransferException $e) {
            throw $this->failure('createDomain', $e);
        }
        return $this->handleResponseWithDataType('\RealtimeRegister\Model\QuoteResponse', $request, $response)->getData();
    }

    /**
     * The request of createDomain, every parameter of the operation included.
     *
     * @throws InvalidArgumentException
     */
    private function createDomainRequest(
        string $domainName,
        \RealtimeRegister\Model\CreateDomainCommand $command,
    ): Request {
        ObjectSerializer::refuseUnrecognized($domainName, $command);
        if (strlen($domainName) > 255) {
            throw new InvalidArgumentException('$domainName of createDomain is longer than 255 characters');
        }
        if (strlen($domainName) < 3) {
            throw new InvalidArgumentException('$domainName of createDomain is shorter than 3 characters');
        }
        $resourcePath = '/domains/{domainName}';
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';

        $resourcePath = str_replace(
            '{domainName}',
            ObjectSerializer::toPathValue($domainName, 'domainName'),
            $resourcePath
        );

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
            $httpBody = json_encode(ObjectSerializer::sanitizeForSerialization($command, '\RealtimeRegister\Model\CreateDomainCommand'), JSON_THROW_ON_ERROR);
        } catch (\JsonException $e) {
            throw new InvalidArgumentException('createDomain: the command cannot be written as json: ' . $e->getMessage(), 0, $e);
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
     * Delete Domain
     *
     * Used to delete a domain
     *
     * Starts a process, so the result comes back in a ProcessResponse.
     * getResult() is the decoded body.
     * getProcessId() is the `X-Process-Id` that ties the api's notifications and
     * GET /processes/{id} to this call, null when the answer carried none. isAsync() is
     * true when the api answered 202: it accepted the command and a notification follows.
     *
     * @param string $domainName The domain name
     * @link https://realtimeregister.com/docs/api/domains/deleteDomain/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return \RealtimeRegister\ProcessResponse<\RealtimeRegister\Model\DomainResponse>
     */
    public function deleteDomain(
        string $domainName,
    ): \RealtimeRegister\ProcessResponse {
        $response = $this->send('deleteDomain', $this->deleteDomainRequest($domainName));
        // the status and the X-Process-Id say whether and which process runs on: a bare
        // body would drop both, so the plain call keeps them next to it
        return \RealtimeRegister\ProcessResponse::fromResponse($response);
    }

    /**
     * deleteDomain(), with the status code and the response headers next to the decoded body.
     *
     * @param string $domainName The domain name
     * @link https://realtimeregister.com/docs/api/domains/deleteDomain/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return ApiResponse<\RealtimeRegister\Model\DomainResponse>
     */
    public function deleteDomainWithHttpInfo(
        string $domainName,
    ): ApiResponse {
        return $this->send('deleteDomain', $this->deleteDomainRequest($domainName));
    }

    /**
     * deleteDomain(), sent without waiting: the promise resolves to what deleteDomain()
     * returns - its isAsync() is the api's 202, not how this method was called,
     * and rejects with the exception it throws.
     *
     * @param string $domainName The domain name
     * @link https://realtimeregister.com/docs/api/domains/deleteDomain/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function deleteDomainAsync(
        string $domainName,
    ): PromiseInterface {
        return $this->sendAsync('deleteDomain', $this->deleteDomainRequest($domainName))
            ->then(static function (ApiResponse $response) {
                return \RealtimeRegister\ProcessResponse::fromResponse($response);
            });
    }

    /**
     * deleteDomainWithHttpInfo(), sent without waiting: the promise resolves to the ApiResponse.
     *
     * @param string $domainName The domain name
     * @link https://realtimeregister.com/docs/api/domains/deleteDomain/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function deleteDomainAsyncWithHttpInfo(
        string $domainName,
    ): PromiseInterface {
        return $this->sendAsync('deleteDomain', $this->deleteDomainRequest($domainName));
    }

    /**
     * The request of deleteDomain, every parameter of the operation included.
     *
     * @throws InvalidArgumentException
     */
    private function deleteDomainRequest(
        string $domainName,
    ): Request {
        ObjectSerializer::refuseUnrecognized($domainName);
        if (strlen($domainName) > 255) {
            throw new InvalidArgumentException('$domainName of deleteDomain is longer than 255 characters');
        }
        if (strlen($domainName) < 3) {
            throw new InvalidArgumentException('$domainName of deleteDomain is shorter than 3 characters');
        }
        $resourcePath = '/domains/{domainName}';
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';

        $resourcePath = str_replace(
            '{domainName}',
            ObjectSerializer::toPathValue($domainName, 'domainName'),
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
     * Get domain
     *
     * The response fields marked with _Gateway_ are only available on gateway accounts and only for users with the `VIEW_REGISTRY_ACCOUNT` permission.
     *
     * @param string $domainName The domain name
     * @link https://realtimeregister.com/docs/api/domains/getDomain/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return \RealtimeRegister\Model\Domain
     */
    public function getDomain(
        string $domainName,
    ): \RealtimeRegister\Model\Domain {
        $response = $this->send('getDomain', $this->getDomainRequest($domainName, null));
        return $response->getData();
    }

    /**
     * getDomain(), with the status code and the response headers next to the decoded body.
     *
     * @param string $domainName The domain name
     * @link https://realtimeregister.com/docs/api/domains/getDomain/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return ApiResponse<\RealtimeRegister\Model\Domain>
     */
    public function getDomainWithHttpInfo(
        string $domainName,
    ): ApiResponse {
        return $this->send('getDomain', $this->getDomainRequest($domainName, null));
    }

    /**
     * getDomain(), sent without waiting: the promise resolves to what getDomain()
     * returns,
     * and rejects with the exception it throws.
     *
     * @param string $domainName The domain name
     * @link https://realtimeregister.com/docs/api/domains/getDomain/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function getDomainAsync(
        string $domainName,
    ): PromiseInterface {
        return $this->sendAsync('getDomain', $this->getDomainRequest($domainName, null))
            ->then(static function (ApiResponse $response) {
                return $response->getData();
            });
    }

    /**
     * getDomainWithHttpInfo(), sent without waiting: the promise resolves to the ApiResponse.
     *
     * @param string $domainName The domain name
     * @link https://realtimeregister.com/docs/api/domains/getDomain/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function getDomainAsyncWithHttpInfo(
        string $domainName,
    ): PromiseInterface {
        return $this->sendAsync('getDomain', $this->getDomainRequest($domainName, null));
    }

    /**
     * getDomain() with a `fields` selection. The answer holds the selected fields and the
     * ones the api always adds, so it reads as SparseDomain: \RealtimeRegister\Model\Domain with every
     * property optional. getDomain() answers the whole model, its required properties
     * non-null.
     *
     * @param string $domainName The domain name
     * @param non-empty-list<\RealtimeRegister\Model\DomainFields|\RealtimeRegister\FieldText> $fields the fields to answer with
     * @link https://realtimeregister.com/docs/api/domains/getDomain/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when $fields selects nothing
     */
    public function getDomainSparse(
        string $domainName,
        array $fields,
    ): \RealtimeRegister\Model\SparseDomain {
        return $this->getDomainSparseWithHttpInfo(domainName: $domainName, fields: $fields)->getData();
    }

    /**
     * getDomainSparse(), with the status code and the response headers.
     *
     * @param string $domainName The domain name
     * @param non-empty-list<\RealtimeRegister\Model\DomainFields|\RealtimeRegister\FieldText> $fields the fields to answer with
     * @link https://realtimeregister.com/docs/api/domains/getDomain/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when $fields selects nothing
     * @return ApiResponse<\RealtimeRegister\Model\SparseDomain>
     */
    public function getDomainSparseWithHttpInfo(
        string $domainName,
        array $fields,
    ): ApiResponse {
        if ($fields === []) {
            throw new InvalidArgumentException('getDomainSparse requires a fields selection; getDomain answers the whole model');
        }
        return $this->send('getDomain', $this->getDomainRequest($domainName, $fields), '\RealtimeRegister\Model\SparseDomain');
    }

    /**
     * The request of getDomain, every parameter of the operation included.
     *
     * @throws InvalidArgumentException
     */
    private function getDomainRequest(
        string $domainName,
        ?array $fields = null,
    ): Request {
        ObjectSerializer::refuseUnrecognized($domainName, $fields);
        if (strlen($domainName) > 255) {
            throw new InvalidArgumentException('$domainName of getDomain is longer than 255 characters');
        }
        if (strlen($domainName) < 3) {
            throw new InvalidArgumentException('$domainName of getDomain is shorter than 3 characters');
        }
        $resourcePath = '/domains/{domainName}';
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';

        $queryParams = \RealtimeRegister\FieldText::addToQuery($queryParams, $fields, \RealtimeRegister\Model\DomainFields::class);
        $resourcePath = str_replace(
            '{domainName}',
            ObjectSerializer::toPathValue($domainName, 'domainName'),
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
     * Get domain transfer information
     *
     * Used to get the status of a domain transfer. Omit the process ID (use the variant of this call without it) to retrieve the most recent transfer for the domain.
     *
     * @param string $domainName The domain name
     * @param int $processId Process ID of the transfer
     * @link https://realtimeregister.com/docs/api/domains/getDomainTransferInfo/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return \RealtimeRegister\Model\TransferDomainResponse
     */
    public function getDomainTransferInfo(
        string $domainName,
        int $processId,
    ): \RealtimeRegister\Model\TransferDomainResponse {
        $response = $this->send('getDomainTransferInfo', $this->getDomainTransferInfoRequest($domainName, $processId));
        return $response->getData();
    }

    /**
     * getDomainTransferInfo(), with the status code and the response headers next to the decoded body.
     *
     * @param string $domainName The domain name
     * @param int $processId Process ID of the transfer
     * @link https://realtimeregister.com/docs/api/domains/getDomainTransferInfo/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return ApiResponse<\RealtimeRegister\Model\TransferDomainResponse>
     */
    public function getDomainTransferInfoWithHttpInfo(
        string $domainName,
        int $processId,
    ): ApiResponse {
        return $this->send('getDomainTransferInfo', $this->getDomainTransferInfoRequest($domainName, $processId));
    }

    /**
     * getDomainTransferInfo(), sent without waiting: the promise resolves to what getDomainTransferInfo()
     * returns,
     * and rejects with the exception it throws.
     *
     * @param string $domainName The domain name
     * @param int $processId Process ID of the transfer
     * @link https://realtimeregister.com/docs/api/domains/getDomainTransferInfo/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function getDomainTransferInfoAsync(
        string $domainName,
        int $processId,
    ): PromiseInterface {
        return $this->sendAsync('getDomainTransferInfo', $this->getDomainTransferInfoRequest($domainName, $processId))
            ->then(static function (ApiResponse $response) {
                return $response->getData();
            });
    }

    /**
     * getDomainTransferInfoWithHttpInfo(), sent without waiting: the promise resolves to the ApiResponse.
     *
     * @param string $domainName The domain name
     * @param int $processId Process ID of the transfer
     * @link https://realtimeregister.com/docs/api/domains/getDomainTransferInfo/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function getDomainTransferInfoAsyncWithHttpInfo(
        string $domainName,
        int $processId,
    ): PromiseInterface {
        return $this->sendAsync('getDomainTransferInfo', $this->getDomainTransferInfoRequest($domainName, $processId));
    }

    /**
     * The request of getDomainTransferInfo, every parameter of the operation included.
     *
     * @throws InvalidArgumentException
     */
    private function getDomainTransferInfoRequest(
        string $domainName,
        int $processId,
    ): Request {
        ObjectSerializer::refuseUnrecognized($domainName, $processId);
        if (strlen($domainName) > 255) {
            throw new InvalidArgumentException('$domainName of getDomainTransferInfo is longer than 255 characters');
        }
        if (strlen($domainName) < 3) {
            throw new InvalidArgumentException('$domainName of getDomainTransferInfo is shorter than 3 characters');
        }
        $resourcePath = '/domains/{domainName}/transfer/{processId}';
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';

        $resourcePath = str_replace(
            '{domainName}',
            ObjectSerializer::toPathValue($domainName, 'domainName'),
            $resourcePath
        );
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
            'GET',
            $this->config->getHost() . $resourcePath . ($query ? "?{$query}" : ''),
            $headers,
            $httpBody
        );
    }

    /**
     * Get domain DNS zone
     *
     * Used to get the managed DNS zone of a domain, without having to look up the ID of the zone
     *
     * @param string $domainName The domain name
     * @link https://realtimeregister.com/docs/api/domains/getDomainZone/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return \RealtimeRegister\Model\DnsZone
     */
    public function getDomainZone(
        string $domainName,
    ): \RealtimeRegister\Model\DnsZone {
        $response = $this->send('getDomainZone', $this->getDomainZoneRequest($domainName));
        return $response->getData();
    }

    /**
     * getDomainZone(), with the status code and the response headers next to the decoded body.
     *
     * @param string $domainName The domain name
     * @link https://realtimeregister.com/docs/api/domains/getDomainZone/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return ApiResponse<\RealtimeRegister\Model\DnsZone>
     */
    public function getDomainZoneWithHttpInfo(
        string $domainName,
    ): ApiResponse {
        return $this->send('getDomainZone', $this->getDomainZoneRequest($domainName));
    }

    /**
     * getDomainZone(), sent without waiting: the promise resolves to what getDomainZone()
     * returns,
     * and rejects with the exception it throws.
     *
     * @param string $domainName The domain name
     * @link https://realtimeregister.com/docs/api/domains/getDomainZone/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function getDomainZoneAsync(
        string $domainName,
    ): PromiseInterface {
        return $this->sendAsync('getDomainZone', $this->getDomainZoneRequest($domainName))
            ->then(static function (ApiResponse $response) {
                return $response->getData();
            });
    }

    /**
     * getDomainZoneWithHttpInfo(), sent without waiting: the promise resolves to the ApiResponse.
     *
     * @param string $domainName The domain name
     * @link https://realtimeregister.com/docs/api/domains/getDomainZone/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function getDomainZoneAsyncWithHttpInfo(
        string $domainName,
    ): PromiseInterface {
        return $this->sendAsync('getDomainZone', $this->getDomainZoneRequest($domainName));
    }

    /**
     * The request of getDomainZone, every parameter of the operation included.
     *
     * @throws InvalidArgumentException
     */
    private function getDomainZoneRequest(
        string $domainName,
    ): Request {
        ObjectSerializer::refuseUnrecognized($domainName);
        if (strlen($domainName) > 255) {
            throw new InvalidArgumentException('$domainName of getDomainZone is longer than 255 characters');
        }
        if (strlen($domainName) < 3) {
            throw new InvalidArgumentException('$domainName of getDomainZone is shorter than 3 characters');
        }
        $resourcePath = '/domains/{domainName}/zone';
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';

        $resourcePath = str_replace(
            '{domainName}',
            ObjectSerializer::toPathValue($domainName, 'domainName'),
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
     * Get domain transfer information
     *
     * Used to get the status of a domain transfer. This variant returns the most recent transfer for the domain; to retrieve a specific one, use the variant that takes a process ID.
     *
     * @param string $domainName The domain name
     * @link https://realtimeregister.com/docs/api/domains/getLatestDomainTransferInfo/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return \RealtimeRegister\Model\TransferDomainResponse
     */
    public function getLatestDomainTransferInfo(
        string $domainName,
    ): \RealtimeRegister\Model\TransferDomainResponse {
        $response = $this->send('getLatestDomainTransferInfo', $this->getLatestDomainTransferInfoRequest($domainName));
        return $response->getData();
    }

    /**
     * getLatestDomainTransferInfo(), with the status code and the response headers next to the decoded body.
     *
     * @param string $domainName The domain name
     * @link https://realtimeregister.com/docs/api/domains/getLatestDomainTransferInfo/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return ApiResponse<\RealtimeRegister\Model\TransferDomainResponse>
     */
    public function getLatestDomainTransferInfoWithHttpInfo(
        string $domainName,
    ): ApiResponse {
        return $this->send('getLatestDomainTransferInfo', $this->getLatestDomainTransferInfoRequest($domainName));
    }

    /**
     * getLatestDomainTransferInfo(), sent without waiting: the promise resolves to what getLatestDomainTransferInfo()
     * returns,
     * and rejects with the exception it throws.
     *
     * @param string $domainName The domain name
     * @link https://realtimeregister.com/docs/api/domains/getLatestDomainTransferInfo/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function getLatestDomainTransferInfoAsync(
        string $domainName,
    ): PromiseInterface {
        return $this->sendAsync('getLatestDomainTransferInfo', $this->getLatestDomainTransferInfoRequest($domainName))
            ->then(static function (ApiResponse $response) {
                return $response->getData();
            });
    }

    /**
     * getLatestDomainTransferInfoWithHttpInfo(), sent without waiting: the promise resolves to the ApiResponse.
     *
     * @param string $domainName The domain name
     * @link https://realtimeregister.com/docs/api/domains/getLatestDomainTransferInfo/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function getLatestDomainTransferInfoAsyncWithHttpInfo(
        string $domainName,
    ): PromiseInterface {
        return $this->sendAsync('getLatestDomainTransferInfo', $this->getLatestDomainTransferInfoRequest($domainName));
    }

    /**
     * The request of getLatestDomainTransferInfo, every parameter of the operation included.
     *
     * @throws InvalidArgumentException
     */
    private function getLatestDomainTransferInfoRequest(
        string $domainName,
    ): Request {
        ObjectSerializer::refuseUnrecognized($domainName);
        if (strlen($domainName) > 255) {
            throw new InvalidArgumentException('$domainName of getLatestDomainTransferInfo is longer than 255 characters');
        }
        if (strlen($domainName) < 3) {
            throw new InvalidArgumentException('$domainName of getLatestDomainTransferInfo is shorter than 3 characters');
        }
        $resourcePath = '/domains/{domainName}/transfer';
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';

        $resourcePath = str_replace(
            '{domainName}',
            ObjectSerializer::toPathValue($domainName, 'domainName'),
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
     * Info Domain
     *
     * Info domain call at registry of a domain name.
     *
     * @param string $domainName The domain name
     * @param string|null $authcode The auth code for a domain name when checking an external domain
     * @param \RealtimeRegister\Model\RecursiveType|null $type The recursion type for recursive registry calls.
     * @link https://realtimeregister.com/docs/api/domains/infoDomain/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return \RealtimeRegister\Model\DomainInfo
     */
    public function infoDomain(
        string $domainName,
        ?string $authcode = null,
        ?\RealtimeRegister\Model\RecursiveType $type = null,
    ): \RealtimeRegister\Model\DomainInfo {
        $response = $this->send('infoDomain', $this->infoDomainRequest($domainName, $authcode, $type));
        return $response->getData();
    }

    /**
     * infoDomain(), with the status code and the response headers next to the decoded body.
     *
     * @param string $domainName The domain name
     * @param string|null $authcode The auth code for a domain name when checking an external domain
     * @param \RealtimeRegister\Model\RecursiveType|null $type The recursion type for recursive registry calls.
     * @link https://realtimeregister.com/docs/api/domains/infoDomain/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return ApiResponse<\RealtimeRegister\Model\DomainInfo>
     */
    public function infoDomainWithHttpInfo(
        string $domainName,
        ?string $authcode = null,
        ?\RealtimeRegister\Model\RecursiveType $type = null,
    ): ApiResponse {
        return $this->send('infoDomain', $this->infoDomainRequest($domainName, $authcode, $type));
    }

    /**
     * infoDomain(), sent without waiting: the promise resolves to what infoDomain()
     * returns,
     * and rejects with the exception it throws.
     *
     * @param string $domainName The domain name
     * @param string|null $authcode The auth code for a domain name when checking an external domain
     * @param \RealtimeRegister\Model\RecursiveType|null $type The recursion type for recursive registry calls.
     * @link https://realtimeregister.com/docs/api/domains/infoDomain/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function infoDomainAsync(
        string $domainName,
        ?string $authcode = null,
        ?\RealtimeRegister\Model\RecursiveType $type = null,
    ): PromiseInterface {
        return $this->sendAsync('infoDomain', $this->infoDomainRequest($domainName, $authcode, $type))
            ->then(static function (ApiResponse $response) {
                return $response->getData();
            });
    }

    /**
     * infoDomainWithHttpInfo(), sent without waiting: the promise resolves to the ApiResponse.
     *
     * @param string $domainName The domain name
     * @param string|null $authcode The auth code for a domain name when checking an external domain
     * @param \RealtimeRegister\Model\RecursiveType|null $type The recursion type for recursive registry calls.
     * @link https://realtimeregister.com/docs/api/domains/infoDomain/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function infoDomainAsyncWithHttpInfo(
        string $domainName,
        ?string $authcode = null,
        ?\RealtimeRegister\Model\RecursiveType $type = null,
    ): PromiseInterface {
        return $this->sendAsync('infoDomain', $this->infoDomainRequest($domainName, $authcode, $type));
    }

    /**
     * The request of infoDomain, every parameter of the operation included.
     *
     * @throws InvalidArgumentException
     */
    private function infoDomainRequest(
        string $domainName,
        ?string $authcode = null,
        ?\RealtimeRegister\Model\RecursiveType $type = null,
    ): Request {
        ObjectSerializer::refuseUnrecognized($domainName, $authcode, $type);
        if (strlen($domainName) > 255) {
            throw new InvalidArgumentException('$domainName of infoDomain is longer than 255 characters');
        }
        if (strlen($domainName) < 3) {
            throw new InvalidArgumentException('$domainName of infoDomain is shorter than 3 characters');
        }
        if ($authcode !== null && strlen($authcode) > 64) {
            throw new InvalidArgumentException('$authcode of infoDomain is longer than 64 characters');
        }
        $resourcePath = '/domains/{domainName}/info';
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';

        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $authcode,
            'authcode',
            false
        ));
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $type?->value,
            'type',
            false
        ));
        $resourcePath = str_replace(
            '{domainName}',
            ObjectSerializer::toPathValue($domainName, 'domainName'),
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
     * List domains
     *
     * The response fields marked with _Gateway_ are only available on gateway accounts and only for users with the
     * `VIEW_REGISTRY_ACCOUNT` permission.
     *
     * The request parameters are expected in the generic listing request format, available filter and order fields are listed
     * below.
     *
     * | Name            | Type                | Sortable |
     * | --------------- | ------------------- | -------- |
     * | domainName      | String              | ✓        |
     * | createdDate     | Timestamp           | ✓        |
     * | updatedDate     | Timestamp           | ✓        |
     * | expiryDate      | Timestamp           | ✓        |
     * | registrant      | String              | ✓        |
     * | brand           | String              | ✓        |
     * | autoRenew       | Boolean             | ✓        |
     * | childHosts      | List <String> |          |
     * | languageCode    | String              | ✓        |
     * | ns              | List <String> |          |
     * | publicKey       | List <String> |          |
     * | status          | List <Enum>   |          |
     * | admin           | String              |          |
     * | billing         | String              |          |
     * | tech            | String              |          |
     * | dnsSec          | Boolean             |          |
     * | privacyProtect  | Boolean             |          |
     * | premium         | Boolean             |          |
     * | gateway         | Boolean             |          |
     * | tld             | String              | ✓        |
     * | sld             | String              | ✓        |
     * | autoRenewPeriod | Integer             |          |
     * | registryAccount | String              | ✓        |
     * | registry        | String              | ✓        |
     * | zone            | Enum                | ✓        |
     * | template        | String              | ✓        |
     *
     *
     * `$filter` takes the conditions the field handles of
     * \RealtimeRegister\Model\DomainFilter make, each sent as one query parameter in the order
     * given, and `$order` the values of \RealtimeRegister\Model\DomainOrder.
     *
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\DomainFilter>>|null $filter Filtering is used to select a subset of entities. The specific fields that support filtering differ
     * per listing. Specifying multiple filters on the same field is supported.
     *
     * Filter parameters are structured so that the key contains the field to filter and the operator
     * separated by a colon (":") and the value is the value to apply the operator to. The colon and
     * operator are optional and will default to the equal ("eq") operator, the allowed operator types
     * differ per field type.
     *
     * @param list<\RealtimeRegister\Model\DomainOrder|\RealtimeRegister\OrderText>|null $order The field to use for ordering, default differs per listing. When prefixed with a minus sign ("-") ordering will be descending. To order by multiple fields, pass them as a comma separated list ("order=-createdDate,domainName"); they are applied in the order they appear. For backwards compatibility the parameter may also be repeated ("order=-createdDate&order=domainName").
     * @param int|null $offset The offset to start at (the api's default: 0)
     * @param int|null $limit The number of entities to request, defaults to 10. A count only query can be done with a limit of 0. (the api's default: 10)
     * @param string|null $q Generic search over all fields
     * @param bool|null $total The default is to return a total count of all matched entities in the result, if this is not necessary it can be omitted with this flag. This will result in a speed improvement (the api's default: true)
     * @link https://realtimeregister.com/docs/api/domains/listDomains/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return \RealtimeRegister\Model\DomainsList
     */
    public function listDomains(
        ?array $filter = null,
        ?array $order = null,
        ?int $offset = null,
        ?int $limit = null,
        ?string $q = null,
        ?bool $total = null,
    ): \RealtimeRegister\Model\DomainsList {
        $response = $this->send('listDomains', $this->listDomainsRequest($filter, $order, $offset, $limit, null, $q, $total, null));
        return $response->getData();
    }

    /**
     * listDomains(), with the status code and the response headers next to the decoded body.
     *
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\DomainFilter>>|null $filter Filtering is used to select a subset of entities. The specific fields that support filtering differ
     * per listing. Specifying multiple filters on the same field is supported.
     *
     * Filter parameters are structured so that the key contains the field to filter and the operator
     * separated by a colon (":") and the value is the value to apply the operator to. The colon and
     * operator are optional and will default to the equal ("eq") operator, the allowed operator types
     * differ per field type.
     *
     * @param list<\RealtimeRegister\Model\DomainOrder|\RealtimeRegister\OrderText>|null $order The field to use for ordering, default differs per listing. When prefixed with a minus sign ("-") ordering will be descending. To order by multiple fields, pass them as a comma separated list ("order=-createdDate,domainName"); they are applied in the order they appear. For backwards compatibility the parameter may also be repeated ("order=-createdDate&order=domainName").
     * @param int|null $offset The offset to start at (the api's default: 0)
     * @param int|null $limit The number of entities to request, defaults to 10. A count only query can be done with a limit of 0. (the api's default: 10)
     * @param string|null $q Generic search over all fields
     * @param bool|null $total The default is to return a total count of all matched entities in the result, if this is not necessary it can be omitted with this flag. This will result in a speed improvement (the api's default: true)
     * @link https://realtimeregister.com/docs/api/domains/listDomains/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return ApiResponse<\RealtimeRegister\Model\DomainsList>
     */
    public function listDomainsWithHttpInfo(
        ?array $filter = null,
        ?array $order = null,
        ?int $offset = null,
        ?int $limit = null,
        ?string $q = null,
        ?bool $total = null,
    ): ApiResponse {
        return $this->send('listDomains', $this->listDomainsRequest($filter, $order, $offset, $limit, null, $q, $total, null));
    }

    /**
     * listDomains(), sent without waiting: the promise resolves to what listDomains()
     * returns,
     * and rejects with the exception it throws.
     *
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\DomainFilter>>|null $filter Filtering is used to select a subset of entities. The specific fields that support filtering differ
     * per listing. Specifying multiple filters on the same field is supported.
     *
     * Filter parameters are structured so that the key contains the field to filter and the operator
     * separated by a colon (":") and the value is the value to apply the operator to. The colon and
     * operator are optional and will default to the equal ("eq") operator, the allowed operator types
     * differ per field type.
     *
     * @param list<\RealtimeRegister\Model\DomainOrder|\RealtimeRegister\OrderText>|null $order The field to use for ordering, default differs per listing. When prefixed with a minus sign ("-") ordering will be descending. To order by multiple fields, pass them as a comma separated list ("order=-createdDate,domainName"); they are applied in the order they appear. For backwards compatibility the parameter may also be repeated ("order=-createdDate&order=domainName").
     * @param int|null $offset The offset to start at (the api's default: 0)
     * @param int|null $limit The number of entities to request, defaults to 10. A count only query can be done with a limit of 0. (the api's default: 10)
     * @param string|null $q Generic search over all fields
     * @param bool|null $total The default is to return a total count of all matched entities in the result, if this is not necessary it can be omitted with this flag. This will result in a speed improvement (the api's default: true)
     * @link https://realtimeregister.com/docs/api/domains/listDomains/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function listDomainsAsync(
        ?array $filter = null,
        ?array $order = null,
        ?int $offset = null,
        ?int $limit = null,
        ?string $q = null,
        ?bool $total = null,
    ): PromiseInterface {
        return $this->sendAsync('listDomains', $this->listDomainsRequest($filter, $order, $offset, $limit, null, $q, $total, null))
            ->then(static function (ApiResponse $response) {
                return $response->getData();
            });
    }

    /**
     * listDomainsWithHttpInfo(), sent without waiting: the promise resolves to the ApiResponse.
     *
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\DomainFilter>>|null $filter Filtering is used to select a subset of entities. The specific fields that support filtering differ
     * per listing. Specifying multiple filters on the same field is supported.
     *
     * Filter parameters are structured so that the key contains the field to filter and the operator
     * separated by a colon (":") and the value is the value to apply the operator to. The colon and
     * operator are optional and will default to the equal ("eq") operator, the allowed operator types
     * differ per field type.
     *
     * @param list<\RealtimeRegister\Model\DomainOrder|\RealtimeRegister\OrderText>|null $order The field to use for ordering, default differs per listing. When prefixed with a minus sign ("-") ordering will be descending. To order by multiple fields, pass them as a comma separated list ("order=-createdDate,domainName"); they are applied in the order they appear. For backwards compatibility the parameter may also be repeated ("order=-createdDate&order=domainName").
     * @param int|null $offset The offset to start at (the api's default: 0)
     * @param int|null $limit The number of entities to request, defaults to 10. A count only query can be done with a limit of 0. (the api's default: 10)
     * @param string|null $q Generic search over all fields
     * @param bool|null $total The default is to return a total count of all matched entities in the result, if this is not necessary it can be omitted with this flag. This will result in a speed improvement (the api's default: true)
     * @link https://realtimeregister.com/docs/api/domains/listDomains/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function listDomainsAsyncWithHttpInfo(
        ?array $filter = null,
        ?array $order = null,
        ?int $offset = null,
        ?int $limit = null,
        ?string $q = null,
        ?bool $total = null,
    ): PromiseInterface {
        return $this->sendAsync('listDomains', $this->listDomainsRequest($filter, $order, $offset, $limit, null, $q, $total, null));
    }

    /**
     * listDomains() with a `fields` selection. The answer holds the selected fields and the
     * ones the api always adds, so it reads as SparseDomainsList: \RealtimeRegister\Model\DomainsList with every
     * property optional. listDomains() answers the whole model, its required properties
     * non-null.
     *
     * @param non-empty-list<\RealtimeRegister\Model\DomainFields|\RealtimeRegister\FieldText> $fields the fields to answer with
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\DomainFilter>>|null $filter Filtering is used to select a subset of entities. The specific fields that support filtering differ
     * per listing. Specifying multiple filters on the same field is supported.
     *
     * Filter parameters are structured so that the key contains the field to filter and the operator
     * separated by a colon (":") and the value is the value to apply the operator to. The colon and
     * operator are optional and will default to the equal ("eq") operator, the allowed operator types
     * differ per field type.
     *
     * @param list<\RealtimeRegister\Model\DomainOrder|\RealtimeRegister\OrderText>|null $order The field to use for ordering, default differs per listing. When prefixed with a minus sign ("-") ordering will be descending. To order by multiple fields, pass them as a comma separated list ("order=-createdDate,domainName"); they are applied in the order they appear. For backwards compatibility the parameter may also be repeated ("order=-createdDate&order=domainName").
     * @param int|null $offset The offset to start at (the api's default: 0)
     * @param int|null $limit The number of entities to request, defaults to 10. A count only query can be done with a limit of 0. (the api's default: 10)
     * @param string|null $q Generic search over all fields
     * @param bool|null $total The default is to return a total count of all matched entities in the result, if this is not necessary it can be omitted with this flag. This will result in a speed improvement (the api's default: true)
     * @link https://realtimeregister.com/docs/api/domains/listDomains/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when $fields selects nothing
     */
    public function listDomainsSparse(
        array $fields,
        ?array $filter = null,
        ?array $order = null,
        ?int $offset = null,
        ?int $limit = null,
        ?string $q = null,
        ?bool $total = null,
    ): \RealtimeRegister\Model\SparseDomainsList {
        return $this->listDomainsSparseWithHttpInfo(filter: $filter, order: $order, offset: $offset, limit: $limit, fields: $fields, q: $q, total: $total, )->getData();
    }

    /**
     * listDomainsSparse(), with the status code and the response headers.
     *
     * @param non-empty-list<\RealtimeRegister\Model\DomainFields|\RealtimeRegister\FieldText> $fields the fields to answer with
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\DomainFilter>>|null $filter Filtering is used to select a subset of entities. The specific fields that support filtering differ
     * per listing. Specifying multiple filters on the same field is supported.
     *
     * Filter parameters are structured so that the key contains the field to filter and the operator
     * separated by a colon (":") and the value is the value to apply the operator to. The colon and
     * operator are optional and will default to the equal ("eq") operator, the allowed operator types
     * differ per field type.
     *
     * @param list<\RealtimeRegister\Model\DomainOrder|\RealtimeRegister\OrderText>|null $order The field to use for ordering, default differs per listing. When prefixed with a minus sign ("-") ordering will be descending. To order by multiple fields, pass them as a comma separated list ("order=-createdDate,domainName"); they are applied in the order they appear. For backwards compatibility the parameter may also be repeated ("order=-createdDate&order=domainName").
     * @param int|null $offset The offset to start at (the api's default: 0)
     * @param int|null $limit The number of entities to request, defaults to 10. A count only query can be done with a limit of 0. (the api's default: 10)
     * @param string|null $q Generic search over all fields
     * @param bool|null $total The default is to return a total count of all matched entities in the result, if this is not necessary it can be omitted with this flag. This will result in a speed improvement (the api's default: true)
     * @link https://realtimeregister.com/docs/api/domains/listDomains/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when $fields selects nothing
     * @return ApiResponse<\RealtimeRegister\Model\SparseDomainsList>
     */
    public function listDomainsSparseWithHttpInfo(
        array $fields,
        ?array $filter = null,
        ?array $order = null,
        ?int $offset = null,
        ?int $limit = null,
        ?string $q = null,
        ?bool $total = null,
    ): ApiResponse {
        if ($fields === []) {
            throw new InvalidArgumentException('listDomainsSparse requires a fields selection; listDomains answers the whole model');
        }
        return $this->send('listDomains', $this->listDomainsRequest($filter, $order, $offset, $limit, $fields, $q, $total, null), '\RealtimeRegister\Model\SparseDomainsList');
    }

    /**
     * How many records listDomains() matches, without reading any: `$filter` and `$q`
     * select them as they do on the listing. It asks with `limit=0`, which the api answers
     * with the count alone.
     *
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\DomainFilter>>|null $filter
     * @param string|null $q generic search over all fields
     *
     * @throws ApiException on an error status, or an answer that holds no total
     */
    public function countDomains(?array $filter = null, ?string $q = null): int
    {
        $listing = $this->listDomains(filter: $filter, q: $q, limit: 0);
        $total = $listing->getPagination()->getTotal();
        if ($total === null) {
            throw new ApiException("listDomains: the api's answer to a count holds no total");
        }
        return $total;
    }

    /**
     * Every page of listDomains(), fetched one at a time as the loop asks for the next.
     * `$offset` is where the walk starts and `$limit` the page size; the other arguments are
     * listDomains()'s. The walk ends on a short or empty page, or at the total.
     *
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\DomainFilter>>|null $filter Filtering is used to select a subset of entities. The specific fields that support filtering differ
     * per listing. Specifying multiple filters on the same field is supported.
     *
     * Filter parameters are structured so that the key contains the field to filter and the operator
     * separated by a colon (":") and the value is the value to apply the operator to. The colon and
     * operator are optional and will default to the equal ("eq") operator, the allowed operator types
     * differ per field type.
     *
     * @param list<\RealtimeRegister\Model\DomainOrder|\RealtimeRegister\OrderText>|null $order The field to use for ordering, default differs per listing. When prefixed with a minus sign ("-") ordering will be descending. To order by multiple fields, pass them as a comma separated list ("order=-createdDate,domainName"); they are applied in the order they appear. For backwards compatibility the parameter may also be repeated ("order=-createdDate&order=domainName").
     * @param int|null $offset The offset to start at (the api's default: 0)
     * @param int|null $limit The number of entities to request, defaults to 10. A count only query can be done with a limit of 0. (the api's default: 10)
     * @param string|null $q Generic search over all fields
     * @param bool|null $total The default is to return a total count of all matched entities in the result, if this is not necessary it can be omitted with this flag. This will result in a speed improvement (the api's default: true)
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @return \Generator<int, \RealtimeRegister\Page<\RealtimeRegister\Model\Domain>>
     */
    public function listDomainsPages(
        ?array $filter = null,
        ?array $order = null,
        ?int $offset = null,
        ?int $limit = null,
        ?string $q = null,
        ?bool $total = null,
    ): \Generator {
        $arguments = ['filter' => $filter, 'order' => $order, 'offset' => $offset, 'limit' => $limit, 'q' => $q, 'total' => $total, ];
        yield from \RealtimeRegister\Pagination::paginate(fn (array $parameters) => $this->listDomains(...$parameters), $arguments);
    }

    /**
     * Every Domain of every page of listDomains(), one at a time: the pages of
     * listDomainsPages(), flattened.
     *
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\DomainFilter>>|null $filter Filtering is used to select a subset of entities. The specific fields that support filtering differ
     * per listing. Specifying multiple filters on the same field is supported.
     *
     * Filter parameters are structured so that the key contains the field to filter and the operator
     * separated by a colon (":") and the value is the value to apply the operator to. The colon and
     * operator are optional and will default to the equal ("eq") operator, the allowed operator types
     * differ per field type.
     *
     * @param list<\RealtimeRegister\Model\DomainOrder|\RealtimeRegister\OrderText>|null $order The field to use for ordering, default differs per listing. When prefixed with a minus sign ("-") ordering will be descending. To order by multiple fields, pass them as a comma separated list ("order=-createdDate,domainName"); they are applied in the order they appear. For backwards compatibility the parameter may also be repeated ("order=-createdDate&order=domainName").
     * @param int|null $offset The offset to start at (the api's default: 0)
     * @param int|null $limit The number of entities to request, defaults to 10. A count only query can be done with a limit of 0. (the api's default: 10)
     * @param string|null $q Generic search over all fields
     * @param bool|null $total The default is to return a total count of all matched entities in the result, if this is not necessary it can be omitted with this flag. This will result in a speed improvement (the api's default: true)
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @return \Generator<int, \RealtimeRegister\Model\Domain>
     */
    public function listDomainsAll(
        ?array $filter = null,
        ?array $order = null,
        ?int $offset = null,
        ?int $limit = null,
        ?string $q = null,
        ?bool $total = null,
    ): \Generator {
        foreach ($this->listDomainsPages(filter: $filter, order: $order, offset: $offset, limit: $limit, q: $q, total: $total, ) as $page) {
            // yielded one by one, so the keys run on across pages: iterator_to_array() keeps them all
            foreach ($page as $entity) {
                yield $entity;
            }
        }
    }

    /**
     * Every record listDomains() matches, in one request, its rows read off the response
     * one at a time as the loop asks for them - the body is never held whole. A row holds the
     * identifying fields and the ones `$fields` selects, so it is a SparseDomain.
     *
     * The api answers an export as one snapshot, where walking the pages can see a record
     * twice or miss one that moved while it walked.
     *
     * @param non-empty-list<\RealtimeRegister\Model\DomainFields|\RealtimeRegister\FieldText> $fields the fields each row holds
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\DomainFilter>>|null $filter
     * @param list<\RealtimeRegister\Model\DomainOrder|\RealtimeRegister\OrderText>|null $order
     * @param string|null $q generic search over all fields
     *
     * @throws ApiException on an error status, or an answer that ends before the export does
     *     or holds a row that is not json; a TransportException when no answer came back, or
     *     the connection closed before the whole export did
     * @throws InvalidArgumentException when $fields selects nothing
     * @return \Generator<int, \RealtimeRegister\Model\SparseDomain>
     */
    public function exportDomains(array $fields, ?array $filter = null, ?array $order = null, ?string $q = null): \Generator
    {
        if ($fields === []) {
            throw new InvalidArgumentException('exportDomains requires a fields selection');
        }
        yield from $this->streamExport(
            'listDomains',
            $this->listDomainsRequest(filter: $filter, order: $order, fields: $fields, q: $q, export: true),
            '\RealtimeRegister\Model\SparseDomain'
        );
    }

    /**
     * Every record listDomains() matches, in one request, written to `$sink` as it arrives:
     * no model, nothing held whole, the bytes exactly what the api sent. For putting an export
     * on disk or through a pipe.
     *
     * @param resource $sink a writable stream: an fopen() handle, php://temp, php://stdout
     * @param list<\RealtimeRegister\Model\DomainFields|\RealtimeRegister\FieldText>|null $fields what each row holds besides the identifying fields
     * @param list<\RealtimeRegister\Filter<\RealtimeRegister\Model\DomainFilter>>|null $filter
     * @param list<\RealtimeRegister\Model\DomainOrder|\RealtimeRegister\OrderText>|null $order
     * @param string|null $q generic search over all fields
     *
     * @throws ApiException on an error status; a TransportException when no answer came back,
     *     or the connection closed before the whole export did
     * @throws \RuntimeException when $sink refuses a write
     * @return int the number of bytes written
     */
    public function exportDomainsTo($sink, ?array $fields = null, ?array $filter = null, ?array $order = null, ?string $q = null): int
    {
        return $this->copyExport(
            'listDomains',
            $sink,
            $this->listDomainsRequest(filter: $filter, order: $order, fields: $fields, q: $q, export: true)
        );
    }

    /**
     * The request of listDomains, every parameter of the operation included.
     *
     * @throws InvalidArgumentException
     */
    private function listDomainsRequest(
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
            throw new InvalidArgumentException('$offset of listDomains must be at least 0');
        }
        if ($limit !== null && $limit > 250) {
            throw new InvalidArgumentException('$limit of listDomains must be at most 250');
        }
        if ($limit !== null && $limit < 0) {
            throw new InvalidArgumentException('$limit of listDomains must be at least 0');
        }
        $resourcePath = '/domains';
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';

        // filter conditions: one query pair each, in the order given - a repeated key repeats
        $queryParams = \RealtimeRegister\Filter::addToQuery($queryParams, $filter, \RealtimeRegister\Model\DomainFilter::class);
        // the fields in the order given, comma separated: the form the api documents
        $queryParams = \RealtimeRegister\OrderText::addToQuery($queryParams, $order, \RealtimeRegister\Model\DomainOrder::class);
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
        $queryParams = \RealtimeRegister\FieldText::addToQuery($queryParams, $fields, \RealtimeRegister\Model\DomainFields::class);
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
     * Push transfer domain
     *
     * Used to initiate a push transfer of a domain
     *
     * Starts a process, so the result comes back in a ProcessResponse.
     * getResult() is the decoded body.
     * getProcessId() is the `X-Process-Id` that ties the api's notifications and
     * GET /processes/{id} to this call, null when the answer carried none. isAsync() is
     * true when the api answered 202: it accepted the command and a notification follows.
     *
     * @param string $domainName The domain name
     * @param \RealtimeRegister\Model\PushTransferDomainCommand $command
     * @link https://realtimeregister.com/docs/api/domains/pushTransferDomain/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return \RealtimeRegister\ProcessResponse<\RealtimeRegister\Model\TransferDomainResponse>
     */
    public function pushTransferDomain(
        string $domainName,
        \RealtimeRegister\Model\PushTransferDomainCommand $command,
    ): \RealtimeRegister\ProcessResponse {
        $response = $this->send('pushTransferDomain', $this->pushTransferDomainRequest($domainName, $command));
        // the status and the X-Process-Id say whether and which process runs on: a bare
        // body would drop both, so the plain call keeps them next to it
        return \RealtimeRegister\ProcessResponse::fromResponse($response);
    }

    /**
     * pushTransferDomain(), with the status code and the response headers next to the decoded body.
     *
     * @param string $domainName The domain name
     * @param \RealtimeRegister\Model\PushTransferDomainCommand $command
     * @link https://realtimeregister.com/docs/api/domains/pushTransferDomain/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return ApiResponse<\RealtimeRegister\Model\TransferDomainResponse>
     */
    public function pushTransferDomainWithHttpInfo(
        string $domainName,
        \RealtimeRegister\Model\PushTransferDomainCommand $command,
    ): ApiResponse {
        return $this->send('pushTransferDomain', $this->pushTransferDomainRequest($domainName, $command));
    }

    /**
     * pushTransferDomain(), sent without waiting: the promise resolves to what pushTransferDomain()
     * returns - its isAsync() is the api's 202, not how this method was called,
     * and rejects with the exception it throws.
     *
     * @param string $domainName The domain name
     * @param \RealtimeRegister\Model\PushTransferDomainCommand $command
     * @link https://realtimeregister.com/docs/api/domains/pushTransferDomain/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function pushTransferDomainAsync(
        string $domainName,
        \RealtimeRegister\Model\PushTransferDomainCommand $command,
    ): PromiseInterface {
        return $this->sendAsync('pushTransferDomain', $this->pushTransferDomainRequest($domainName, $command))
            ->then(static function (ApiResponse $response) {
                return \RealtimeRegister\ProcessResponse::fromResponse($response);
            });
    }

    /**
     * pushTransferDomainWithHttpInfo(), sent without waiting: the promise resolves to the ApiResponse.
     *
     * @param string $domainName The domain name
     * @param \RealtimeRegister\Model\PushTransferDomainCommand $command
     * @link https://realtimeregister.com/docs/api/domains/pushTransferDomain/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function pushTransferDomainAsyncWithHttpInfo(
        string $domainName,
        \RealtimeRegister\Model\PushTransferDomainCommand $command,
    ): PromiseInterface {
        return $this->sendAsync('pushTransferDomain', $this->pushTransferDomainRequest($domainName, $command));
    }

    /**
     * The request of pushTransferDomain, every parameter of the operation included.
     *
     * @throws InvalidArgumentException
     */
    private function pushTransferDomainRequest(
        string $domainName,
        \RealtimeRegister\Model\PushTransferDomainCommand $command,
    ): Request {
        ObjectSerializer::refuseUnrecognized($domainName, $command);
        if (strlen($domainName) > 255) {
            throw new InvalidArgumentException('$domainName of pushTransferDomain is longer than 255 characters');
        }
        if (strlen($domainName) < 3) {
            throw new InvalidArgumentException('$domainName of pushTransferDomain is shorter than 3 characters');
        }
        $resourcePath = '/domains/{domainName}/transfer/push';
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';

        $resourcePath = str_replace(
            '{domainName}',
            ObjectSerializer::toPathValue($domainName, 'domainName'),
            $resourcePath
        );

        $headers = [
            'Accept' => HeaderSelector::accept(['application/json', ]),
            'Content-Type' => 'application/json',
        ];
        try {
            $httpBody = json_encode(ObjectSerializer::sanitizeForSerialization($command, '\RealtimeRegister\Model\PushTransferDomainCommand'), JSON_THROW_ON_ERROR);
        } catch (\JsonException $e) {
            throw new InvalidArgumentException('pushTransferDomain: the command cannot be written as json: ' . $e->getMessage(), 0, $e);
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
     * Renew Domain
     *
     * Used to renew a domain
     *
     * Starts a process, so the result comes back in a ProcessResponse.
     * getResult() is the decoded body.
     * getProcessId() is the `X-Process-Id` that ties the api's notifications and
     * GET /processes/{id} to this call, null when the answer carried none. isAsync() is
     * true when the api answered 202: it accepted the command and a notification follows.
     *
     * @param string $domainName The domain name
     * @param \RealtimeRegister\Model\RenewDomainCommand $command
     * @link https://realtimeregister.com/docs/api/domains/renewDomain/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return \RealtimeRegister\ProcessResponse<\RealtimeRegister\Model\DomainResponse>
     */
    public function renewDomain(
        string $domainName,
        \RealtimeRegister\Model\RenewDomainCommand $command,
    ): \RealtimeRegister\ProcessResponse {
        $response = $this->send('renewDomain', $this->renewDomainRequest($domainName, $command));
        // the status and the X-Process-Id say whether and which process runs on: a bare
        // body would drop both, so the plain call keeps them next to it
        return \RealtimeRegister\ProcessResponse::fromResponse($response);
    }

    /**
     * renewDomain(), with the status code and the response headers next to the decoded body.
     *
     * @param string $domainName The domain name
     * @param \RealtimeRegister\Model\RenewDomainCommand $command
     * @link https://realtimeregister.com/docs/api/domains/renewDomain/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return ApiResponse<\RealtimeRegister\Model\DomainResponse>
     */
    public function renewDomainWithHttpInfo(
        string $domainName,
        \RealtimeRegister\Model\RenewDomainCommand $command,
    ): ApiResponse {
        return $this->send('renewDomain', $this->renewDomainRequest($domainName, $command));
    }

    /**
     * renewDomain(), sent without waiting: the promise resolves to what renewDomain()
     * returns - its isAsync() is the api's 202, not how this method was called,
     * and rejects with the exception it throws.
     *
     * @param string $domainName The domain name
     * @param \RealtimeRegister\Model\RenewDomainCommand $command
     * @link https://realtimeregister.com/docs/api/domains/renewDomain/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function renewDomainAsync(
        string $domainName,
        \RealtimeRegister\Model\RenewDomainCommand $command,
    ): PromiseInterface {
        return $this->sendAsync('renewDomain', $this->renewDomainRequest($domainName, $command))
            ->then(static function (ApiResponse $response) {
                return \RealtimeRegister\ProcessResponse::fromResponse($response);
            });
    }

    /**
     * renewDomainWithHttpInfo(), sent without waiting: the promise resolves to the ApiResponse.
     *
     * @param string $domainName The domain name
     * @param \RealtimeRegister\Model\RenewDomainCommand $command
     * @link https://realtimeregister.com/docs/api/domains/renewDomain/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function renewDomainAsyncWithHttpInfo(
        string $domainName,
        \RealtimeRegister\Model\RenewDomainCommand $command,
    ): PromiseInterface {
        return $this->sendAsync('renewDomain', $this->renewDomainRequest($domainName, $command));
    }

    /**
     * What renewDomain() would cost, without performing it: the same request, which the
     * api answers with a quote instead of acting on it.
     *
     * @param string $domainName The domain name
     * @param \RealtimeRegister\Model\RenewDomainCommand $command
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     */
    public function renewDomainAsQuote(
        string $domainName,
        \RealtimeRegister\Model\RenewDomainCommand $command,
    ): \RealtimeRegister\Model\QuoteResponse {
        $request = $this->renewDomainRequest($domainName, $command);
        $request = $request->withUri(\GuzzleHttp\Psr7\Uri::withQueryValue($request->getUri(), 'quote', 'true'));
        try {
            $response = $this->client->send($request, $this->createHttpClientOption());
        } catch (TransferException $e) {
            throw $this->failure('renewDomain', $e);
        }
        return $this->handleResponseWithDataType('\RealtimeRegister\Model\QuoteResponse', $request, $response)->getData();
    }

    /**
     * The request of renewDomain, every parameter of the operation included.
     *
     * @throws InvalidArgumentException
     */
    private function renewDomainRequest(
        string $domainName,
        \RealtimeRegister\Model\RenewDomainCommand $command,
    ): Request {
        ObjectSerializer::refuseUnrecognized($domainName, $command);
        if (strlen($domainName) > 255) {
            throw new InvalidArgumentException('$domainName of renewDomain is longer than 255 characters');
        }
        if (strlen($domainName) < 3) {
            throw new InvalidArgumentException('$domainName of renewDomain is shorter than 3 characters');
        }
        $resourcePath = '/domains/{domainName}/renew';
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';

        $resourcePath = str_replace(
            '{domainName}',
            ObjectSerializer::toPathValue($domainName, 'domainName'),
            $resourcePath
        );

        $headers = [
            'Accept' => HeaderSelector::accept(['application/json', ]),
            'Content-Type' => 'application/json',
        ];
        try {
            $httpBody = json_encode(ObjectSerializer::sanitizeForSerialization($command, '\RealtimeRegister\Model\RenewDomainCommand'), JSON_THROW_ON_ERROR);
        } catch (\JsonException $e) {
            throw new InvalidArgumentException('renewDomain: the command cannot be written as json: ' . $e->getMessage(), 0, $e);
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
     * Restore Domain
     *
     * Used to restore a domain
     *
     * Starts a process, so the result comes back in a ProcessResponse.
     * getResult() is the decoded body.
     * getProcessId() is the `X-Process-Id` that ties the api's notifications and
     * GET /processes/{id} to this call, null when the answer carried none. isAsync() is
     * true when the api answered 202: it accepted the command and a notification follows.
     *
     * @param string $domainName The domain name
     * @param \RealtimeRegister\Model\RestoreDomainCommand $command
     * @link https://realtimeregister.com/docs/api/domains/restoreDomain/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return \RealtimeRegister\ProcessResponse<\RealtimeRegister\Model\DomainResponse>
     */
    public function restoreDomain(
        string $domainName,
        \RealtimeRegister\Model\RestoreDomainCommand $command,
    ): \RealtimeRegister\ProcessResponse {
        $response = $this->send('restoreDomain', $this->restoreDomainRequest($domainName, $command));
        // the status and the X-Process-Id say whether and which process runs on: a bare
        // body would drop both, so the plain call keeps them next to it
        return \RealtimeRegister\ProcessResponse::fromResponse($response);
    }

    /**
     * restoreDomain(), with the status code and the response headers next to the decoded body.
     *
     * @param string $domainName The domain name
     * @param \RealtimeRegister\Model\RestoreDomainCommand $command
     * @link https://realtimeregister.com/docs/api/domains/restoreDomain/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return ApiResponse<\RealtimeRegister\Model\DomainResponse>
     */
    public function restoreDomainWithHttpInfo(
        string $domainName,
        \RealtimeRegister\Model\RestoreDomainCommand $command,
    ): ApiResponse {
        return $this->send('restoreDomain', $this->restoreDomainRequest($domainName, $command));
    }

    /**
     * restoreDomain(), sent without waiting: the promise resolves to what restoreDomain()
     * returns - its isAsync() is the api's 202, not how this method was called,
     * and rejects with the exception it throws.
     *
     * @param string $domainName The domain name
     * @param \RealtimeRegister\Model\RestoreDomainCommand $command
     * @link https://realtimeregister.com/docs/api/domains/restoreDomain/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function restoreDomainAsync(
        string $domainName,
        \RealtimeRegister\Model\RestoreDomainCommand $command,
    ): PromiseInterface {
        return $this->sendAsync('restoreDomain', $this->restoreDomainRequest($domainName, $command))
            ->then(static function (ApiResponse $response) {
                return \RealtimeRegister\ProcessResponse::fromResponse($response);
            });
    }

    /**
     * restoreDomainWithHttpInfo(), sent without waiting: the promise resolves to the ApiResponse.
     *
     * @param string $domainName The domain name
     * @param \RealtimeRegister\Model\RestoreDomainCommand $command
     * @link https://realtimeregister.com/docs/api/domains/restoreDomain/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function restoreDomainAsyncWithHttpInfo(
        string $domainName,
        \RealtimeRegister\Model\RestoreDomainCommand $command,
    ): PromiseInterface {
        return $this->sendAsync('restoreDomain', $this->restoreDomainRequest($domainName, $command));
    }

    /**
     * What restoreDomain() would cost, without performing it: the same request, which the
     * api answers with a quote instead of acting on it.
     *
     * @param string $domainName The domain name
     * @param \RealtimeRegister\Model\RestoreDomainCommand $command
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     */
    public function restoreDomainAsQuote(
        string $domainName,
        \RealtimeRegister\Model\RestoreDomainCommand $command,
    ): \RealtimeRegister\Model\QuoteResponse {
        $request = $this->restoreDomainRequest($domainName, $command);
        $request = $request->withUri(\GuzzleHttp\Psr7\Uri::withQueryValue($request->getUri(), 'quote', 'true'));
        try {
            $response = $this->client->send($request, $this->createHttpClientOption());
        } catch (TransferException $e) {
            throw $this->failure('restoreDomain', $e);
        }
        return $this->handleResponseWithDataType('\RealtimeRegister\Model\QuoteResponse', $request, $response)->getData();
    }

    /**
     * The request of restoreDomain, every parameter of the operation included.
     *
     * @throws InvalidArgumentException
     */
    private function restoreDomainRequest(
        string $domainName,
        \RealtimeRegister\Model\RestoreDomainCommand $command,
    ): Request {
        ObjectSerializer::refuseUnrecognized($domainName, $command);
        if (strlen($domainName) > 255) {
            throw new InvalidArgumentException('$domainName of restoreDomain is longer than 255 characters');
        }
        if (strlen($domainName) < 3) {
            throw new InvalidArgumentException('$domainName of restoreDomain is shorter than 3 characters');
        }
        $resourcePath = '/domains/{domainName}/restore';
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';

        $resourcePath = str_replace(
            '{domainName}',
            ObjectSerializer::toPathValue($domainName, 'domainName'),
            $resourcePath
        );

        $headers = [
            'Accept' => HeaderSelector::accept(['application/json', ]),
            'Content-Type' => 'application/json',
        ];
        try {
            $httpBody = json_encode(ObjectSerializer::sanitizeForSerialization($command, '\RealtimeRegister\Model\RestoreDomainCommand'), JSON_THROW_ON_ERROR);
        } catch (\JsonException $e) {
            throw new InvalidArgumentException('restoreDomain: the command cannot be written as json: ' . $e->getMessage(), 0, $e);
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
     * Transfer Domain
     *
     * Used to transfer a domain name to your account
     *
     * Starts a process, so the result comes back in a ProcessResponse.
     * getResult() is the decoded body.
     * getProcessId() is the `X-Process-Id` that ties the api's notifications and
     * GET /processes/{id} to this call, null when the answer carried none. isAsync() is
     * true when the api answered 202: it accepted the command and a notification follows.
     *
     * @param string $domainName The domain name
     * @param \RealtimeRegister\Model\IncomingTransferDomainCommand $command
     * @link https://realtimeregister.com/docs/api/domains/transferDomain/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return \RealtimeRegister\ProcessResponse<\RealtimeRegister\Model\TransferDomainResponse>
     */
    public function transferDomain(
        string $domainName,
        \RealtimeRegister\Model\IncomingTransferDomainCommand $command,
    ): \RealtimeRegister\ProcessResponse {
        $response = $this->send('transferDomain', $this->transferDomainRequest($domainName, $command));
        // the status and the X-Process-Id say whether and which process runs on: a bare
        // body would drop both, so the plain call keeps them next to it
        return \RealtimeRegister\ProcessResponse::fromResponse($response);
    }

    /**
     * transferDomain(), with the status code and the response headers next to the decoded body.
     *
     * @param string $domainName The domain name
     * @param \RealtimeRegister\Model\IncomingTransferDomainCommand $command
     * @link https://realtimeregister.com/docs/api/domains/transferDomain/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return ApiResponse<\RealtimeRegister\Model\TransferDomainResponse>
     */
    public function transferDomainWithHttpInfo(
        string $domainName,
        \RealtimeRegister\Model\IncomingTransferDomainCommand $command,
    ): ApiResponse {
        return $this->send('transferDomain', $this->transferDomainRequest($domainName, $command));
    }

    /**
     * transferDomain(), sent without waiting: the promise resolves to what transferDomain()
     * returns - its isAsync() is the api's 202, not how this method was called,
     * and rejects with the exception it throws.
     *
     * @param string $domainName The domain name
     * @param \RealtimeRegister\Model\IncomingTransferDomainCommand $command
     * @link https://realtimeregister.com/docs/api/domains/transferDomain/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function transferDomainAsync(
        string $domainName,
        \RealtimeRegister\Model\IncomingTransferDomainCommand $command,
    ): PromiseInterface {
        return $this->sendAsync('transferDomain', $this->transferDomainRequest($domainName, $command))
            ->then(static function (ApiResponse $response) {
                return \RealtimeRegister\ProcessResponse::fromResponse($response);
            });
    }

    /**
     * transferDomainWithHttpInfo(), sent without waiting: the promise resolves to the ApiResponse.
     *
     * @param string $domainName The domain name
     * @param \RealtimeRegister\Model\IncomingTransferDomainCommand $command
     * @link https://realtimeregister.com/docs/api/domains/transferDomain/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function transferDomainAsyncWithHttpInfo(
        string $domainName,
        \RealtimeRegister\Model\IncomingTransferDomainCommand $command,
    ): PromiseInterface {
        return $this->sendAsync('transferDomain', $this->transferDomainRequest($domainName, $command));
    }

    /**
     * What transferDomain() would cost, without performing it: the same request, which the
     * api answers with a quote instead of acting on it.
     *
     * @param string $domainName The domain name
     * @param \RealtimeRegister\Model\IncomingTransferDomainCommand $command
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     */
    public function transferDomainAsQuote(
        string $domainName,
        \RealtimeRegister\Model\IncomingTransferDomainCommand $command,
    ): \RealtimeRegister\Model\QuoteResponse {
        $request = $this->transferDomainRequest($domainName, $command);
        $request = $request->withUri(\GuzzleHttp\Psr7\Uri::withQueryValue($request->getUri(), 'quote', 'true'));
        try {
            $response = $this->client->send($request, $this->createHttpClientOption());
        } catch (TransferException $e) {
            throw $this->failure('transferDomain', $e);
        }
        return $this->handleResponseWithDataType('\RealtimeRegister\Model\QuoteResponse', $request, $response)->getData();
    }

    /**
     * The request of transferDomain, every parameter of the operation included.
     *
     * @throws InvalidArgumentException
     */
    private function transferDomainRequest(
        string $domainName,
        \RealtimeRegister\Model\IncomingTransferDomainCommand $command,
    ): Request {
        ObjectSerializer::refuseUnrecognized($domainName, $command);
        if (strlen($domainName) > 255) {
            throw new InvalidArgumentException('$domainName of transferDomain is longer than 255 characters');
        }
        if (strlen($domainName) < 3) {
            throw new InvalidArgumentException('$domainName of transferDomain is shorter than 3 characters');
        }
        $resourcePath = '/domains/{domainName}/transfer';
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';

        $resourcePath = str_replace(
            '{domainName}',
            ObjectSerializer::toPathValue($domainName, 'domainName'),
            $resourcePath
        );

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
            $httpBody = json_encode(ObjectSerializer::sanitizeForSerialization($command, '\RealtimeRegister\Model\IncomingTransferDomainCommand'), JSON_THROW_ON_ERROR);
        } catch (\JsonException $e) {
            throw new InvalidArgumentException('transferDomain: the command cannot be written as json: ' . $e->getMessage(), 0, $e);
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
     * Update Domain
     *
     * Used to update a domain name. Only specified fields are updated, to remove an optional field specify it as empty.
     *
     * Starts a process, so the result comes back in a ProcessResponse.
     * getResult() is the decoded body.
     * getProcessId() is the `X-Process-Id` that ties the api's notifications and
     * GET /processes/{id} to this call, null when the answer carried none. isAsync() is
     * true when the api answered 202: it accepted the command and a notification follows.
     *
     * @param string $domainName The domain name
     * @param \RealtimeRegister\Model\UpdateDomainCommand $command
     * @link https://realtimeregister.com/docs/api/domains/updateDomain/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return \RealtimeRegister\ProcessResponse<\RealtimeRegister\Model\DomainResponse>
     */
    public function updateDomain(
        string $domainName,
        \RealtimeRegister\Model\UpdateDomainCommand $command,
    ): \RealtimeRegister\ProcessResponse {
        $response = $this->send('updateDomain', $this->updateDomainRequest($domainName, $command));
        // the status and the X-Process-Id say whether and which process runs on: a bare
        // body would drop both, so the plain call keeps them next to it
        return \RealtimeRegister\ProcessResponse::fromResponse($response);
    }

    /**
     * updateDomain(), with the status code and the response headers next to the decoded body.
     *
     * @param string $domainName The domain name
     * @param \RealtimeRegister\Model\UpdateDomainCommand $command
     * @link https://realtimeregister.com/docs/api/domains/updateDomain/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return ApiResponse<\RealtimeRegister\Model\DomainResponse>
     */
    public function updateDomainWithHttpInfo(
        string $domainName,
        \RealtimeRegister\Model\UpdateDomainCommand $command,
    ): ApiResponse {
        return $this->send('updateDomain', $this->updateDomainRequest($domainName, $command));
    }

    /**
     * updateDomain(), sent without waiting: the promise resolves to what updateDomain()
     * returns - its isAsync() is the api's 202, not how this method was called,
     * and rejects with the exception it throws.
     *
     * @param string $domainName The domain name
     * @param \RealtimeRegister\Model\UpdateDomainCommand $command
     * @link https://realtimeregister.com/docs/api/domains/updateDomain/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function updateDomainAsync(
        string $domainName,
        \RealtimeRegister\Model\UpdateDomainCommand $command,
    ): PromiseInterface {
        return $this->sendAsync('updateDomain', $this->updateDomainRequest($domainName, $command))
            ->then(static function (ApiResponse $response) {
                return \RealtimeRegister\ProcessResponse::fromResponse($response);
            });
    }

    /**
     * updateDomainWithHttpInfo(), sent without waiting: the promise resolves to the ApiResponse.
     *
     * @param string $domainName The domain name
     * @param \RealtimeRegister\Model\UpdateDomainCommand $command
     * @link https://realtimeregister.com/docs/api/domains/updateDomain/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function updateDomainAsyncWithHttpInfo(
        string $domainName,
        \RealtimeRegister\Model\UpdateDomainCommand $command,
    ): PromiseInterface {
        return $this->sendAsync('updateDomain', $this->updateDomainRequest($domainName, $command));
    }

    /**
     * What updateDomain() would cost, without performing it: the same request, which the
     * api answers with a quote instead of acting on it.
     *
     * @param string $domainName The domain name
     * @param \RealtimeRegister\Model\UpdateDomainCommand $command
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     */
    public function updateDomainAsQuote(
        string $domainName,
        \RealtimeRegister\Model\UpdateDomainCommand $command,
    ): \RealtimeRegister\Model\QuoteResponse {
        $request = $this->updateDomainRequest($domainName, $command);
        $request = $request->withUri(\GuzzleHttp\Psr7\Uri::withQueryValue($request->getUri(), 'quote', 'true'));
        try {
            $response = $this->client->send($request, $this->createHttpClientOption());
        } catch (TransferException $e) {
            throw $this->failure('updateDomain', $e);
        }
        return $this->handleResponseWithDataType('\RealtimeRegister\Model\QuoteResponse', $request, $response)->getData();
    }

    /**
     * The request of updateDomain, every parameter of the operation included.
     *
     * @throws InvalidArgumentException
     */
    private function updateDomainRequest(
        string $domainName,
        \RealtimeRegister\Model\UpdateDomainCommand $command,
    ): Request {
        ObjectSerializer::refuseUnrecognized($domainName, $command);
        if (strlen($domainName) > 255) {
            throw new InvalidArgumentException('$domainName of updateDomain is longer than 255 characters');
        }
        if (strlen($domainName) < 3) {
            throw new InvalidArgumentException('$domainName of updateDomain is shorter than 3 characters');
        }
        $resourcePath = '/domains/{domainName}/update';
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';

        $resourcePath = str_replace(
            '{domainName}',
            ObjectSerializer::toPathValue($domainName, 'domainName'),
            $resourcePath
        );

        $headers = [
            'Accept' => HeaderSelector::accept(['application/json', ]),
            'Content-Type' => 'application/json',
        ];
        try {
            $httpBody = json_encode(ObjectSerializer::sanitizeForSerialization($command, '\RealtimeRegister\Model\UpdateDomainCommand'), JSON_THROW_ON_ERROR);
        } catch (\JsonException $e) {
            throw new InvalidArgumentException('updateDomain: the command cannot be written as json: ' . $e->getMessage(), 0, $e);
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
     * Update domain DNS zone
     *
     * Used to update the managed DNS zone of a domain, without having to look up the ID of the zone. Behaves the same as updating the DNS zone by its ID.
     *
     * Starts a process, so the result comes back in a ProcessResponse.
     * getResult() is the decoded body - always null, this command has none.
     * getProcessId() is the `X-Process-Id` that ties the api's notifications and
     * GET /processes/{id} to this call, null when the answer carried none. isAsync() is
     * true when the api answered 202: it accepted the command and a notification follows.
     *
     * @param string $domainName The domain name
     * @param \RealtimeRegister\Model\UpdateZoneCommand $command
     * @link https://realtimeregister.com/docs/api/domains/updateDomainZone/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return \RealtimeRegister\ProcessResponse<null>
     */
    public function updateDomainZone(
        string $domainName,
        \RealtimeRegister\Model\UpdateZoneCommand $command,
    ): \RealtimeRegister\ProcessResponse {
        $response = $this->send('updateDomainZone', $this->updateDomainZoneRequest($domainName, $command));
        // the status and the X-Process-Id say whether and which process runs on: a bare
        // body would drop both, so the plain call keeps them next to it
        return \RealtimeRegister\ProcessResponse::fromResponse($response);
    }

    /**
     * updateDomainZone(), with the status code and the response headers next to the decoded body.
     *
     * @param string $domainName The domain name
     * @param \RealtimeRegister\Model\UpdateZoneCommand $command
     * @link https://realtimeregister.com/docs/api/domains/updateDomainZone/
     *
     * @throws ApiException on an error status; a TransportException when no answer came back
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return ApiResponse<null>
     */
    public function updateDomainZoneWithHttpInfo(
        string $domainName,
        \RealtimeRegister\Model\UpdateZoneCommand $command,
    ): ApiResponse {
        return $this->send('updateDomainZone', $this->updateDomainZoneRequest($domainName, $command));
    }

    /**
     * updateDomainZone(), sent without waiting: the promise resolves to what updateDomainZone()
     * returns - its isAsync() is the api's 202, not how this method was called,
     * and rejects with the exception it throws.
     *
     * @param string $domainName The domain name
     * @param \RealtimeRegister\Model\UpdateZoneCommand $command
     * @link https://realtimeregister.com/docs/api/domains/updateDomainZone/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function updateDomainZoneAsync(
        string $domainName,
        \RealtimeRegister\Model\UpdateZoneCommand $command,
    ): PromiseInterface {
        return $this->sendAsync('updateDomainZone', $this->updateDomainZoneRequest($domainName, $command))
            ->then(static function (ApiResponse $response) {
                return \RealtimeRegister\ProcessResponse::fromResponse($response);
            });
    }

    /**
     * updateDomainZoneWithHttpInfo(), sent without waiting: the promise resolves to the ApiResponse.
     *
     * @param string $domainName The domain name
     * @param \RealtimeRegister\Model\UpdateZoneCommand $command
     * @link https://realtimeregister.com/docs/api/domains/updateDomainZone/
     *
     * @throws InvalidArgumentException when an argument is refused before anything is sent
     * @return PromiseInterface
     */
    public function updateDomainZoneAsyncWithHttpInfo(
        string $domainName,
        \RealtimeRegister\Model\UpdateZoneCommand $command,
    ): PromiseInterface {
        return $this->sendAsync('updateDomainZone', $this->updateDomainZoneRequest($domainName, $command));
    }

    /**
     * The request of updateDomainZone, every parameter of the operation included.
     *
     * @throws InvalidArgumentException
     */
    private function updateDomainZoneRequest(
        string $domainName,
        \RealtimeRegister\Model\UpdateZoneCommand $command,
    ): Request {
        ObjectSerializer::refuseUnrecognized($domainName, $command);
        if (strlen($domainName) > 255) {
            throw new InvalidArgumentException('$domainName of updateDomainZone is longer than 255 characters');
        }
        if (strlen($domainName) < 3) {
            throw new InvalidArgumentException('$domainName of updateDomainZone is shorter than 3 characters');
        }
        $resourcePath = '/domains/{domainName}/zone/update';
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';

        $resourcePath = str_replace(
            '{domainName}',
            ObjectSerializer::toPathValue($domainName, 'domainName'),
            $resourcePath
        );

        $headers = [
            'Accept' => HeaderSelector::accept(['application/json', ]),
            'Content-Type' => 'application/json',
        ];
        try {
            $httpBody = json_encode(ObjectSerializer::sanitizeForSerialization($command, '\RealtimeRegister\Model\UpdateZoneCommand'), JSON_THROW_ON_ERROR);
        } catch (\JsonException $e) {
            throw new InvalidArgumentException('updateDomainZone: the command cannot be written as json: ' . $e->getMessage(), 0, $e);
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
