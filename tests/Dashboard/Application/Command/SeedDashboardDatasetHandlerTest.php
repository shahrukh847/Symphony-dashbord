<?php

declare(strict_types=1);

namespace App\Tests\Dashboard\Application\Command;

use App\Dashboard\Application\Command\SeedDashboardDatasetCommand;
use App\Dashboard\Application\Command\SeedDashboardDatasetHandler;
use App\Dashboard\Application\Event\DomainEventBus;
use App\Dashboard\Domain\Event\DashboardDatasetSeeded;
use App\Dashboard\Domain\Model\SiteActivity;
use App\Dashboard\Domain\Repository\SiteActivityWriteRepository;
use App\Dashboard\Infrastructure\Generation\SyntheticSiteActivityFactory;
use PHPUnit\Framework\TestCase;

final class SeedDashboardDatasetHandlerTest extends TestCase
{
    public function testItSeedsRecordsAndDispatchesAnEvent(): void
    {
        $repository = new InMemorySiteActivityWriteRepository();
        $eventBus = new CollectingDomainEventBus();
        $handler = new SeedDashboardDatasetHandler($repository, new SyntheticSiteActivityFactory(), $eventBus, 120000);

        $seeded = $handler(new SeedDashboardDatasetCommand(1500, false));

        self::assertSame(1500, $seeded);
        self::assertCount(1500, $repository->stored);
        self::assertCount(1, $eventBus->events);
        self::assertInstanceOf(DashboardDatasetSeeded::class, $eventBus->events[0]);
    }

    public function testItSkipsSeedingWhenEnoughRowsAlreadyExist(): void
    {
        $repository = new InMemorySiteActivityWriteRepository(120000);
        $eventBus = new CollectingDomainEventBus();
        $handler = new SeedDashboardDatasetHandler($repository, new SyntheticSiteActivityFactory(), $eventBus, 120000);

        $seeded = $handler(new SeedDashboardDatasetCommand(null, false));

        self::assertSame(120000, $seeded);
        self::assertCount(0, $repository->stored);
        self::assertCount(0, $eventBus->events);
    }

    public function testItCanResumeFromPartiallySeededData(): void
    {
        $repository = new InMemorySiteActivityWriteRepository(1000);
        $eventBus = new CollectingDomainEventBus();
        $handler = new SeedDashboardDatasetHandler($repository, new SyntheticSiteActivityFactory(), $eventBus, 120000);

        $seeded = $handler(new SeedDashboardDatasetCommand(1500, false));

        self::assertSame(1500, $seeded);
        self::assertCount(500, $repository->stored);
        self::assertSame('evt-001001', $repository->stored[0]->eventId);
    }
}

final class InMemorySiteActivityWriteRepository implements SiteActivityWriteRepository
{
    /** @var list<SiteActivity> */
    public array $stored = [];

    public function __construct(private int $existingCount = 0)
    {
    }

    public function appendBatch(array $activities): void
    {
        array_push($this->stored, ...$activities);
    }

    public function count(): int
    {
        return $this->existingCount + count($this->stored);
    }

    public function reset(): void
    {
        $this->existingCount = 0;
        $this->stored = [];
    }
}

final class CollectingDomainEventBus implements DomainEventBus
{
    public array $events = [];

    public function dispatch(object $event): void
    {
        $this->events[] = $event;
    }
}
