<?php

declare(strict_types=1);

namespace App\Tests;

use App\Collection;
use OutOfBoundsException;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

#[CoversClass(Collection::class)]
final class CollectionTest extends TestCase
{
    public function testEmptyCollection(): void
    {
        $collection = new Collection();

        self::assertTrue($collection->isEmpty());
        self::assertCount(0, $collection);
    }

    public function testFromArrayReindexesKeys(): void
    {
        $collection = Collection::fromArray([2 => 'a', 5 => 'b']);

        self::assertSame(['a', 'b'], $collection->toArray());
    }

    public function testPushIsImmutable(): void
    {
        $original = Collection::fromArray([1, 2]);
        $next = $original->push(3);

        self::assertSame([1, 2], $original->toArray());
        self::assertSame([1, 2, 3], $next->toArray());
    }

    public function testFirst(): void
    {
        self::assertSame('a', Collection::fromArray(['a', 'b', 'c'])->first());
    }

    public function testFirstOnEmptyThrows(): void
    {
        $this->expectException(OutOfBoundsException::class);

        (new Collection())->first();
    }

    public function testLast(): void
    {
        self::assertSame('c', Collection::fromArray(['a', 'b', 'c'])->last());
    }

    public function testLastOnEmptyThrows(): void
    {
        $this->expectException(OutOfBoundsException::class);

        (new Collection())->last();
    }

    public function testGet(): void
    {
        self::assertSame('b', Collection::fromArray(['a', 'b', 'c'])->get(1));
    }

    public function testGetOutOfBoundsThrows(): void
    {
        $this->expectException(OutOfBoundsException::class);

        Collection::fromArray(['a'])->get(5);
    }

    public function testFilter(): void
    {
        $result = Collection::fromArray([1, 2, 3, 4, 5, 6])
            ->filter(static fn (int $n): bool => $n % 2 === 0);

        self::assertSame([2, 4, 6], $result->toArray());
    }

    public function testMap(): void
    {
        $result = Collection::fromArray([1, 2, 3])
            ->map(static fn (int $n): int => $n * $n);

        self::assertSame([1, 4, 9], $result->toArray());
    }

    public function testReduce(): void
    {
        $sum = Collection::fromArray([1, 2, 3, 4])
            ->reduce(static fn (int $carry, int $n): int => $carry + $n, 0);

        self::assertSame(10, $sum);
    }

    public function testChainingMapFilterReduce(): void
    {
        $result = Collection::fromArray([1, 2, 3, 4, 5])
            ->map(static fn (int $n): int => $n * 2)
            ->filter(static fn (int $n): bool => $n > 4)
            ->reduce(static fn (int $c, int $n): int => $c + $n, 0);

        self::assertSame(24, $result);
    }

    #[DataProvider('containsProvider')]
    public function testContains(mixed $needle, bool $expected): void
    {
        $collection = Collection::fromArray([1, 'two', 3.0]);

        self::assertSame($expected, $collection->contains($needle));
    }

    /**
     * @return iterable<string, array{mixed, bool}>
     */
    public static function containsProvider(): iterable
    {
        yield 'present int' => [1, true];
        yield 'present string' => ['two', true];
        yield 'strict type mismatch' => ['1', false];
        yield 'absent' => [99, false];
    }

    public function testReverse(): void
    {
        self::assertSame([3, 2, 1], Collection::fromArray([1, 2, 3])->reverse()->toArray());
    }

    public function testCountable(): void
    {
        self::assertCount(4, Collection::fromArray([1, 2, 3, 4]));
    }

    public function testIsIterable(): void
    {
        $collection = Collection::fromArray(['x', 'y', 'z']);
        $collected = [];

        foreach ($collection as $item) {
            $collected[] = $item;
        }

        self::assertSame(['x', 'y', 'z'], $collected);
    }

    public function testFilterCanProduceEmpty(): void
    {
        $result = Collection::fromArray([1, 2, 3])
            ->filter(static fn (int $n): bool => $n > 100);

        self::assertTrue($result->isEmpty());
    }
}
