<?php

declare(strict_types=1);

namespace App\Tests\Dashboard\Application\Query;

use App\Dashboard\Application\Query\GetDashboardTableHandler;
use App\Dashboard\Application\Query\GetDashboardTableQuery;
use App\Dashboard\Domain\ReadModel\DashboardEntry;
use App\Dashboard\Domain\ReadModel\DashboardPage;
use App\Dashboard\Domain\Repository\DashboardReadModel;
use App\Dashboard\Domain\Service\PerformanceTracker;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Cache\Adapter\ArrayAdapter;
use Symfony\Contracts\Cache\CacheInterface;
use Symfony\Contracts\Cache\ItemInterface;

final class GetDashboardTableHandlerTest extends TestCase
{
    public function testItCachesDashboardPages(): void
    {
        $readModel = new SpyDashboardReadModel();
        $tracker = new FakePerformanceTracker();
        $cache = new ArrayCache();
        $handler = new GetDashboardTableHandler($readModel, $tracker, $cache);

        $first = $handler(new GetDashboardTableQuery(1, 25));
        $second = $handler(new GetDashboardTableQuery(1, 25));

        self::assertSame(1, $readModel->calls);
        self::assertSame(25, $first->pageSize);
        self::assertSame(25, $second->pageSize);
        self::assertSame(3.5, $second->queryDurationMs);
    }
}

final class SpyDashboardReadModel implements DashboardReadModel
{
    public int $calls = 0;

    public function fetchPage(int $page, int $pageSize): DashboardPage
    {
        ++$this->calls;

        return new DashboardPage(
            [new DashboardEntry(1, 'Main Store', 'India', 'Desktop', 200, 450, 28.5, 340, 334.6, new \DateTimeImmutable('2026-04-06 10:00:00'))],
            $page,
            $pageSize,
            120000,
            new \DateTimeImmutable('2026-04-06 10:00:00'),
            88,
            false,
        );
    }
}

final class FakePerformanceTracker implements PerformanceTracker
{
    public function track(string $name, callable $callback): array
    {
        return [
            'result' => $callback(),
            'duration_ms' => 3.5,
        ];
    }
}

final class ArrayCache implements CacheInterface
{
    private ArrayAdapter $adapter;

    public function __construct()
    {
        $this->adapter = new ArrayAdapter();
    }

    public function get(string $key, callable $callback, ?float $beta = null, ?array &$metadata = null): mixed
    {
        $item = $this->adapter->getItem($key);

        if ($item->isHit()) {
            return $item->get();
        }

        $value = $callback($item, false);
        $item->set($value);
        $this->adapter->save($item);

        return $value;
    }

    public function delete(string $key): bool
    {
        return $this->adapter->deleteItem($key);
    }
}
