<?php

declare(strict_types=1);

namespace App\Dashboard\Infrastructure\Persistence;

use App\Dashboard\Domain\Repository\SiteActivityWriteRepository;
use Doctrine\DBAL\Connection;

final readonly class DbalSiteActivityWriteRepository implements SiteActivityWriteRepository
{
    public function __construct(
        private Connection $connection,
    ) {
    }

    public function appendBatch(array $activities): void
    {
        if ($activities === []) {
            return;
        }

        $placeholders = [];
        $params = [];

        foreach ($activities as $activity) {
            $placeholders[] = '(?, ?, ?, ?, ?, ?, ?, ?, ?)';
            $params[] = $activity->eventId;
            $params[] = $activity->siteName;
            $params[] = $activity->country;
            $params[] = $activity->deviceType;
            $params[] = $activity->visitors;
            $params[] = $activity->pageViews;
            $params[] = $activity->bounceRate;
            $params[] = $activity->sessionDurationSeconds;
            $params[] = $activity->recordedAt->format('Y-m-d H:i:s');
        }

        $sql = sprintf(
            'INSERT INTO site_activity_events (event_id, site_name, country, device_type, visitors, page_views, bounce_rate, session_duration_seconds, recorded_at) VALUES %s',
            implode(', ', $placeholders),
        );

        $this->connection->executeStatement($sql, $params);
    }

    public function count(): int
    {
        return (int) $this->connection->fetchOne('SELECT COUNT(*) FROM site_activity_events');
    }

    public function reset(): void
    {
        $this->connection->executeStatement('DELETE FROM site_activity_events');
    }
}
