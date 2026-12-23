<?php
/**
 * Realtime Register api client for php - api version 2.18.1.
 *
 * Generated from the api's OpenAPI document; a change made here is lost when it is generated again.
 */

namespace RealtimeRegister;

/**
 * One page of a listing, as the `*Pages()` methods hand them out: its entities - count it,
 * loop over it - and where it sits in the whole. `$page->listing` is the answer itself.
 *
 * @template T
 * @implements \IteratorAggregate<int, T>
 */
final class Page implements \Countable, \IteratorAggregate
{
    /**
     * @internal built by the `*Pages()` methods
     */
    public function __construct(public readonly object $listing)
    {
    }

    /**
     * The entities of this page.
     *
     * @return list<T>
     */
    public function entities(): array
    {
        return \method_exists($this->listing, 'getEntities') ? ($this->listing->getEntities() ?? []) : [];
    }

    /** Where this page starts in the whole listing. */
    public function offset(): ?int
    {
        return $this->pagination()?->getOffset();
    }

    /** The page size the api answered with: what was asked, or less where the api clamps it. */
    public function limit(): ?int
    {
        return $this->pagination()?->getLimit();
    }

    /** How many records the whole listing matches; null on the pages after the first, which do not ask. */
    public function total(): ?int
    {
        return $this->pagination()?->getTotal();
    }

    public function count(): int
    {
        return \count($this->entities());
    }

    /**
     * @return \ArrayIterator<int, T>
     */
    public function getIterator(): \ArrayIterator
    {
        return new \ArrayIterator($this->entities());
    }

    private function pagination(): ?Model\Pagination
    {
        return \method_exists($this->listing, 'getPagination') ? $this->listing->getPagination() : null;
    }
}
