<?php

declare(strict_types=1);

namespace App\Dashboard\Application\Query;

final readonly class GetDashboardTableQuery
{
    public function __construct(
        public int $page = 1,
        public int $pageSize = 50,
    ) {
    }
}
