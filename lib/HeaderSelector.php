<?php
/**
 * Realtime Register api client for php - api version 2.18.0.
 *
 * Generated from the api's OpenAPI document; a change made here is lost when it is generated again.
 */

namespace RealtimeRegister;

/**
 * The Accept header of a request.
 *
 * @internal
 */
final class HeaderSelector
{
    /**
     * The Accept header for the media types an operation answers in. One type goes out as
     * it is, and so do several without json among them. Several with json are ranked so the
     * api answers json where it can: application/json first, then the other json types
     * (`+json`), then the rest, each rank a weight below the one before -
     * `application/json,application/octet-stream;q=0.9`.
     *
     * @param non-empty-list<string> $mediaTypes as the operation lists them, none weighted
     */
    public static function accept(array $mediaTypes): string
    {
        $json = preg_grep('~(?i)^(application/json|[^;/ \t]+/[^;/ \t]+[+]json)[ \t]*(;.*)?$~', $mediaTypes);
        if (count($mediaTypes) === 1 || $json === []) {
            return implode(',', $mediaTypes);
        }

        $ranks = [[], [], []];
        foreach ($mediaTypes as $mediaType) {
            $rank = stripos(trim($mediaType), 'application/json') === 0 ? 0 : (in_array($mediaType, $json, true) ? 1 : 2);
            $ranks[$rank][] = trim($mediaType);
        }

        $accept = [];
        $weight = 10;
        foreach (array_filter($ranks) as $rank) {
            foreach ($rank as $mediaType) {
                $accept[] = $weight === 10 ? $mediaType : trim($mediaType, '; ') . ';q=0.' . $weight;
            }
            $weight--;
        }
        return implode(',', $accept);
    }
}
