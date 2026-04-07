<?php

declare(strict_types=1);

namespace App\Dashboard\Application\MessageHandler;

use App\Dashboard\Application\Message\RebuildDashboardProjection;
use App\Dashboard\Infrastructure\Projection\DashboardProjectionRefresher;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
final readonly class RebuildDashboardProjectionHandler
{
    public function __construct(
        private DashboardProjectionRefresher $refresher,
    ) {
    }

    public function __invoke(RebuildDashboardProjection $message): void
    {
        $this->refresher->refresh($message->triggeredAt);
    }
}
