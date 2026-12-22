<?php
/**
 * Realtime Register api client for php - api version 2.18.0.
 *
 * Generated from the api's OpenAPI document; a change made here is lost when it is generated again.
 */

namespace RealtimeRegister;

use GuzzleHttp\Client;
use GuzzleHttp\HandlerStack;

/**
 * The Realtime Register api: one property per group of operations, `$client->domains`,
 * `$client->contacts` and so on, sharing one configuration, one http client and one cache.
 *
 * `$apiKey` is the plain key; the client spells the `Authorization: ApiKey <key>` header the
 * api documents. A client talks to production, or to OT&E with
 * `environment: ApiEnvironment::OTE`, and speaks for one customer: build a second one to act
 * for another. A key with a control character in it (a line break, as a key read from a file
 * ends in) is refused without quoting the key.
 */
final class RealtimeRegisterClient
{
    public readonly Api\AcmeApi $acme;
    public readonly Api\BrandsApi $brands;
    public readonly Api\ContactsApi $contacts;
    public readonly Api\DnsApi $dns;
    public readonly Api\DomainsApi $domains;
    public readonly Api\FinancialApi $financial;
    public readonly Api\HostsApi $hosts;
    public readonly Api\NotificationsApi $notifications;
    public readonly Api\ProcessesApi $processes;
    public readonly Api\ProvidersApi $providers;
    public readonly Api\SitelockApi $sitelock;
    public readonly Api\SslApi $ssl;
    public readonly Configuration $configuration;

    /**
     * The deadline for a read - any GET that is not an export. One minute.
     *
     * An idle deadline, not a ceiling on the whole transfer, so a long export keeps going
     * as long as the api keeps delivering: guzzle's `read_timeout` between reads for a
     * streamed call, curl's low-speed watchdog for every other. Deliberately not
     * `timeout`, which would bound the whole exchange.
     */
    public const DEFAULT_READ_TIMEOUT = 60.0;

    /**
     * The deadline for a write - POST, PUT, PATCH, DELETE. Five minutes, because a
     * command can be doing real work at a registry rather than just answering.
     */
    public const DEFAULT_WRITE_TIMEOUT = 300.0;

    /**
     * The deadline for a streamed export. One hour: an export is
     * every matching record in one response, and how long that takes is the size of the
     * estate, not a sign of trouble.
     */
    public const DEFAULT_EXPORT_TIMEOUT = 3600.0;

    /** How long to wait for the connection itself, in seconds. */
    public const DEFAULT_CONNECT_TIMEOUT = 10.0;

    /**
     * A quote's lines as a command's `billables`, to consent to the charges it names. Only
     * product, action and quantity: a command refuses a line's prices. A line whose action is
     * unknown to this client cannot be sent back and is left out, and the api then asks again -
     * as it does for no quote at all.
     *
     * @return Model\CommandBillable[]
     */
    public static function commandBillables(?Model\Quote $quote): array
    {
        $billables = [];
        foreach ($quote?->getBillables() ?? [] as $line) {
            if ($line->getAction() !== Model\BillableAction::UNRECOGNIZED) {
                $billables[] = new Model\CommandBillable(
                    product: $line->getProduct(),
                    action: $line->getAction(),
                    quantity: $line->getQuantity(),
                );
            }
        }
        return $billables;
    }

    /**
     * A webhook's body as the notification it carries: the type its `eventType` maps to (a
     * TransferDomainNotification, ...), read as tolerantly as an answer is, or the base
     * Notification for a type this client does not know yet. Check the `Signature` header
     * against the raw body before reading it.
     *
     * @throws \JsonException when the body is not json
     * @throws \UnexpectedValueException when the json is no object
     * @throws ApiException when the notification lacks a property the api always sends
     */
    public static function parseNotification(string $body): Model\Notification
    {
        $notification = ObjectSerializer::deserialize(json_decode($body, false, 512, \JSON_THROW_ON_ERROR), Model\Notification::class);
        if (!$notification instanceof Model\Notification) {
            throw new \UnexpectedValueException('a webhook body is a json object, a notification');
        }
        return $notification;
    }

    /**
     * @param list<callable(callable): callable> $middleware Guzzle middleware, for a logger, a
     *     proxy or a test double; the first in the list sees a request first. Each runs before
     *     the deadlines and the single send of a command, so it cannot change them.
     * @param ?\Psr\SimpleCache\CacheInterface $cache Where the `*Cached` methods keep their
     *     answers: any PSR-16 cache - a shared one such as redis lets several processes reuse
     *     them. A map in this client's memory by default. Keys start with `realtimeregister.`
     *     and name the base url and the customer, so one cache can serve several clients.
     * @param ?string $baseUrl For tests that point the client at a local server; it wins over
     *     $environment.
     */
    public function __construct(
        // kept out of an exception's stack trace, which goes to logs with its arguments
        #[\SensitiveParameter] string $apiKey,
        ?string $customer = null,
        ApiEnvironment $environment = ApiEnvironment::PRODUCTION,
        float $readTimeout = self::DEFAULT_READ_TIMEOUT,
        float $writeTimeout = self::DEFAULT_WRITE_TIMEOUT,
        float $exportTimeout = self::DEFAULT_EXPORT_TIMEOUT,
        float $connectTimeout = self::DEFAULT_CONNECT_TIMEOUT,
        array $middleware = [],
        ?\Psr\SimpleCache\CacheInterface $cache = null,
        ?string $baseUrl = null,
    ) {
        // every path this client builds starts with a slash of its own, so one on the end of
        // the url would send the request to `//domains`, which an api answers 404
        $this->configuration = new Configuration(rtrim($baseUrl ?? $environment->value, '/'), $apiKey, $customer);
        $cache ??= new InMemoryCache();
        // guzzle waits forever by default, so a stalled api would hang the caller. The
        // deadline is chosen per request: an export is the one call that asks for its body as
        // a stream (`stream`), every other call is a read or a write by its method.
        $stack = HandlerStack::create();
        // A command is sent once, to the address it was given: guzzle would follow a 301 or a
        // 302 as a GET, the command never run, and send it again on a 307. Before guzzle's
        // redirect step, which reads the option.
        $stack->before('allow_redirects', static function (callable $handler) {
            return static function ($request, array $options) use ($handler) {
                if (!\in_array(strtoupper($request->getMethod()), ['GET', 'HEAD'], true)) {
                    $options['allow_redirects'] = false;
                }
                return $handler($request, $options);
            };
        }, 'rtr_no_redirect_for_commands');
        // guzzle serves a streamed call with its stream handler (php's http wrapper) when
        // allow_url_fopen is on - the same test guzzle makes - and with curl otherwise
        $streamHandler = (bool) \ini_get('allow_url_fopen');
        // pushed first, these sit outside what follows: guzzle runs a stack in the order pushed
        foreach ($middleware as $layer) {
            $stack->push($layer);
        }
        $stack->push(static function (callable $handler) use ($readTimeout, $writeTimeout, $exportTimeout, $streamHandler) {
            return static function ($request, array $options) use ($handler, $readTimeout, $writeTimeout, $exportTimeout, $streamHandler) {
                $streamed = !empty($options['stream']);
                if ($streamed) {
                    $options['read_timeout'] = $exportTimeout;
                } elseif (strtoupper($request->getMethod()) !== 'GET') {
                    $options['read_timeout'] = $writeTimeout;
                } else {
                    $options['read_timeout'] = $readTimeout;
                }
                // The stream handler applies `read_timeout` between reads once the head has
                // arrived. Until then php's http wrapper waits as long as its own timeout -
                // default_socket_timeout, unless `timeout` sets it - for the connection and the
                // head alike: one value, so both get the export's deadline. guzzle's curl
                // options mean nothing there: guzzle 7 drops them and guzzle 8 refuses the
                // request.
                if ($streamed && $streamHandler) {
                    $options['timeout'] = $exportTimeout;
                    return $handler($request, $options);
                }
                // curl ignores `read_timeout` and would wait on a stalled body forever, so it
                // gets the same idle deadline as its low-speed watchdog - under a byte a
                // second for that many whole seconds. Deliberately not `timeout`, which curl
                // takes as a ceiling on the whole exchange. (An export served by curl is read
                // whole before guzzle hands the response over: guzzle's curl handlers do not
                // stream.)
                $options['curl'][\CURLOPT_LOW_SPEED_LIMIT] = 1;
                $options['curl'][\CURLOPT_LOW_SPEED_TIME] = max(1, (int) ceil($options['read_timeout']));
                // A command is sent once. libcurl re-sends a request, POST and DELETE
                // included, when the pooled connection it went out on closes before any
                // byte of the answer came back - and that is also what a lost answer looks
                // like: the api may have read the command and started a process. So a
                // command takes a connection of its own; libcurl replays only on a reused
                // one, and a fresh one is never stale. A read keeps the pool, replay and
                // all. The connection goes back to the pool afterwards for reads to reuse.
                if (!in_array(strtoupper($request->getMethod()), ['GET', 'HEAD'], true)) {
                    $options['curl'][\CURLOPT_FRESH_CONNECT] = true;
                }

                return $handler($request, $options);
            };
        });
        $client = new Client([
            'handler' => $stack,
            'connect_timeout' => $connectTimeout,
        ]);
        $this->acme = new Api\AcmeApi($client, $this->configuration, $cache);
        $this->brands = new Api\BrandsApi($client, $this->configuration, $cache);
        $this->contacts = new Api\ContactsApi($client, $this->configuration, $cache);
        $this->dns = new Api\DnsApi($client, $this->configuration, $cache);
        $this->domains = new Api\DomainsApi($client, $this->configuration, $cache);
        $this->financial = new Api\FinancialApi($client, $this->configuration, $cache);
        $this->hosts = new Api\HostsApi($client, $this->configuration, $cache);
        $this->notifications = new Api\NotificationsApi($client, $this->configuration, $cache);
        $this->processes = new Api\ProcessesApi($client, $this->configuration, $cache);
        $this->providers = new Api\ProvidersApi($client, $this->configuration, $cache);
        $this->sitelock = new Api\SitelockApi($client, $this->configuration, $cache);
        $this->ssl = new Api\SslApi($client, $this->configuration, $cache);
    }
}
