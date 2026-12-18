<?php

declare(strict_types=1);

namespace PsrDiscovery\Internal\Providers;

use Psr\Log\LoggerInterface;
use PsrDiscovery\Internal\Builds;
use PsrDiscovery\Internal\Hint;

#[Hint(LoggerInterface::class, package: 'yiisoft/log', constraint: '^1.0 || ^2.0')]
#[Hint(LoggerInterface::class, package: 'graylog2/gelf-php', constraint: '^1.2 || ^2.0')]
#[Hint(LoggerInterface::class, package: 'monolog/monolog', constraint: '^1.11 || ^2.0 || ^3.0')]
#[Hint(LoggerInterface::class, package: 'google/cloud-logging', constraint: '^1.22 || ^2.0')]
#[Hint(LoggerInterface::class, package: 'neos/flow-log', constraint: '^7.0 || ^8.0 || ^9.0')]
#[Hint(LoggerInterface::class, package: 'symfony/http-kernel', constraint: '^3.4 || ^4.0 || ^5.0 || ^6.0 || ^7.0 || ^8.0')]
#[Hint(LoggerInterface::class, package: 'symfony/console', constraint: '^3.4 || ^4.0 || ^5.0 || ^6.0 || ^7.0 || ^8.0')]
#[Hint(LoggerInterface::class, package: 'illuminate/log', constraint: '^12.0 || ^13.0')]
#[Hint(LoggerInterface::class, package: 'cakephp/log', constraint: '^4.0 || ^5.0')]
#[Hint(LoggerInterface::class, package: 'tempest/log', constraint: '^1.0 || ^2.0 || ^3.0')]
#[Hint(LoggerInterface::class, package: 'tempest/framework', constraint: '^1.0 || ^2.0 || ^3.0')]
#[Hint(LoggerInterface::class, package: 'drupal/core', constraint: '^11.0 || ^12.0')]
#[Hint(LoggerInterface::class, package: 'codeigniter4/framework', constraint: '^4.0')]
#[Hint(LoggerInterface::class, package: 'typo3/cms-core', constraint: '^11.0 || ^12.0 || ^13.0 || ^14.0')]
#[Hint(LoggerInterface::class, package: 'topthink/framework', constraint: '^6.0 || ^8.0')]
#[Hint(LoggerInterface::class, package: 'consolidation/log', constraint: '^1.0 || ^2.0 || ^3.0')]
#[Hint(LoggerInterface::class, package: 'rollbar/rollbar', constraint: '^3.0 || ^4.0')]
#[Hint(LoggerInterface::class, package: 'tracy/tracy', constraint: '^2.6')]
final class Psr3
{
    #[Builds(LoggerInterface::class, package: 'colinodell/psr-testlogger', constraint: '^1.0', testing: true)]
    public static function colinodell(): LoggerInterface
    {
        return new \ColinODell\PsrTestLogger\TestLogger();
    }

    #[Builds(LoggerInterface::class, package: 'metasyntactical/inmemory-logger', constraint: '^2.0', testing: true)]
    public static function inMemory(): LoggerInterface
    {
        return new \MetaSyntactical\Log\InMemoryLogger\InMemoryLogger();
    }

    #[Builds(LoggerInterface::class, package: 'fig/log-test', constraint: '^1.0', testing: true)]
    public static function figTest(): LoggerInterface
    {
        return new \Psr\Log\Test\TestLogger();
    }

    #[Builds(LoggerInterface::class, package: 'apix/log', constraint: '^1.0')]
    public static function apix(): LoggerInterface
    {
        return new \Apix\Log\Logger();
    }
}
