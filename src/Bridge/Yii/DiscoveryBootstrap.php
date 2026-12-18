<?php

declare(strict_types=1);

namespace PsrDiscovery\Bridge\Yii;

use Psr\Container\ContainerInterface;
use PsrDiscovery\Discover;

final class DiscoveryBootstrap
{
    public static function attach(ContainerInterface $container): void
    {
        Discover::attach($container);
    }
}
