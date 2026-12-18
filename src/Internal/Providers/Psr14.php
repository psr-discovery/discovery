<?php

declare(strict_types=1);

namespace PsrDiscovery\Internal\Providers;

use Psr\EventDispatcher\EventDispatcherInterface;
use PsrDiscovery\Internal\Hint;

#[Hint(EventDispatcherInterface::class, package: 'symfony/event-dispatcher', constraint: '^4.3 || ^5.0 || ^6.0 || ^7.0 || ^8.0')]
#[Hint(EventDispatcherInterface::class, package: 'league/event', constraint: '^3.0')]
#[Hint(EventDispatcherInterface::class, package: 'yiisoft/event-dispatcher', constraint: '^1.0')]
#[Hint(EventDispatcherInterface::class, package: 'carlosas/simple-event-dispatcher', constraint: '^0.1.0 || ^0.2')]
#[Hint(EventDispatcherInterface::class, package: 'hyperf/event', constraint: '^3.0')]
#[Hint(EventDispatcherInterface::class, package: 'typo3/cms-core', constraint: '^11.0 || ^12.0 || ^13.0 || ^14.0')]
final class Psr14 {}
