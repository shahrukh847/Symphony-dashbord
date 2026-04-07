<?php

declare(strict_types=1);

namespace App\Dashboard\Application\Query;

use App\Dashboard\Domain\ReadModel\DashboardPage;
use App\Dashboard\Domain\Repository\DashboardReadModel;
use App\Dashboard\Domain\Service\PerformanceTracker;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Contracts\Cache\CacheInterface;
use Symfony\Contracts\Cache\ItemInterface;

final readonly class GetDashboardTableHandler
{
    public function __construct(
        private DashboardReadModel $readModel,
        private PerformanceTracker $performanceTracker,
        #[Autowire(service: 'cache.app')]
        private CacheInterface $dashboardCache,
    ) {
    }

    public function __invoke(GetDashboardTableQuery $query): DashboardPage
    {
        $page = max(1, $query->page);
        $pageSize = max(1, min(250, $query->pageSize));
        $cacheKey = sprintf('dashboard_page_%d_%d', $page, $pageSize);

        $timed = $this->performanceTracker->track('dashboard.read_model', function () use ($cacheKey, $page, $pageSize) {
            return $this->dashboardCache->get($cacheKey, function (ItemInterface $item) use ($page, $pageSize) {
                $item->expiresAfter(60);

                return $this->readModel->fetchPage($page, $pageSize);
            });
        });

        return $timed['result']->withQueryDuration($timed['duration_ms']);
    }
}
