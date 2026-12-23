<?php
/**
 * Realtime Register api client for php - api version 2.18.1.
 *
 * Generated from the api's OpenAPI document; a change made here is lost when it is generated again.
 */

namespace RealtimeRegister;

/**
 * Offset paging over this api's listings, behind the `*Pages()` and `*All()` methods: the walk
 * stops on an empty page, a short page (measured against the `limit` the answer echoes - the
 * api clamps the one asked for), on `total`, or when the answer carries no page size at all.
 * An export reads its rows off the response with streamEntities().
 *
 * @internal
 */
final class Pagination
{
    /**
     * @param callable(array<string, mixed>): mixed $fetch a generated listing method
     * @param array<string, mixed> $arguments its named arguments; `offset` is the start
     * @return \Generator<int, Page<mixed>>
     */
    public static function paginate(callable $fetch, array $arguments = []): \Generator
    {
        $position = $arguments['offset'] ?? 0;
        // only the first page pays for the count: later requests go out with
        // total=false (their pages read total() as null) and the loop remembers
        // the first page's total
        $total = null;
        $first = true;
        while (true) {
            $call = array_merge($arguments, ['offset' => $position]);
            if (!$first) {
                $call['total'] = false;
            }
            $page = new Page($fetch($call));
            yield $page;
            if ($first) {
                $total = $page->total();
                $first = false;
            }
            $count = $page->count();
            if ($count === 0 || $page->limit() === null || $count < $page->limit()) {
                return;
            }
            $position += $count;
            if ($total !== null && $position >= $total) {
                return;
            }
        }
    }

    /**
     * Yields the decoded elements of a response body's top-level `entities` array as
     * they arrive, without ever holding the whole body: a small byte-level state
     * machine tracks strings and escapes, finds the `"entities"` key at object depth 1,
     * and emits one json_decode per complete array element. Scanning bytes is utf-8
     * safe - multibyte sequences never contain the ascii structural characters the
     * machine acts on.
     *
     * The body is complete when the `]` closing `entities` has arrived, or, without an
     * `entities` key, when the top-level object has closed. A body that ends short of that
     * - cut mid-row, between rows, or before the array opened - throws once the rows that
     * did arrive are yielded, as does an element that is not json.
     *
     * @throws \JsonException when the body ends early or an element is not json
     * @return \Generator<mixed>
     */
    public static function streamEntities(\Psr\Http\Message\StreamInterface $body, int $chunkSize = 65536): \Generator
    {
        $key = 'entities';
        $buffer = '';
        $found = $inString = $escaped = false;
        $depth = 0;
        $scanFrom = 0;
        $elementStart = null;
        // Locating the array is its own state machine, because `entities` is only the
        // key when it is a key, at the top level. Searching the body for `"entities"` -
        // which is what this used to do - matches the text wherever it appears, and then
        // streams whatever array comes next: `{"note": "entities", "tags": [...],
        // "entities": [...]}` and `{"meta": {"entities": [...]}, "entities": [...]}`
        // both yielded the decoy.
        $prePos = 0;
        $preInString = $preEscaped = false;
        $preDepth = 0;
        $preStringStart = -1;
        $preState = 0; // 0 scanning, 1 read the key (want ':'), 2 read the colon (want '[')
        $preClosed = false; // the top-level object closed without an `entities` array
        while (!$body->eof()) {
            $chunk = $body->read($chunkSize);
            if ($chunk === '') {
                continue;
            }
            $buffer .= $chunk;
            if (!$found) {
                $preLength = \strlen($buffer);
                while ($prePos < $preLength) {
                    $byte = $buffer[$prePos];
                    if ($preInString) {
                        if ($preEscaped) {
                            $preEscaped = false;
                        } elseif ($byte === '\\') {
                            $preEscaped = true;
                        } elseif ($byte === '"') {
                            $preInString = false;
                            if ($preDepth === 1 && $preState === 0
                                && \substr($buffer, $preStringStart + 1, $prePos - $preStringStart - 1) === $key) {
                                $preState = 1;
                            }
                        }
                        $prePos++;
                        continue;
                    }
                    if ($preState !== 0 && ($byte === ' ' || $byte === "\t" || $byte === "\r" || $byte === "\n")) {
                        $prePos++;
                        continue;
                    }
                    if ($preState === 1) {
                        $preState = $byte === ':' ? 2 : 0;
                        if ($preState === 2) {
                            $prePos++;
                            continue;
                        }
                    } elseif ($preState === 2) {
                        if ($byte === '[') {
                            $found = true;
                            $prePos++;
                            break;
                        }
                        $preState = 0;
                    }
                    if ($byte === '"') {
                        $preInString = true;
                        $preStringStart = $prePos;
                    } elseif ($byte === '{' || $byte === '[') {
                        $preDepth++;
                    } elseif ($byte === '}' || $byte === ']') {
                        $preDepth--;
                        if ($preDepth === 0) {
                            $preClosed = true;
                        }
                    }
                    $prePos++;
                }
                if (!$found) {
                    // nothing behind the scan is needed again, except a string it is
                    // still inside - that one has to stay whole to be compared
                    $keep = $preInString ? $preStringStart : $prePos;
                    if ($keep > 0) {
                        $buffer = \substr($buffer, $keep);
                        $prePos -= $keep;
                        if ($preInString) {
                            $preStringStart -= $keep;
                        }
                    }
                    continue;
                }
                $buffer = \substr($buffer, $prePos);
                $prePos = 0;
                $scanFrom = 0;
            }
            $length = \strlen($buffer);
            for ($position = $scanFrom; $position < $length; $position++) {
                $byte = $buffer[$position];
                if ($inString) {
                    if ($escaped) {
                        $escaped = false;
                    } elseif ($byte === '\\') {
                        $escaped = true;
                    } elseif ($byte === '"') {
                        $inString = false;
                    }
                } elseif ($byte === '"') {
                    $inString = true;
                    if ($depth === 0 && $elementStart === null) {
                        $elementStart = $position;
                    }
                } elseif ($byte === '{' || $byte === '[') {
                    if ($depth === 0 && $elementStart === null) {
                        $elementStart = $position;
                    }
                    $depth++;
                } elseif ($byte === '}' || $byte === ']') {
                    if ($depth === 0) {
                        if ($elementStart !== null) {
                            yield self::decodeElement(\substr($buffer, $elementStart, $position - $elementStart));
                        }
                        return;
                    }
                    $depth--;
                    if ($depth === 0) {
                        yield self::decodeElement(\substr($buffer, $elementStart, $position - $elementStart + 1));
                        $elementStart = null;
                    }
                } elseif ($depth === 0 && $byte === ',') {
                    if ($elementStart !== null) {
                        yield self::decodeElement(\substr($buffer, $elementStart, $position - $elementStart));
                        $elementStart = null;
                    }
                } elseif ($depth === 0 && $elementStart === null && !\str_contains(" \t\r\n", $byte)) {
                    $elementStart = $position; // a bare scalar element (number, true, null)
                }
            }
            // retain an element in flight for the final slice, never re-scan it
            if ($elementStart !== null) {
                $buffer = \substr($buffer, $elementStart);
                $elementStart = 0;
            } else {
                $buffer = '';
            }
            $scanFrom = \strlen($buffer);
        }
        if (!$found && $preClosed) {
            return;
        }
        throw new \JsonException($found
            ? 'the body ended before the `entities` array closed'
            : 'the body ended before an `entities` array or the end of the object');
    }

    /**
     * Follows the bytes of a json document, chunk by chunk, far enough to tell whether it
     * ended: the value it opened closed. $state carries the scan from one chunk to the next
     * (start it as `[0, false, false, false]`); answers whether the document ended with
     * $chunk. The export to a sink feeds it what it writes, so a body cut short under a clean
     * end at the http layer is not taken for the whole export.
     *
     * @param array{int, bool, bool, bool} $state depth, opened, in a string, after a backslash
     */
    public static function followJson(string $chunk, array &$state): bool
    {
        [$depth, $opened, $quoted, $escaped] = $state;
        $length = \strlen($chunk);
        for ($at = 0; $at < $length; $at++) {
            if ($escaped) {
                $escaped = false;
                continue;
            }
            // straight to the next byte the end turns on
            $at += \strcspn($chunk, '"\\{}[]', $at);
            if ($at >= $length) {
                break;
            }
            $byte = $chunk[$at];
            if ($quoted) {
                $escaped = $byte === '\\';
                $quoted = $byte !== '"';
            } elseif ($byte === '"') {
                $quoted = true;
            } elseif ($byte === '{' || $byte === '[') {
                $depth++;
                $opened = true;
            } elseif ($byte === '}' || $byte === ']') {
                $depth--;
            }
        }
        $state = [$depth, $opened, $quoted, $escaped];
        return $opened && $depth === 0 && !$quoted;
    }

    /**
     * @throws \JsonException
     */
    private static function decodeElement(string $element): mixed
    {
        return \json_decode($element, false, 512, \JSON_THROW_ON_ERROR);
    }
}
