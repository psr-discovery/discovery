<?php

declare(strict_types=1);

use Psr\Log\LoggerInterface;
use Psr\Log\NullLogger;
use PsrDiscovery\Discover;
use PsrDiscovery\Tests\Fixtures\HostContainer;

$container = new HostContainer([LoggerInterface::class => static fn(): NullLogger => new NullLogger()]);

Discover::attach($container);

return $container;
