<?php

declare(strict_types=1);

namespace PsrDiscovery;

use Closure;
use Psr\Cache\CacheItemPoolInterface;
use Psr\Clock\ClockInterface;
use Psr\Container\ContainerInterface;
use Psr\EventDispatcher\EventDispatcherInterface;
use Psr\Http\Client\ClientInterface;
use Psr\Http\Message\RequestFactoryInterface;
use Psr\Http\Message\ResponseFactoryInterface;
use Psr\Http\Message\ServerRequestFactoryInterface;
use Psr\Http\Message\StreamFactoryInterface;
use Psr\Http\Message\UploadedFileFactoryInterface;
use Psr\Http\Message\UriFactoryInterface;
use Psr\Log\LoggerInterface;
use Psr\SimpleCache\CacheInterface;

final class Discover
{
    private const string TESTING = 'PSR_DISCOVERY_TESTING';

    private static ?Discovery $discovery = null;

    public static function attach(?ContainerInterface $container): void
    {
        self::configure(static fn(Discovery $discovery): Discovery => $discovery->withContainer($container));
    }

    public static function cache(): CacheItemPoolInterface
    {
        return self::discovery()->get(CacheItemPoolInterface::class);
    }

    public static function clock(): ClockInterface
    {
        return self::discovery()->get(ClockInterface::class);
    }

    /**
     * @param Closure(Discovery): Discovery $configure
     */
    public static function configure(Closure $configure): void
    {
        self::$discovery = $configure(self::discovery());
    }

    public static function container(): ContainerInterface
    {
        return self::discovery()->get(ContainerInterface::class);
    }

    public static function detach(?ContainerInterface $container = null): void
    {
        self::configure(static fn(Discovery $discovery): Discovery => $discovery->withoutContainer($container));
    }

    public static function discovery(): Discovery
    {
        return self::$discovery ??= new Discovery()->withTesting(self::testingRequested());
    }

    public static function eventDispatcher(): EventDispatcherInterface
    {
        return self::discovery()->get(EventDispatcherInterface::class);
    }

    public static function explain(string $id): Explanation
    {
        return self::discovery()->explain($id);
    }

    public static function fake(string $id, object $instance): void
    {
        self::configure(static fn(Discovery $discovery): Discovery => $discovery->withBinding($id, $instance));
    }

    /**
     * @template T of object
     *
     * @param class-string<T> $id
     *
     * @return T|null
     */
    public static function find(string $id): ?object
    {
        return self::discovery()->find($id);
    }

    /**
     * @template T of object
     *
     * @param class-string<T> $id
     *
     * @return T
     */
    public static function get(string $id): object
    {
        return self::discovery()->get($id);
    }

    public static function has(string $id): bool
    {
        return self::discovery()->has($id);
    }

    public static function httpClient(): ClientInterface
    {
        return self::discovery()->get(ClientInterface::class);
    }

    public static function httpRequestFactory(): RequestFactoryInterface
    {
        return self::discovery()->get(RequestFactoryInterface::class);
    }

    public static function httpResponseFactory(): ResponseFactoryInterface
    {
        return self::discovery()->get(ResponseFactoryInterface::class);
    }

    public static function httpServerRequestFactory(): ServerRequestFactoryInterface
    {
        return self::discovery()->get(ServerRequestFactoryInterface::class);
    }

    public static function httpStreamFactory(): StreamFactoryInterface
    {
        return self::discovery()->get(StreamFactoryInterface::class);
    }

    public static function httpUploadedFileFactory(): UploadedFileFactoryInterface
    {
        return self::discovery()->get(UploadedFileFactoryInterface::class);
    }

    public static function httpUriFactory(): UriFactoryInterface
    {
        return self::discovery()->get(UriFactoryInterface::class);
    }

    public static function logger(): LoggerInterface
    {
        return self::discovery()->get(LoggerInterface::class);
    }

    /**
     * @template T of object
     *
     * @param class-string<T> $id
     *
     * @return T
     */
    public static function make(string $id): object
    {
        return self::discovery()->make($id);
    }

    public static function prefer(string ...$packages): void
    {
        self::configure(static fn(Discovery $discovery): Discovery => $discovery->withPreferred(...$packages));
    }

    public static function register(Provider ...$providers): void
    {
        self::configure(static fn(Discovery $discovery): Discovery => $discovery->withProvider(...$providers));
    }

    public static function reset(): void
    {
        self::$discovery = null;
    }

    public static function simpleCache(): CacheInterface
    {
        return self::discovery()->get(CacheInterface::class);
    }

    public static function testing(bool $testing = true): void
    {
        self::configure(static fn(Discovery $discovery): Discovery => $discovery->withTesting($testing));
    }

    private static function testingRequested(): bool
    {
        $value = $_SERVER[self::TESTING] ?? $_ENV[self::TESTING] ?? getenv(self::TESTING);

        return is_string($value) && in_array(strtolower(trim($value)), ['1', 'true', 'yes', 'on'], true);
    }
}
