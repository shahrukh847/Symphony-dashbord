<?php

declare(strict_types=1);

namespace App\Dashboard\Infrastructure\Generation;

use App\Dashboard\Domain\Model\SiteActivity;

final class SyntheticSiteActivityFactory
{
    private const COUNTRIES = ['India', 'United States', 'Germany', 'Singapore', 'Canada', 'Brazil', 'Japan'];
    private const DEVICES = ['Desktop', 'Mobile', 'Tablet'];
    private const SITES = ['Main Store', 'Support Portal', 'Docs Hub', 'Partner Center', 'Learning Lab'];

    public function create(int $index): SiteActivity
    {
        $country = self::COUNTRIES[$index % count(self::COUNTRIES)];
        $device = self::DEVICES[$index % count(self::DEVICES)];
        $site = self::SITES[$index % count(self::SITES)];
        $visitors = 100 + ($index % 900);
        $pageViews = $visitors + (($index * 7) % 2400);
        $bounceRate = 18.5 + (($index % 37) * 1.1);
        $sessionDuration = 45 + (($index * 13) % 900);
        $recordedAt = new \DateTimeImmutable(sprintf('-%d minutes', $index % 60000));

        return new SiteActivity(
            sprintf('evt-%06d', $index),
            $site,
            $country,
            $device,
            $visitors,
            $pageViews,
            min(92.0, round($bounceRate, 2)),
            $sessionDuration,
            $recordedAt,
        );
    }
}
