<?php

declare(strict_types=1);

namespace App\Dashboard\Application\Message;

final readonly class RebuildDashboardProjection
{
    public function __construct(
        public \DateTimeImmutable $triggeredAt,
    ) {
    }
}
