<?php

declare(strict_types=1);

namespace App\Dashboard\Infrastructure\Event;

use App\Dashboard\Application\Event\DomainEventBus;
use Symfony\Contracts\EventDispatcher\EventDispatcherInterface;

final readonly class SymfonyDomainEventBus implements DomainEventBus
{
    public function __construct(
        private EventDispatcherInterface $eventDispatcher,
    ) {
    }

    public function dispatch(object $event): void
    {
        $this->eventDispatcher->dispatch($event);
    }
}
