<?php

declare(strict_types=1);

namespace PsrDiscovery\Bridge\Tempest;

use Psr\Cache\CacheItemPoolInterface;
use Psr\Clock\ClockInterface;
use Psr\Container\ContainerInterface;
use PsrDiscovery\Discover;
use PsrDiscovery\Host;
use PsrDiscovery\Internal\Registry;
use Tempest\Cache\Cache;
use Tempest\Cache\GenericCache;
use Tempest\Clock\Clock;
use Tempest\Container\DynamicInitializer;
use Tempest\Container\GenericContainer;
use Tempest\Core\KernelEvent;
use Tempest\EventBus\EventHandler;
use Tempest\Reflection\ClassReflector;

final readonly class DiscoveryHandler
{
    #[EventHandler(KernelEvent::BOOTED)]
    public function attach(): void
    {
        $host = Host::of(static fn(): ContainerInterface => GenericContainer::instance() ?? new GenericContainer());

        foreach (array_keys(Registry::BUILDS + Registry::HINTS) as $id) {
            $host = $host->withCondition($id, static fn(ContainerInterface $container): bool => self::resolves($container, $id));
        }

        Discover::attach(
            $host
                ->with(ClockInterface::class, static fn(ContainerInterface $container): mixed => self::resolves($container, ClockInterface::class) ? $container->get(ClockInterface::class) : self::psrClock($container->get(Clock::class)))
                ->withCondition(ClockInterface::class, static fn(ContainerInterface $container): bool => self::resolves($container, ClockInterface::class) || self::resolves($container, Clock::class))
                ->with(CacheItemPoolInterface::class, static fn(ContainerInterface $container): mixed => self::resolves($container, CacheItemPoolInterface::class) ? $container->get(CacheItemPoolInterface::class) : self::cache($container)?->adapter)
                ->withCondition(CacheItemPoolInterface::class, static fn(ContainerInterface $container): bool => self::resolves($container, CacheItemPoolInterface::class) || self::cache($container)?->enabled === true),
        );
    }

    private static function resolves(ContainerInterface $container, string $id): bool
    {
        if (!$container instanceof GenericContainer || $container->has($id) || !interface_exists($id) && !class_exists($id)) {
            return $container->has($id);
        }

        if (isset($container->getInitializers()[$id])) {
            return true;
        }

        $class = new ClassReflector($id);

        return array_any($container->getDynamicInitializers(), static fn(mixed $initializer): bool => self::initializes($container, $initializer, $class));
    }

    /**
     * @param ClassReflector<object> $class
     */
    private static function initializes(GenericContainer $container, mixed $initializer, ClassReflector $class): bool
    {
        $dynamic = is_string($initializer) && class_exists($initializer) ? $container->get($initializer) : null;

        return $dynamic instanceof DynamicInitializer && $dynamic->canInitialize($class, null);
    }

    private static function psrClock(mixed $clock): ?ClockInterface
    {
        return $clock instanceof Clock ? $clock->toPsrClock() : null;
    }

    private static function cache(ContainerInterface $container): ?GenericCache
    {
        $cache = self::resolves($container, Cache::class) ? $container->get(Cache::class) : null;

        return $cache instanceof GenericCache ? $cache : null;
    }
}
