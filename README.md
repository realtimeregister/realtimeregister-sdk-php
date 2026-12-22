# realtimeregister/realtimeregister

The PHP client for the [Realtime Register API](https://realtimeregister.com/docs/api/): domains, DNS, SSL
certificates, contacts and the rest of it. PHP 8.3 or later.

- API version: 2.18.0

> **Using `realtimeregister/realtimeregister-php`?** That is the current client, at 1.x, from
> <https://github.com/realtimeregister/realtimeregister-php>; it stays on Packagist, and this
> package does not replace it in place. This one is its successor, with its own interface: the
> [migration guide](https://realtimeregister.com/docs/api/clients/php-migration/) maps the one
> onto the other. The two cannot be installed together: both define classes such as
> `RealtimeRegister\Api\DomainsApi`, so Composer refuses this package next to the other one.

## Installation

> **Beta.** This is a 0.x version: its surface can still change from one minor version to the
> next. Pin the minor: composer records a caret constraint, which below 1.0 stops at the next
> minor, so `^0.1.1` takes patch releases only.

From [Packagist](https://packagist.org/packages/realtimeregister/realtimeregister):

```
composer require realtimeregister/realtimeregister
```

## Getting started

One entry point, `RealtimeRegisterClient`, with a property per group of operations:
`$client->domains`, `$client->contacts`, `$client->processes` and so on. A client talks to
production, or to OT&E, the test environment with keys of its own, with
`environment: ApiEnvironment::OTE`. The api key comes from the environment, never from code:

```php
<?php
use RealtimeRegister\RealtimeRegisterClient;
use RealtimeRegister\Model\CreateDomainCommand;
use RealtimeRegister\Model\DomainFields;
use RealtimeRegister\Model\DomainFilter;
use RealtimeRegister\ApiException;
use RealtimeRegister\Exception\ObjectExistsException;

$client = new RealtimeRegisterClient(getenv('RTR_API_KEY'), customer: getenv('RTR_CUSTOMER'));

// list domains
$listing = $client->domains->listDomains(limit: 10);

// how many a listing matches, without reading any: its filter and q select them
$matching = $client->domains->countDomains(filter: [DomainFilter::tld()->eq('com')]);

// every listing can be iterated: lazy pages, a flat entity iterator, or a typed
// fields-selected export, whose rows are SparseDomain: every property optional
foreach ($client->domains->listDomainsPages(limit: 100) as $page) { /* ... */ }
foreach ($client->domains->listDomainsAll(filter: [DomainFilter::tld()->eq('com')]) as $domain) { /* ... */ }
foreach ($client->domains->exportDomains(fields: [DomainFields::DOMAIN_NAME, DomainFields::EXPIRY_DATE]) as $row) { /* ... */ }

// every billable command can be priced without being executed. A model takes its fields
// as named arguments, spelled as the api reference spells them, and php refuses a name the
// model does not have. No customer: the client fills in its own, and a command that names
// one acts for that one
$command = new CreateDomainCommand(registrant: 'mycontact', period: 12);
$quote = $client->domains->createDomainAsQuote('example.com', $command);

// a command that starts a process returns ProcessResponse<T>: the body, the id of the
// process (what its notifications and GET /processes/{id} refer to), and whether the
// API answered 202 - it accepted the command and a notification follows
$pending = [];
$created = $client->domains->createDomain('example.com', $command);
if ($created->isAsync() && $created->getProcessId() !== null) {
    $pending[$created->getProcessId()] = 'example.com';
}

// an api error is raised as the exception class of its type, its body typed on getModel()
try {
    $client->domains->createDomain('example.com', $command);
} catch (ObjectExistsException $error) {
    $identifier = $error->getModel()->getIdentifier(); // getModel() is a Model\ObjectExists
} catch (ApiException $error) {
    $process = $error->getProcessId();    // X-Process-Id, when the failure has a process
}

// unknown wire fields are ignored; an enum value this client does not know reads as the
// enum's UNRECOGNIZED case instead of failing the answer - a case to read, not a value to
// send: a request carrying it is refused unsent
```

**A getter returns null only where the api may leave the field out.** A field the api
reference marks required has a non-null getter: `getDomain()` returns a `Domain` whose
`getCreatedDate()` is a `DateTimeImmutable`, and an answer that lacks one raises an
`ApiException` naming it rather than hand back a model that breaks its own types. Its
`getExpiryDate()` is a `?DateTimeImmutable`: a registry does not always give one. A `fields`
selection is the other case: it leaves out what it did not select, so it is a method of its
own returning a type of its own - `getDomainSparse('example.com', [DomainFields::EXPIRY_DATE])`
returns a `SparseDomain`, the same properties with every one optional, and
`listDomainsSparse(fields: [...])` a `SparseDomainsList`, whose pagination is still there. The
full read takes no `fields`, and no listing takes `export`: an export's rows are a selection
too, which `exportDomains()` reads as `SparseDomain`. A model you build yourself
throws a `LogicException` from the getter of a required field you did not set. An error
status is never returned as a value: it is always thrown, see below.

**One client, one customer.** The customer handle a third of this api is scoped to is client configuration,
not a per-call argument: the operations under `/customers/{customer}/...` no
longer take one, and the commands that carry it in their body have it filled in.
A client speaks for one customer - build a second one to act for another.

**A command sends what you set.** A field left unset is left out, not filled in with
the default the api reference names - the api applies that itself. A date field takes
any `DateTimeInterface` and holds a `DateTimeImmutable` copy of it, which is what its
getter and every answer give back. A map field goes out as a json
object and a list field as a json array, whatever the keys of the php array holding it:
an empty map is `{}`, an `array_filter`ed list is still a list.

**The api key is refused if it holds a control character.** A key read from a file or
an environment variable often ends in a line break, which cannot go into a header: the
constructor, and `$client->configuration->setApiKey()`, throw an InvalidArgumentException
whose message does not quote the key. Trim what you read.

**Paging is not a snapshot.** The page and entity iterators walk the listing as a
series of independent requests, so records created, deleted or re-ordered while you
walk can come back twice or never come back at all - offsets shift underneath. That is
inherent to offset pagination. Use it for browsing; when the result has to be complete
and coherent, take the export variant instead: one request, streamed, nothing shifting
between pages while you read. There are two: the parsed one, which hands you typed
rows, and the sink one (`export*To`), which copies the bytes into a
file-like object untouched - no model, nothing held whole - for putting an export on
disk or through a pipe.

## Timeouts

Each request has a deadline by its kind: `readTimeout` for a GET, `writeTimeout` for a
command, `exportTimeout` for an export, and `connectTimeout` for making the connection. They
default to 60 seconds, 300, 3600 and 10. The first three are the longest the api may stay
silent, not a total, so a transfer that is still arriving is never cut off. Set them per
client, in seconds:

```php
$client = new RealtimeRegisterClient(
    getenv('RTR_API_KEY'),
    customer: getenv('RTR_CUSTOMER'),
    readTimeout: 30,
    writeTimeout: 120,
);
```

## Errors

A call the api answers with an error status throws an `ApiException`. The api's error body
names its kind in `type`, and the call throws the exception class of that type, an
`ApiException` itself, with the body typed on `getModel()`:

```php
use RealtimeRegister\ApiException;
use RealtimeRegister\Exception\ObjectExistsException;
use RealtimeRegister\Exception\ProviderUnavailableException;

try {
    $client->domains->createDomain('example.com', $command);
} catch (ObjectExistsException $e) {
    $e->getModel()->getIdentifier();  // getModel(): Model\ObjectExists
} catch (ProviderUnavailableException $e) {
    $e->getModel()->getEndDate();     // when to try again
} catch (ApiException $e) {
    $e->getCode();                    // the status; getModel() the base SrsError, or null
}
```

- **The type decides, not the status.** A 503 `ProviderUnavailable` on a command that does
  not declare a 503 is still a `ProviderUnavailableException`.
- **The names.** The api type without its own trailing `Error` or `Exception`, plus
  `Exception`, in `RealtimeRegister\Exception`: `ObjectExists` is `ObjectExistsException`,
  `ValidationError` is `ValidationException`, `ConstraintViolationException` keeps its name.
  The body each carries is a model in `RealtimeRegister\Model`: `ObjectExists`,
  `ValidationDetails`, `ConstraintViolationDetails`.
- **A type this client does not know yet** is a plain `ApiException` whose `getModel()` is
  the base `SrsError`: `getType()` and `getMessage()`. A body that is empty or not an api
  error (a 401, a 404) has no model: `getModel()` is null.
- **Everything else stays on `ApiException`**: the status (`getCode()`), the headers, the
  raw body, `getProcessId()`, and `getResponseObject()` - the same model as `getModel()`,
  untyped.
- **No answer at all** - a refused connection, a failed DNS lookup or TLS handshake, a
  deadline that ran out - is a `TransportException`, an `ApiException` with no status
  (`getCode()` is 0) and guzzle's exception on `getPrevious()`.

## Consenting to a charge

Some charges need explicit consent, such as a premium domain or a registrant change: without
it the api refuses the command with a `BillableAcknowledgmentNeededException` that carries a
quote. To consent, send the quote's lines back as the command's `billables`. `RealtimeRegisterClient::commandBillables` makes them
from a quote, which you get before the command or from the error. It keeps product, action and
quantity only, as a command refuses the rest of a line.

```php
use RealtimeRegister\Exception\BillableAcknowledgmentNeededException;
use RealtimeRegister\Model\UpdateDomainCommand;
use RealtimeRegister\RealtimeRegisterClient;

// from a quote, before the command; the total is in cents
$quote = $client->domains->createDomainAsQuote('example.com', $command)->getQuote();
echo $quote->getCurrency(), ' ', $quote->getTotal(), PHP_EOL;
$command->setBillables(RealtimeRegisterClient::commandBillables($quote));
$client->domains->createDomain('example.com', $command);

// or from the error
$update = new UpdateDomainCommand(registrant: 'newcontact');
try {
    $client->domains->updateDomain('example.com', $update);
} catch (BillableAcknowledgmentNeededException $e) {
    $update->setBillables(RealtimeRegisterClient::commandBillables($e->getModel()->getQuote()));
    $client->domains->updateDomain('example.com', $update);
}
```

## Filtering

A listing's `filter` is a list of conditions, each sent as one query parameter
(`field=value` for `eq`, `field:operator=value` otherwise) in the order given; the api
ANDs them, and the same field may repeat. A condition comes from a field handle. Every
listing with documented fields has a filter class (`DomainFilter` for `listDomains`,
`ProcessFilter` for `listProcesses`, ...) with one static method per field, returning its
typed handle:

```php
use RealtimeRegister\Filter;
use RealtimeRegister\Model\DomainFilter;
use RealtimeRegister\Model\DomainStatus;

$listing = $client->domains->listDomains(filter: [
    // the same field twice: neither pattern may match
    DomainFilter::domainName()->notLike('a%'),
    DomainFilter::domainName()->notLike('b%'),
    // typed values: a date goes in UTC, an enum as its wire value
    DomainFilter::expiryDate()->lt(new DateTimeImmutable('2027-01-01T00:00:00Z')),
    DomainFilter::status()->isIn([DomainStatus::OK, DomainStatus::CLIENT_HOLD]),
    // a field the filter class does not list, or a name only known as text
    DomainFilter::field('customField')->eq('x'),
]);
```

`$fields` selects the same way, from what the entity has rather than what it filters on: `fields: [DomainFields::EXPIRY_DATE]`, and `new FieldText('customField')` for a name only known as text. It is an argument of the `*Sparse` methods and the exports, which answer the `Sparse` type. `NotificationFields` holds what every notification has, not the fields of its subtypes.

`$order` takes the cases of the listing's order enum, `order: [DomainOrder::EXPIRY_DATE_DESC, DomainOrder::DOMAIN_NAME]`, and `new OrderText('-customField')` for one only known as text. A listing's conditions and order values fit that listing and no other: phpstan reports the rest, and the listing refuses them with an `InvalidArgumentException`.

`DomainFilter::field($name)` is a text handle; next to a string it takes an int, float, bool or
`DateTimeInterface` and formats it as the typed handles do. Each handle has a method per
operator its type allows:

| handle         | operators |
| -------------- | --------- |
| `TextField`    | `eq` `ne` `like` `notLike` `gt` `lt` `gte` `lte` `isIn` `notIn` `isNull` `notNull` |
| `NumberField`  | `eq` `ne` `gt` `lt` `gte` `lte` `isIn` `notIn` `isNull` `notNull` |
| `TimeField`    | `eq` `gt` `lt` `gte` `lte` `isNull` `notNull` |
| `BooleanField` | `eq` `ne` `isNull` `notNull` |
| `EnumField`    | `eq` `ne` `like` `notLike` `isIn` `notIn` `isNull` `notNull` (`like`/`notLike` take a pattern string) |

A time goes in UTC with a `Z`, to the second, with milliseconds only when there are any.
`isIn`/`notIn` take an array and send its values joined with commas, as the api splits
them; `isNull` and `notNull` take no value. A condition the api could not read as asked
throws an `InvalidArgumentException` when it is built, before anything is sent: a field
name that is not ASCII letters, an empty `isIn`/`notIn` array, or a value of one that
contains a comma.

## Caching reference data

The operations that read reference data - TLD metadata, brand locales, countries,
providers, registry accounts, price lists, SSL products, validation categories - have a
`*Cached` twin that answers from the client's cache for as long as the api reference says
the data holds (a day for most, half an hour for provider downtime windows). Caching is
opt-in per call site: the plain operation always goes to the api.

```php
// TLD metadata, from the api once and then from the cache for a day
$info = $client->providers->infoTldCached('com');
$info = $client->providers->infoTldCached('com'); // served locally, no request
```

The cache is the client's own, a map in its memory, unless the client is given one: any
[PSR-16](https://www.php-fig.org/psr/psr-16/) cache, such as Symfony's `Psr16Cache` or
Laravel's `Cache::store()`, so that several processes share the answers through redis or
memcached:

```php
$client = new RealtimeRegisterClient(getenv('RTR_API_KEY'), cache: $psr16Cache);
```

A key starts with `realtimeregister.` and is derived from the api's base url and the client's
customer handle, so a shared store keeps one environment's and one customer's answers apart
from another's. The handle is an identifier, not a secret: anyone who knows it can derive the
key, and every api key of one customer shares its entries. That separates tenants in a store
you control; it is not a boundary against someone who can already read the store. The stored
value is the answer as json, so a caller changing a returned model cannot change what the
next call reads.

## Binary content

A value the api sends base64 encoded is bytes in the client: a php string holding them as
they are, never the base64 text.

```php
<?php
use RealtimeRegister\Model\CertificateFormat;

// the certificate's bytes, decoded: what they are depends on the format - a zip archive
// for ZIP, PEM text for CRT, CSR, PKCS7 (a PKCS#7 container), CA_BUNDLE and FULLCHAIN
// (the certificate followed by its chain), a json array of {Filename, Certificate} for CA
file_put_contents('certificate.zip', $client->ssl->downloadCertificate($certificateId, CertificateFormat::ZIP));
```

A download whose body is not base64 throws an `ApiException`;
`downloadCertificateWithHttpInfo()` returns the base64 text as the api sent it.

## Commands that start a process

A command whose response carries `X-Process-Id` returns a
`\RealtimeRegister\ProcessResponse` from its plain method (and its `*Async` promise),
not the bare body:

- `getProcessId()`: the `X-Process-Id` header as an int, what the notifications and
  `$client->processes->getProcess($id)` refer to; null when the response carried none.
- `isAsync()`: true when the API answered 202: it accepted the command and a notification
  follows. False on 200/201 - which does not by itself mean the process has completed.
- `getResult()`: the decoded body; null for a command without one, and for a status the api reference
  declares without one when another has one, which its type says.

An `ApiException` carries `getProcessId()` too, whatever the status, null when the request
failed before a process existed.

Every operation also offers a `*WithHttpInfo` variant exposing the status code and the
response headers next to the deserialized body: a `\RealtimeRegister\ApiResponse` with
`getData()`, `getStatusCode()`, `getHeaders()` and `getHeader($name)`, the body typed per
operation (`ApiResponse<DomainsList>`). A status the api reference declares without a body gives a
null body.

## Untyped values

A process reads as the type its `commandType` maps to - a `CreateDomainProcess`, whose
`getCommand()` is the `CreateDomainCommand` that started it - and a notification as the
type its `eventType` maps to, whose `getPayload()` is typed too: a `NotificationPayload`,
narrowed by the type that carries one (`SyncDomainNotification::getPayload()` is a
`ChangeNotificationPayload`). A type this client does not know yet reads as the base. A
process that failed after the api accepted its command has its error in `getError()`, an
`SrsError` read as the type its `type` maps to - an `ObjectExists`, the model a call's
`ObjectExistsException` carries - or the base for a type added later. A webhook's
body reads the same way with `RealtimeRegisterClient::parseNotification($body)`, after its
`Signature` header has been checked against the raw body.

A few values the api reference leaves untyped - the `infoProcess` answer, and the command of a
process read as the base `Process` - are associative arrays all the way down, objects nested in them included, with the api's
integers as `int`:

```php
$process = $client->processes->getProcess(5002134197);
if ($process instanceof \RealtimeRegister\Model\CreateDomainProcess) {
    $registrant = $process->getCommand()->getRegistrant();
} else {
    // a command type added after this client was generated
    $untyped = $process->getCommand();
    $amount = is_array($untyped) ? ($untyped['billables'][0]['amount'] ?? null) : null;
}
if ($process->getError() instanceof \RealtimeRegister\Model\ObjectExists) {
    $identifier = $process->getError()->getIdentifier();
}
```

## When a command's answer is lost

A command - any POST, PUT, PATCH or DELETE - is sent once. If its answer is lost, because
the connection dropped or the deadline passed after the request went out, the call throws
a `TransportException` - an `ApiException` with code 0 and no response - and does not retry: the api may
already have acted on it, and nothing would tell a second one from the first. A read (GET)
may be retried by the HTTP stack; a command never is. That is also why every command
opens a connection of its own: libcurl replays a request on a reused connection that
closes before answering, and a lost answer looks exactly like that.

To find out whether it ran, list the processes for that object created since just before
the call. Continue from the process found, or send the command again if there is none:

```php
use RealtimeRegister\Exception\TransportException;
use RealtimeRegister\Model\ProcessFilter;

$sentAt = new DateTimeImmutable('-1 minute'); // just before the call, with a margin for clock drift
try {
    $created = $client->domains->createDomain('example.com', $command);
} catch (TransportException $e) {
    // no answer: whether the api acted on it is unknown
    $processes = $client->processes->listProcesses(filter: [
        ProcessFilter::type()->eq('domain'),
        ProcessFilter::identifier()->eq('example.com'),
        ProcessFilter::action()->eq('create'),
        ProcessFilter::createdDate()->gte($sentAt),
    ])->getEntities();
    if ($processes) {
        // it reached the api: follow $processes[0]->getId() and its getStatus()
    } else {
        $created = $client->domains->createDomain('example.com', $command); // it never arrived
    }
}
```

## Logging, a proxy or a test double

The constructor's `middleware:` takes [guzzle middleware](https://docs.guzzlephp.org/en/stable/handlers-and-middleware.html#middleware),
the first in the list seeing a request first. Each runs before the deadlines and the single
send of a command, so it cannot change them. A layer that retries does send a command again,
so leave retries to reads. Without a `proxy` option of your own, guzzle takes the proxy from
`HTTPS_PROXY` and `NO_PROXY` in the environment.

```php
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\MessageFormatter;
use GuzzleHttp\Middleware;
use GuzzleHttp\Psr7\Response;
use RealtimeRegister\RealtimeRegisterClient;

// through a PSR-3 logger. This format leaves out the Authorization header: {request} would log the api key
$logged = Middleware::log($logger, new MessageFormatter('{method} {uri} {code}'));

// through a proxy: a request option, as any guzzle option
$proxied = static fn (callable $next) => static fn ($request, array $options) =>
    $next($request, ['proxy' => 'http://proxy.internal:3128'] + $options);

$client = new RealtimeRegisterClient(getenv('RTR_API_KEY'), middleware: [$logged, $proxied]);

// in a test: the answers come from guzzle's mock, and nothing is sent
$mock = new MockHandler([new Response(200, [], '{"domainName": "example.com"}')]);
$client = new RealtimeRegisterClient('key', middleware: [static fn (callable $next) => $mock]);
```

A layer that reads a response body has to leave a streamed export's alone: `export*()` and
`export*To()` read it as it arrives.

## IsProxy

The [IsProxy interface](https://realtimeregister.com/docs/api/isproxy/) is the fastest way to
check many domain names. It is a protocol of its own on a host of its own, so it has a client of
its own. A session stays open between calls, because opening one is what costs the time: end it
with `close()`, or leave that to the end of the object.

```php
use RealtimeRegister\IsProxy;

$isProxy = new IsProxy('is.yoursrs.com', getenv('RTR_API_KEY'));

$result = $isProxy->check('example', 'com');
echo $result->getDomain(), $result->isAvailable() ? ' is available' : ' is not available', PHP_EOL;

// these go out together, and the api answers them side by side
$isProxy->enable('premium');
foreach ($isProxy->checkMany('example', ['nl', 'com', 'net', 'org']) as $result) {
    echo $result->getDomain(), ' ', $result->getStatus(), ' ', $result->getExtras()['price'] ?? '', PHP_EOL;
}
```

Every session is encrypted: `STARTTLS`, a certificate verified against the host, and only then
the key. A server that refuses, no session, an answer that cannot be read and a wait past the
read deadline all throw an `IsProxyConnectionException`. A status this client does not know yet is
kept as `getStatus()` gives it. The `reason` function adds why a name is invalid to `getExtras()`,
where the api gives one. The test environment is `is.yoursrs-ote.com`.

## When the api is busy

The api runs only so many of a customer's commands at the same time. When that many are
running and the short queue that waits for one of them to finish is full too, it turns the
next command away with `429 Too Many Requests` - before running it, with no body and no
`Retry-After`. The call throws `TooManyRequestsException`, an `ApiException` like every api
error: nothing was done and no process was started (`getProcessId()` is null), so the same
call is safe to send again once one of the customer's running commands has finished. The
client neither waits nor resends on its own, for a read either.

```php
use RealtimeRegister\Exception\TooManyRequestsException;

try {
    $created = $client->domains->createDomain('example.com', $command);
} catch (TooManyRequestsException $e) {
    // nothing ran: send it again once one of the customer's commands has finished
}
```

## Source

This client is generated from the API description, and published from
<https://github.com/realtimeregister/realtimeregister-sdk-php>: report issues there.
