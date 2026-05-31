<?php

declare(strict_types=1);

namespace App\Tests;

use PHPUnit\Framework\Attributes\CoversNothing;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;

/**
 * 5 tests whose duration is drawn randomly between 1 and 10 seconds.
 *
 * Useful for observing the spread of durations in the OTel telemetry.
 * Grouped under "slow" so they can be excluded:
 *
 *   vendor/bin/phpunit --exclude-group slow
 *
 * Each test performs a real assertion: it verifies that the sleep actually
 * lasted at least the randomly drawn duration.
 */
#[CoversNothing]
#[Group('slow')]
#[Group('random')]
final class RandomDurationTest extends TestCase
{
    #[Group('slow')]
    #[DataProvider('randomCaseProvider')]
    public function testRandomDuration(int $index): void
    {
        $targetSeconds = random_int(1, 10);

        $start = hrtime(true);
        sleep($targetSeconds);
        $elapsedSeconds = (hrtime(true) - $start) / 1_000_000_000;

        self::assertGreaterThanOrEqual(
            (float) $targetSeconds,
            $elapsedSeconds,
            sprintf('Test #%d should have lasted at least %ds.', $index, $targetSeconds)
        );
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
}
