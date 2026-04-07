<?php

declare(strict_types=1);

namespace App\Dashboard\Infrastructure\EventSubscriber;

use App\Dashboard\Application\Message\RebuildDashboardProjection;
use App\Dashboard\Domain\Event\DashboardDatasetSeeded;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\Messenger\MessageBusInterface;

final readonly class DashboardDatasetSeededSubscriber implements EventSubscriberInterface
{
    public function __construct(
        private MessageBusInterface $messageBus,
    ) {
    }

    public static function getSubscribedEvents(): array
    {
        return [
            DashboardDatasetSeeded::class => 'onDashboardDatasetSeeded',
        ];
    }

    public function onDashboardDatasetSeeded(DashboardDatasetSeeded $event): void
    {
        $this->messageBus->dispatch(new RebuildDashboardProjection($event->seededAt));
    }
}
