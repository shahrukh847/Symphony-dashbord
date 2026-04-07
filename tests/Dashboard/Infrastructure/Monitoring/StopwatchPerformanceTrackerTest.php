<?php

declare(strict_types=1);

namespace App\Tests\Dashboard\Infrastructure\Monitoring;

use App\Dashboard\Infrastructure\Monitoring\StopwatchPerformanceTracker;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Stopwatch\Stopwatch;

final class StopwatchPerformanceTrackerTest extends TestCase
{
    public function testItMeasuresExecutionTime(): void
    {
        $tracker = new StopwatchPerformanceTracker(new Stopwatch(true));

        $timed = $tracker->track('dashboard.test', static function (): string {
            usleep(1000);

            return 'ok';
        });

        self::assertSame('ok', $timed['result']);
        self::assertGreaterThanOrEqual(1.0, $timed['duration_ms']);
    }
}
