<?php

declare(strict_types=1);

namespace App\Tests;

use PHPUnit\Framework\Attributes\CoversNothing;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;

/**
 * Tests simulating a genuine memory LEAK: unlike the other "memory" tests that
 * free their allocation with unset() at the end of the test, these deliberately
 * keep their blocks in a static accumulator. The memory is therefore never
 * returned and grows as the suite runs, from ~50 MB up to ~200 MB.
 *
 * Useful for observing, in the OTel telemetry, a memory consumption that keeps
 * climbing continuously (rather than in a sawtooth pattern). Grouped under
 * "memory" and "leak" so they can be excluded:
 *
 *   vendor/bin/phpunit --exclude-group leak
 *
 * Each test performs a real assertion: it verifies that the leaked block has the
 * expected size and that the cumulative memory actually increased.
 */
#[CoversNothing]
#[Group('memory')]
#[Group('leak')]
final class MemoryLeakTest extends TestCase
{
    /**
     * "Leaking" accumulator: static, so shared by the whole process and never
     * freed between tests. This is what materializes the leak.
     *
     * @var list<string>
     */
    private static array $leaked = [];

    /**
     * Each case adds 50 MB to the accumulator without ever freeing them.
     * Expected cumulative total: 50 MB, 100 MB, 150 MB then 200 MB.
     */
    #[Group('memory')]
    #[Group('leak')]
    #[DataProvider('leakStepProvider')]
    public function testMemoryLeakGrowsAcrossTests(int $chunkMegabytes, int $expectedTotalMegabytes): void
    {
        // The default memory_limit (128M) is not enough to reach 200 MB once
        // PHPUnit is loaded. We raise it — and never restore it, since by nature
        // leaked memory is not returned.
        ini_set('memory_limit', '4096M');

        $chunkBytes = $chunkMegabytes * 1024 * 1024;
        $before = memory_get_usage(true);

        // str_repeat allocates a contiguous block; we push it into the static
        // accumulator: no freeing, the reference outlives the test.
        self::$leaked[] = str_repeat("\x00", $chunkBytes);

        $consumed = memory_get_usage(true) - $before;

        self::assertGreaterThanOrEqual(
            $chunkBytes,
            $consumed,
            sprintf('This case should have leaked at least %d MB.', $chunkMegabytes)
        );

        $leakedBytes = array_sum(array_map(strlen(...), self::$leaked));

        self::assertSame(
            $expectedTotalMegabytes * 1024 * 1024,
            $leakedBytes,
            sprintf('The cumulative leaked memory should have reached %d MB.', $expectedTotalMegabytes)
        );

        // Safeguard: the leak stays within the announced range [50; 200] MB.
        self::assertGreaterThanOrEqual(50 * 1024 * 1024, $leakedBytes);
        self::assertLessThanOrEqual(200 * 1024 * 1024, $leakedBytes);
    }

    /**
     * @return iterable<string, array{int, int}>
     */
    public static function leakStepProvider(): iterable
    {
        // 50 MB chunk, expected cumulative total after this case.
        yield '+50 MB (total 50 MB)'   => [50, 50];
        yield '+50 MB (total 100 MB)'  => [50, 100];
        yield '+50 MB (total 150 MB)'  => [50, 150];
        yield '+50 MB (total 200 MB)'  => [50, 200];
    }
}
