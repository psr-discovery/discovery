<?php

declare(strict_types=1);

namespace PsrDiscovery\Tests\Fixtures;

use Orchestra\Testbench\TestCase;
use Override;
use PsrDiscovery\Bridge\Laravel\DiscoveryServiceProvider;

abstract class LaravelTestCase extends TestCase
{
    #[Override]
    protected function getPackageProviders($app): array
    {
        return [DiscoveryServiceProvider::class];
    }
}
