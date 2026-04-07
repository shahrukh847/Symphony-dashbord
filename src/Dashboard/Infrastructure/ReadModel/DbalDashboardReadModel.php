<?php

declare(strict_types=1);

namespace App\Dashboard\Infrastructure\ReadModel;

use App\Dashboard\Domain\ReadModel\DashboardEntry;
use App\Dashboard\Domain\ReadModel\DashboardPage;
use App\Dashboard\Domain\Repository\DashboardReadModel;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\ParameterType;

final readonly class DbalDashboardReadModel implements DashboardReadModel
{
    public function __construct(
        private Connection $connection,
    ) {
    }

    public function fetchPage(int $page, int $pageSize): DashboardPage
    {
        $offset = ($page - 1) * $pageSize;

        $rows = $this->connection->fetchAllAssociative(
            'SELECT id, site_name, country, device_type, visitors, page_views, bounce_rate, session_duration_seconds, engagement_score, recorded_at
             FROM dashboard_entries
             ORDER BY recorded_at DESC, id DESC
             LIMIT :limit OFFSET :offset',
            ['limit' => $pageSize, 'offset' => $offset],
            ['limit' => ParameterType::INTEGER, 'offset' => ParameterType::INTEGER],
        );

        $state = $this->connection->fetchAssociative('SELECT total_records, refreshed_at, build_duration_ms, stale FROM dashboard_projection_state WHERE singleton_id = 1')
            ?: ['total_records' => 0, 'refreshed_at' => null, 'build_duration_ms' => null, 'stale' => 1];

        $entries = array_map(
            static fn (array $row): DashboardEntry => new DashboardEntry(
                (int) $row['id'],
                $row['site_name'],
                $row['country'],
                $row['device_type'],
                (int) $row['visitors'],
                (int) $row['page_views'],
                (float) $row['bounce_rate'],
                (int) $row['session_duration_seconds'],
                (float) $row['engagement_score'],
                new \DateTimeImmutable($row['recorded_at']),
            ),
            $rows,
        );

        return new DashboardPage(
            $entries,
            $page,
            $pageSize,
            (int) $state['total_records'],
            $state['refreshed_at'] ? new \DateTimeImmutable((string) $state['refreshed_at']) : null,
            $state['build_duration_ms'] !== null ? (int) $state['build_duration_ms'] : null,
            (bool) $state['stale'],
        );
    }
}
