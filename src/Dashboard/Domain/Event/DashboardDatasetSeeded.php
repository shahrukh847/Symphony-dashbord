<?php

declare(strict_types=1);

namespace App\Dashboard\Domain\Event;

final readonly class DashboardDatasetSeeded
{
    public function __construct(
        public int $recordCount,
        public \DateTimeImmutable $seededAt,
    ) {
    }
}
