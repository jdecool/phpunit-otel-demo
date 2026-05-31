<?php

declare(strict_types=1);

namespace App\Tests;

use App\Calculator;
use App\Collection;
use PHPUnit\Framework\Attributes\CoversNothing;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;

/**
 * Tests simulating a slow execution (sleeps) and/or a high memory consumption.
 * Grouped under "slow" and "memory" so they can be excluded:
 *
 *   vendor/bin/phpunit --exclude-group slow,memory
 *
 * These tests perform real assertions: they are slow/heavy by construction, not
 * by making the suite fail.
 */
#[CoversNothing]
#[Group('slow')]
#[Group('memory')]
final class SlowAndMemoryTest extends TestCase
{
    // ---------------------------------------------------------------------
    // Slow tests
    // ---------------------------------------------------------------------

    #[Group('slow')]
    #[DataProvider('sleepDurationProvider')]
    public function testSimulatedLatency(int $microseconds): void
    {
        $start = hrtime(true);
        usleep($microseconds);
        $elapsedMicros = (hrtime(true) - $start) / 1_000;

        self::assertGreaterThanOrEqual(
            $microseconds * 0.9,
            $elapsedMicros,
            'The sleep should last at least the requested duration.'
        );
    }

    /**
     * @return iterable<string, array{int}>
     */
    public static function sleepDurationProvider(): iterable
    {
        yield '50ms'  => [50_000];
        yield '120ms' => [120_000];
        yield '200ms' => [200_000];
        yield '300ms' => [300_000];
    }

    #[Group('slow')]
    public function testSlowCpuBoundComputation(): void
    {
        $calculator = new Calculator();
        $primeCount = 0;

        // Naive search for all prime numbers below 50,000: deliberately CPU-expensive.
        for ($n = 2; $n < 50_000; $n++) {
            if ($calculator->isPrime($n)) {
                $primeCount++;
            }
        }

        // There are exactly 5133 prime numbers below 50,000.
        self::assertSame(5133, $primeCount);
    }

    #[Group('slow')]
    public function testIterativeSleepAccumulatesTime(): void
    {
        $start = hrtime(true);

        for ($i = 0; $i < 10; $i++) {
            usleep(30_000); // 30ms x 10 = ~300ms
        }

        $elapsedMs = (hrtime(true) - $start) / 1_000_000;

        self::assertGreaterThanOrEqual(250.0, $elapsedMs);
    }

    /**
     * Deliberately long test: ~10 seconds of execution.
     */
    #[Group('slow')]
    public function testTenSecondExecution(): void
    {
        $start = hrtime(true);

        sleep(10);

        $elapsedSeconds = (hrtime(true) - $start) / 1_000_000_000;

        self::assertGreaterThanOrEqual(10.0, $elapsedSeconds);
        self::assertLessThan(12.0, $elapsedSeconds, 'Should not last much more than 10s.');
    }

    // ---------------------------------------------------------------------
    // Memory-hungry tests
    // ---------------------------------------------------------------------

    #[Group('memory')]
    public function testLargeArrayAllocation(): void
    {
        $before = memory_get_usage();

        // ~1 million integers: allocates several tens of MB.
        $data = range(1, 1_000_000);

        $after = memory_get_usage();

        self::assertCount(1_000_000, $data);
        self::assertGreaterThan($before, $after);
        self::assertSame(500_000_500_000, array_sum($data));

        unset($data); // free before the end of the test
    }

    #[Group('memory')]
    public function testLargeStringAllocation(): void
    {
        // 10 MB string.
        $size = 10 * 1024 * 1024;
        $blob = str_repeat('a', $size);

        self::assertSame($size, strlen($blob));
        self::assertSame($size, substr_count($blob, 'a'));

        unset($blob);
    }

    #[Group('memory')]
    #[DataProvider('collectionSizeProvider')]
    public function testMemoryHeavyCollectionPipeline(int $size, int $expectedSum): void
    {
        $collection = Collection::fromArray(range(1, $size))
            ->map(static fn (int $n): int => $n * 2)
            ->filter(static fn (int $n): bool => $n % 4 === 0);

        $sum = $collection->reduce(static fn (int $carry, int $n): int => $carry + $n, 0);

        self::assertSame($expectedSum, $sum);
    }

    /**
     * @return iterable<string, array{int, int}>
     */
    public static function collectionSizeProvider(): iterable
    {
        // map(*2) then filter(divisible by 4) => keeps the even n: 4,8,12,...
        // sum = 4 * (1+2+...+floor(size/2)) where k = floor(size/2)
        yield '10k elements'  => [10_000, 50_010_000];
        yield '50k elements'  => [50_000, 1_250_050_000];
        yield '100k elements' => [100_000, 5_000_100_000];
    }

    /**
     * Test consuming ~128 MB of RAM on its own.
     *
     * The default memory_limit (128M) is insufficient once PHPUnit is loaded, so
     * we raise it for the duration of the test then restore it.
     */
    #[Group('memory')]
    public function testAllocatesAround128Megabytes(): void
    {
        $previousLimit = ini_get('memory_limit');
        ini_set('memory_limit', '4096M');

        try {
            $bytes = 128 * 1024 * 1024; // 128 MB
            $before = memory_get_usage(true);

            // str_repeat allocates a contiguous block of the requested size.
            $blob = str_repeat("\x00", $bytes);

            $consumed = memory_get_usage(true) - $before;

            self::assertSame($bytes, strlen($blob));
            self::assertGreaterThanOrEqual(128 * 1024 * 1024, $consumed);
            self::assertLessThan(160 * 1024 * 1024, $consumed, 'The over-consumption must stay limited.');

            unset($blob);
        } finally {
            // The PHP allocator does not necessarily return the 128 MB to the OS
            // after the unset: lowering the limit below the current real usage
            // would trigger a warning. So we only restore it if it is safe.
            $restore = $previousLimit === false ? '128M' : $previousLimit;
            if (self::toBytes($restore) > memory_get_usage(true)) {
                ini_set('memory_limit', $restore);
            }
        }
    }

    private static function toBytes(string $limit): int
    {
        if ($limit === '-1') {
            return PHP_INT_MAX;
        }

        $value = (int) $limit;

        return match (strtolower(substr($limit, -1))) {
            'g' => $value * 1024 * 1024 * 1024,
            'm' => $value * 1024 * 1024,
            'k' => $value * 1024,
            default => $value,
        };
    }

    #[Group('memory')]
    public function testPeakMemoryStaysReasonable(): void
    {
        $buffers = [];
        for ($i = 0; $i < 20; $i++) {
            $buffers[] = str_repeat('x', 1024 * 1024); // 1 MB each => ~20 MB
        }

        self::assertCount(20, $buffers);
        self::assertLessThan(512 * 1024 * 1024, memory_get_peak_usage());

        unset($buffers);
    }
}
