<?php

declare(strict_types=1);

namespace App;

use Countable;
use IteratorAggregate;
use OutOfBoundsException;
use Traversable;
use ArrayIterator;

/**
 * A lightweight, mostly-immutable list wrapper.
 *
 * @template T
 * @implements IteratorAggregate<int, T>
 */
final class Collection implements Countable, IteratorAggregate
{
    /** @var list<T> */
    private array $items;

    /**
     * @param list<T> $items
     */
    public function __construct(array $items = [])
    {
        $this->items = array_values($items);
    }

    /**
     * @param list<T> $items
     */
    public static function fromArray(array $items): self
    {
        return new self($items);
    }

    /**
     * @param T $item
     */
    public function push(mixed $item): self
    {
        return new self([...$this->items, $item]);
    }

    /**
     * @return T
     */
    public function first(): mixed
    {
        if ($this->isEmpty()) {
            throw new OutOfBoundsException('Cannot get first element of an empty collection.');
        }

        return $this->items[0];
    }

    /**
     * @return T
     */
    public function last(): mixed
    {
        if ($this->isEmpty()) {
            throw new OutOfBoundsException('Cannot get last element of an empty collection.');
        }

        return $this->items[count($this->items) - 1];
    }

    /**
     * @return T
     */
    public function get(int $index): mixed
    {
        if (!array_key_exists($index, $this->items)) {
            throw new OutOfBoundsException(sprintf('No element at index %d.', $index));
        }

        return $this->items[$index];
    }

    /**
     * @param callable(T): bool $predicate
     */
    public function filter(callable $predicate): self
    {
        return new self(array_values(array_filter($this->items, $predicate)));
    }

    /**
     * @param callable(T): mixed $mapper
     */
    public function map(callable $mapper): self
    {
        return new self(array_map($mapper, $this->items));
    }

    /**
     * @template R
     * @param callable(R, T): R $reducer
     * @param R $initial
     * @return R
     */
    public function reduce(callable $reducer, mixed $initial): mixed
    {
        return array_reduce($this->items, $reducer, $initial);
    }

    /**
     * @param T $item
     */
    public function contains(mixed $item): bool
    {
        return in_array($item, $this->items, true);
    }

    public function reverse(): self
    {
        return new self(array_reverse($this->items));
    }

    public function isEmpty(): bool
    {
        return $this->items === [];
    }

    /**
     * @return list<T>
     */
    public function toArray(): array
    {
        return $this->items;
    }

    public function count(): int
    {
        return count($this->items);
    }

    /**
     * @return Traversable<int, T>
     */
    public function getIterator(): Traversable
    {
        return new ArrayIterator($this->items);
    }
}
