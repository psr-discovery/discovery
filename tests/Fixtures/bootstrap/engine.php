<?php

declare(strict_types=1);

use Psr\Log\LoggerInterface;
use Psr\Log\NullLogger;
use PsrDiscovery\Discovery;

return new Discovery()->withBinding(LoggerInterface::class, new NullLogger());
