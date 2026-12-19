<?php

declare(strict_types=1);

use Psr\Log\LoggerInterface;
use Psr\Log\NullLogger;
use PsrDiscovery\Discover;
use PsrDiscovery\Tests\Fixtures\HostContainer;

ob_start();

echo "Booting.\n";

Discover::attach(new HostContainer([LoggerInterface::class => static fn(): NullLogger => new NullLogger()]));

ob_start();

echo "Booted.\n";
