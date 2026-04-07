<?php

declare(strict_types=1);

namespace App\Dashboard\Application\Command;

final readonly class SeedDashboardDatasetCommand
{
    public function __construct(
        public ?int $records = null,
        public bool $force = false,
    ) {
    }
}
