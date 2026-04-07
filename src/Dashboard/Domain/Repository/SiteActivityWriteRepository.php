<?php

declare(strict_types=1);

namespace App\Dashboard\Domain\Repository;

interface SiteActivityWriteRepository
{
    /**
     * @param list<\App\Dashboard\Domain\Model\SiteActivity> $activities
     */
    public function appendBatch(array $activities): void;

    public function count(): int;

    public function reset(): void;
}
