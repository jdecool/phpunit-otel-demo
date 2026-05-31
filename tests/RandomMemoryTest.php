<?php

declare(strict_types=1);

namespace App\Tests;

use PHPUnit\Framework\Attributes\CoversNothing;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\PreserveGlobalState;
use PHPUnit\Framework\Attributes\RunTestsInSeparateProcesses;
use PHPUnit\Framework\TestCase;

/**
 * 5 tests whose memory consumption is drawn randomly between 2 GB and 3.75 GB.
 *
 * Useful for observing the spread of memory usage in the OTel telemetry.
 * Grouped under "memory" so they can be excluded:
 *
 *   vendor/bin/phpunit --exclude-group memory
 *
 * Each test performs a real assertion: it verifies that the allocated block has
 * the randomly drawn size and that it actually increased the used memory.
 *
 * Each case runs in an ISOLATED PROCESS (#[RunTestsInSeparateProcesses]).
 * Without isolation, PHPUnit holds on to the blocks allocated by the previous
 * data-provider cases (they are only freed at the end of the class): the 5 blobs
 * of up to 3.75 GB accumulate and very quickly exceed the 4 GB memory_limit.
 * Isolation starts each case from fresh memory: a single blob of up to 3.75 GB
 * then fits under the 4 GB limit (~256 MB of headroom).
 */
#[CoversNothing]
#[Group('memory')]
#[Group('random')]
#[RunTestsInSeparateProcesses]
#[PreserveGlobalState(false)]
final class RandomMemoryTest extends TestCase
{
    #[Group('memory')]
    #[DataProvider('randomCaseProvider')]
    public function testRandomMemoryConsumption(int $index): void
    {
        $megabytes = random_int(2048, 3840);
        $bytes = $megabytes * 1024 * 1024;

        $previousLimit = ini_get('memory_limit');
        ini_set('memory_limit', '4096M');

        try {
            $before = memory_get_usage(true);

            // str_repeat allocates a contiguous block of the requested size.
            $blob = str_repeat("\x00", $bytes);

            $consumed = memory_get_usage(true) - $before;

            self::assertSame(
                $bytes,
                strlen($blob),
                sprintf('Test #%d should have allocated %d MB.', $index, $megabytes)
            );
            self::assertGreaterThanOrEqual(
                $bytes,
                $consumed,
                sprintf('Test #%d should have consumed at least %d MB.', $index, $megabytes)
            );

            unset($blob);
        } finally {
            // The PHP allocator does not necessarily return the memory to the OS
            // after the unset: lowering the limit below the current real usage
            // would trigger a warning. So we only restore it if it is safe.
            $restore = $previousLimit === false ? '128M' : $previousLimit;
            if (self::toBytes($restore) > memory_get_usage(true)) {
                ini_set('memory_limit', $restore);
            }
        }
    }

    /**
     * @return iterable<string, array{int}>
     */
    public static function randomCaseProvider(): iterable
    {
        for ($i = 1; $i <= 5; $i++) {
            yield "case #$i" => [$i];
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
}
