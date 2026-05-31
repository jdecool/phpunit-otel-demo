<?php

declare(strict_types=1);

namespace App;

use Countable;
use UnderflowException;

/**
 * A classic LIFO stack.
 *
 * @template T
 */
final class Stack implements Countable
{
    /** @var list<T> */
    private array $items = [];

    /**
     * @param T $item
     */
    public function push(mixed $item): void
    {
        $this->items[] = $item;
    }

    /**
     * @return T
     */
    public function pop(): mixed
    {
        if ($this->isEmpty()) {
            throw new UnderflowException('Cannot pop from an empty stack.');
        }

        return array_pop($this->items);
    }

    /**
     * @return T
     */
    public function peek(): mixed
    {
        if ($this->isEmpty()) {
            throw new UnderflowException('Cannot peek into an empty stack.');
        }

        return $this->items[count($this->items) - 1];
    }

    public function isEmpty(): bool
    {
        return $this->items === [];
    }

    public function count(): int
    {
        return count($this->items);
    }
}
