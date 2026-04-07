<?php

declare(strict_types=1);

namespace App\Dashboard\Application\Command;

use App\Dashboard\Application\Event\DomainEventBus;
use App\Dashboard\Domain\Event\DashboardDatasetSeeded;
use App\Dashboard\Domain\Repository\SiteActivityWriteRepository;
use App\Dashboard\Infrastructure\Generation\SyntheticSiteActivityFactory;

final readonly class SeedDashboardDatasetHandler
{
    public function __construct(
        private SiteActivityWriteRepository $repository,
        private SyntheticSiteActivityFactory $factory,
        private DomainEventBus $eventBus,
        private int $defaultRecordCount,
    ) {
    }

    public function __invoke(SeedDashboardDatasetCommand $command): int
    {
        $targetCount = $command->records ?? $this->defaultRecordCount;
        $currentCount = $this->repository->count();

        if ($command->force && $currentCount > 0) {
            $this->repository->reset();
            $currentCount = 0;
        }

        if (!$command->force && $currentCount >= $targetCount) {
            return $currentCount;
        }

        $batch = [];
        $batchSize = 1000;

        for ($index = $currentCount + 1; $index <= $targetCount; ++$index) {
            $batch[] = $this->factory->create($index);

            if (count($batch) === $batchSize) {
                $this->repository->appendBatch($batch);
                $batch = [];
            }
        }

        if ($batch !== []) {
            $this->repository->appendBatch($batch);
        }

        $this->eventBus->dispatch(new DashboardDatasetSeeded($targetCount, new \DateTimeImmutable()));

        return $targetCount;
    }
}
