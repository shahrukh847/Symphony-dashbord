<?php

declare(strict_types=1);

namespace App\Dashboard\Domain\Service;

interface PerformanceTracker
{
    /**
     * @template T
     *
     * @param callable():T $callback
     *
     * @return array{result:mixed,duration_ms:float}
     */
    public function track(string $name, callable $callback): array;
}
