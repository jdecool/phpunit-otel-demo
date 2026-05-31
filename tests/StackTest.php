<?php

declare(strict_types=1);

namespace App\Tests;

use App\Stack;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;
use UnderflowException;

#[CoversClass(Stack::class)]
final class StackTest extends TestCase
{
    public function testNewStackIsEmpty(): void
    {
        $stack = new Stack();

        self::assertTrue($stack->isEmpty());
        self::assertCount(0, $stack);
    }

    public function testPushIncreasesCount(): void
    {
        $stack = new Stack();
        $stack->push('a');
        $stack->push('b');

        self::assertCount(2, $stack);
        self::assertFalse($stack->isEmpty());
    }

    public function testPopReturnsLastPushed(): void
    {
        $stack = new Stack();
        $stack->push('a');
        $stack->push('b');

        self::assertSame('b', $stack->pop());
        self::assertCount(1, $stack);
    }

    public function testLifoOrder(): void
    {
        $stack = new Stack();
        $stack->push(1);
        $stack->push(2);
        $stack->push(3);

        self::assertSame(3, $stack->pop());
        self::assertSame(2, $stack->pop());
        self::assertSame(1, $stack->pop());
        self::assertTrue($stack->isEmpty());
    }

    public function testPeekDoesNotRemove(): void
    {
        $stack = new Stack();
        $stack->push('top');

        self::assertSame('top', $stack->peek());
        self::assertCount(1, $stack);
    }

    public function testPopOnEmptyThrows(): void
    {
        $this->expectException(UnderflowException::class);

        (new Stack())->pop();
    }

    public function testPeekOnEmptyThrows(): void
    {
        $this->expectException(UnderflowException::class);

        (new Stack())->peek();
    }

    public function testMixedPushPop(): void
    {
        $stack = new Stack();
        $stack->push(1);
        $stack->push(2);

        self::assertSame(2, $stack->pop());

        $stack->push(3);

        self::assertSame(3, $stack->pop());
        self::assertSame(1, $stack->pop());
        self::assertTrue($stack->isEmpty());
    }
}
