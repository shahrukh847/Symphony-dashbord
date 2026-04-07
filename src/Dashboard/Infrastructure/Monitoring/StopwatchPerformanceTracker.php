<?php

declare(strict_types=1);

namespace App\Dashboard\Infrastructure\Monitoring;

use App\Dashboard\Domain\Service\PerformanceTracker;
use Symfony\Component\Stopwatch\Stopwatch;

final readonly class StopwatchPerformanceTracker implements PerformanceTracker
{
    public function __construct(
        private Stopwatch $stopwatch,
    ) {
    }

    public function track(string $name, callable $callback): array
    {
        $this->stopwatch->start($name);
        $result = $callback();
        $event = $this->stopwatch->stop($name);

        return [
            'result' => $result,
            'duration_ms' => (float) $event->getDuration(),
        ];
    }
}
