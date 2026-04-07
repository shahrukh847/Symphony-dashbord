<?php

declare(strict_types=1);

namespace App\Dashboard\Domain\ReadModel;

final readonly class DashboardPage
{
    /**
     * @param list<DashboardEntry> $entries
     */
    public function __construct(
        public array $entries,
        public int $page,
        public int $pageSize,
        public int $totalRecords,
        public ?\DateTimeImmutable $refreshedAt,
        public ?int $buildDurationMs,
        public bool $stale,
        public ?float $queryDurationMs = null,
    ) {
    }

    public function totalPages(): int
    {
        return max(1, (int) ceil($this->totalRecords / max(1, $this->pageSize)));
    }

    public function withQueryDuration(float $durationMs): self
    {
        return new self(
            $this->entries,
            $this->page,
            $this->pageSize,
            $this->totalRecords,
            $this->refreshedAt,
            $this->buildDurationMs,
            $this->stale,
            $durationMs,
        );
    }
}
