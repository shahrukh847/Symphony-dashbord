<?php

declare(strict_types=1);

namespace App\Dashboard\Infrastructure\Projection;

use Doctrine\DBAL\Connection;
use Symfony\Component\Stopwatch\Stopwatch;

final readonly class DashboardProjectionRefresher
{
    public function __construct(
        private Connection $connection,
        private Stopwatch $stopwatch,
    ) {
    }

    public function refresh(\DateTimeImmutable $triggeredAt): void
    {
        $this->stopwatch->start('dashboard.projection.refresh');

        $this->connection->transactional(function (Connection $connection) use ($triggeredAt): void {
            $connection->executeStatement('DELETE FROM dashboard_entries');
            $connection->executeStatement(
                'INSERT INTO dashboard_entries (event_id, site_name, country, device_type, visitors, page_views, bounce_rate, session_duration_seconds, engagement_score, recorded_at)
                 SELECT event_id, site_name, country, device_type, visitors, page_views, bounce_rate, session_duration_seconds,
                        ROUND((page_views * 0.7) + (visitors * 0.2) - (bounce_rate * 0.4), 2),
                        recorded_at
                 FROM site_activity_events'
            );

            $total = (int) $connection->fetchOne('SELECT COUNT(*) FROM dashboard_entries');
            $connection->executeStatement('DELETE FROM dashboard_projection_state');
            $connection->insert('dashboard_projection_state', [
                'singleton_id' => 1,
                'total_records' => $total,
                'refreshed_at' => $triggeredAt->format('Y-m-d H:i:s'),
                'build_duration_ms' => 0,
                'stale' => 0,
            ]);
        });

        $durationMs = $this->stopwatch->stop('dashboard.projection.refresh')->getDuration();
        $this->connection->update('dashboard_projection_state', ['build_duration_ms' => $durationMs], ['singleton_id' => 1]);
    }
}
