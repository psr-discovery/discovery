<?php

declare(strict_types=1);

namespace PsrDiscovery\Internal\Providers;

use Psr\Container\ContainerInterface;
use PsrDiscovery\Internal\Hint;

#[Hint(ContainerInterface::class, package: 'laravel/framework', constraint: '^12.0 || ^13.0')]
#[Hint(ContainerInterface::class, package: 'illuminate/container', constraint: '^12.0 || ^13.0')]
#[Hint(ContainerInterface::class, package: 'symfony/symfony', constraint: '^3.3 || ^4.0 || ^5.0 || ^6.0 || ^7.0 || ^8.0')]
#[Hint(ContainerInterface::class, package: 'symfony/dependency-injection', constraint: '^3.3 || ^4.0 || ^5.0 || ^6.0 || ^7.0 || ^8.0')]
#[Hint(ContainerInterface::class, package: 'league/container', constraint: '^3.0 || ^4.0 || ^5.0')]
#[Hint(ContainerInterface::class, package: 'laminas/laminas-servicemanager', constraint: '^3.3 || ^4.0')]
#[Hint(ContainerInterface::class, package: 'php-di/php-di', constraint: '^6.0 || ^7.0')]
#[Hint(ContainerInterface::class, package: 'yiisoft/di', constraint: '^1.0')]
#[Hint(ContainerInterface::class, package: 'silverstripe/framework', constraint: '^4.0 || ^5.0 || ^6.0')]
#[Hint(ContainerInterface::class, package: 'aura/di', constraint: '^4.0 || ^5.0')]
#[Hint(ContainerInterface::class, package: 'joomla/di', constraint: '^3.0 || ^4.0')]
#[Hint(ContainerInterface::class, package: 'spiral/core', constraint: '^3.0')]
#[Hint(ContainerInterface::class, package: 'internal/container', constraint: '^1.0')]
#[Hint(ContainerInterface::class, package: 'topthink/think-container', constraint: '^2.0 || ^3.0')]
#[Hint(ContainerInterface::class, package: 'contributte/psr11-container-interface', constraint: '^0.4 || ^0.5 || ^0.6 || ^0.7')]
#[Hint(ContainerInterface::class, package: 'firehed/container', constraint: '^1.0')]
#[Hint(ContainerInterface::class, package: 'tempest/framework', constraint: '^3.4')]
#[Hint(ContainerInterface::class, package: 'tempest/container', constraint: '^3.4')]
#[Hint(ContainerInterface::class, package: 'pimple/pimple', constraint: '^3.2')]
#[Hint(ContainerInterface::class, package: 'sanmai/di-container', constraint: '^0.1 || ^0.2')]
#[Hint(ContainerInterface::class, package: 'laminas/laminas-di', constraint: '^3.10')]
#[Hint(ContainerInterface::class, package: 'hyperf/di', constraint: '^3.0')]
final class Psr11 {}
