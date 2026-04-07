<?php

declare(strict_types=1);

namespace App\Dashboard\Application\Event;

interface DomainEventBus
{
    public function dispatch(object $event): void;
}
