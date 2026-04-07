<?php

declare(strict_types=1);

namespace App\Dashboard\Domain\Repository;

use App\Dashboard\Domain\ReadModel\DashboardPage;

interface DashboardReadModel
{
    public function fetchPage(int $page, int $pageSize): DashboardPage;
}
