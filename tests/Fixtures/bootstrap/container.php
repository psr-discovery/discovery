<?php

declare(strict_types=1);

use Psr\Log\LoggerInterface;
use Psr\Log\NullLogger;
use PsrDiscovery\Tests\Fixtures\HostContainer;

return new HostContainer([LoggerInterface::class => static fn(): NullLogger => new NullLogger()]);
