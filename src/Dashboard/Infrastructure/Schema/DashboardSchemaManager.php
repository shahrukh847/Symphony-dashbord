<?php

declare(strict_types=1);

namespace App\Dashboard\Infrastructure\Schema;

use Doctrine\DBAL\Connection;

final readonly class DashboardSchemaManager
{
    public function __construct(
        private Connection $connection,
    ) {
    }

    public function synchronize(): void
    {
        $schemaManager = $this->connection->createSchemaManager();
        $fromSchema = $schemaManager->introspectSchema();
        $toSchema = clone $fromSchema;

        if (!$toSchema->hasTable('site_activity_events')) {
            $table = $toSchema->createTable('site_activity_events');
            $table->addColumn('id', 'integer', ['autoincrement' => true]);
            $table->addColumn('event_id', 'string', ['length' => 64]);
            $table->addColumn('site_name', 'string', ['length' => 120]);
            $table->addColumn('country', 'string', ['length' => 80]);
            $table->addColumn('device_type', 'string', ['length' => 40]);
            $table->addColumn('visitors', 'integer');
            $table->addColumn('page_views', 'integer');
            $table->addColumn('bounce_rate', 'float');
            $table->addColumn('session_duration_seconds', 'integer');
            $table->addColumn('recorded_at', 'datetime_immutable');
            $table->setPrimaryKey(['id']);
            $table->addUniqueIndex(['event_id'], 'uniq_site_activity_event_id');
            $table->addIndex(['recorded_at'], 'idx_site_activity_recorded_at');
        }

        if (!$toSchema->hasTable('dashboard_entries')) {
            $table = $toSchema->createTable('dashboard_entries');
            $table->addColumn('id', 'integer', ['autoincrement' => true]);
            $table->addColumn('event_id', 'string', ['length' => 64]);
            $table->addColumn('site_name', 'string', ['length' => 120]);
            $table->addColumn('country', 'string', ['length' => 80]);
            $table->addColumn('device_type', 'string', ['length' => 40]);
            $table->addColumn('visitors', 'integer');
            $table->addColumn('page_views', 'integer');
            $table->addColumn('bounce_rate', 'float');
            $table->addColumn('session_duration_seconds', 'integer');
            $table->addColumn('engagement_score', 'float');
            $table->addColumn('recorded_at', 'datetime_immutable');
            $table->setPrimaryKey(['id']);
            $table->addUniqueIndex(['event_id'], 'uniq_dashboard_entry_event_id');
            $table->addIndex(['recorded_at', 'id'], 'idx_dashboard_entries_recorded_at');
            $table->addIndex(['country', 'device_type'], 'idx_dashboard_entries_country_device');
        }

        if (!$toSchema->hasTable('dashboard_projection_state')) {
            $table = $toSchema->createTable('dashboard_projection_state');
            $table->addColumn('singleton_id', 'integer');
            $table->addColumn('total_records', 'integer');
            $table->addColumn('refreshed_at', 'datetime_immutable', ['notnull' => false]);
            $table->addColumn('build_duration_ms', 'integer', ['notnull' => false]);
            $table->addColumn('stale', 'boolean', ['default' => true]);
            $table->setPrimaryKey(['singleton_id']);
        }

        $comparator = $schemaManager->createComparator();
        $schemaDiff = $comparator->compareSchemas($fromSchema, $toSchema);
        $platform = $this->connection->getDatabasePlatform();

        foreach ($platform->getAlterSchemaSQL($schemaDiff) as $sql) {
            $this->connection->executeStatement($sql);
        }

        if ((int) $this->connection->fetchOne('SELECT COUNT(*) FROM dashboard_projection_state') === 0) {
            $this->connection->insert('dashboard_projection_state', [
                'singleton_id' => 1,
                'total_records' => 0,
                'refreshed_at' => null,
                'build_duration_ms' => null,
                'stale' => 1,
            ]);
        }
    }
}
