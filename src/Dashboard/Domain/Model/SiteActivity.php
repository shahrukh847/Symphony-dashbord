<?php

declare(strict_types=1);

namespace App\Dashboard\Domain\Model;

final readonly class SiteActivity
{
    public function __construct(
        public string $eventId,
        public string $siteName,
        public string $country,
        public string $deviceType,
        public int $visitors,
        public int $pageViews,
        public float $bounceRate,
        public int $sessionDurationSeconds,
        public \DateTimeImmutable $recordedAt,
    ) {
    }

    public function engagementScore(): float
    {
        return round(($this->pageViews * 0.7) + ($this->visitors * 0.2) - ($this->bounceRate * 0.4), 2);
    }
}
