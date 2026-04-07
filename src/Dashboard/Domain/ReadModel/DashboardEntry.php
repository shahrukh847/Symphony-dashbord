<?php

declare(strict_types=1);

namespace App\Dashboard\Domain\ReadModel;

final readonly class DashboardEntry
{
    public function __construct(
        public int $id,
        public string $siteName,
        public string $country,
        public string $deviceType,
        public int $visitors,
        public int $pageViews,
        public float $bounceRate,
        public int $sessionDurationSeconds,
        public float $engagementScore,
        public \DateTimeImmutable $recordedAt,
    ) {
    }
}
