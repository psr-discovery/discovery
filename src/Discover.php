<?php

declare(strict_types=1);

namespace PsrDiscovery;

use Composer\InstalledVersions as Composer;
use Composer\Semver\VersionParser as Version;
use Override;
use PsrDiscovery\Collections\CandidatesCollection;
use PsrDiscovery\Contracts\DiscoverContract;
use PsrDiscovery\Entities\CandidateEntity;
use PsrDiscovery\Exceptions\SupportPackageNotFoundException;
use PsrDiscovery\Implementations\Implementation;
use Throwable;

use function is_object;

final class Discover implements DiscoverContract
{
    /**
     * @var string
     */
    private const PSR_CACHE = '\Psr\Cache\CacheItemPoolInterface';

    /**
     * @var string
     */
    private const PSR_CLOCK = '\Psr\Clock\ClockInterface';

    /**
     * @var string
     */
    private const PSR_CONTAINER = '\Psr\Container\ContainerInterface';

    /**
     * @var string
     */
    private const PSR_EVENT_DISPATCHER = '\Psr\EventDispatcher\EventDispatcherInterface';

    /**
     * @var string
     */
    private const PSR_HTTP_CLIENT = '\Psr\Http\Client\ClientInterface';

    /**
     * @var string
     */
    private const PSR_HTTP_REQUEST_FACTORY = '\Psr\Http\Message\RequestFactoryInterface';

    /**
     * @var string
     */
    private const PSR_HTTP_RESPONSE_FACTORY = '\Psr\Http\Message\ResponseFactoryInterface';

    /**
     * @var string
     */
    private const PSR_HTTP_SERVER_REQUEST_FACTORY = '\Psr\Http\Message\ServerRequestFactoryInterface';

    /**
     * @var string
     */
    private const PSR_HTTP_STREAM_FACTORY = '\Psr\Http\Message\StreamFactoryInterface';

    /**
     * @var string
     */
    private const PSR_HTTP_UPLOADED_FILE_FACTORY = '\Psr\Http\Message\UploadedFileFactoryInterface';

    /**
     * @var string
     */
    private const PSR_HTTP_URI_FACTORY = '\Psr\Http\Message\UriFactoryInterface';

    /**
     * @var string
     */
    private const PSR_LOG = '\Psr\Log\LoggerInterface';

    /**
     * @var string
     */
    private const PSR_SIMPLE_CACHE = '\Psr\SimpleCache\CacheInterface';

    /**
     * @var CandidatesCollection[]
     */
    private static array $candidates = [];

    /**
     * @var CandidateEntity[]
     */
    private static array $discovered = [];

    /**
     * @var CandidatesCollection[]
     */
    private static array $extendedCandidates = [];

    /**
     * @var object[]
     */
    private static array $singletons = [];

    /**
     * @var array<string, CandidateEntity>[]
     */
    private static array $snapshots = [];

    #[Override]
    public static function cache(bool $singleton = false): ?object
    {
        return self::implementation(self::PSR_CACHE, 'Psr6\Caches', 'PSR-6 Cache', 'psr-discovery/cache-implementations', $singleton);
    }

    #[Override]
    public static function caches(): array
    {
        return self::implementations(self::PSR_CACHE, 'Psr6\Caches', 'PSR-6 Cache', 'psr-discovery/cache-implementations');
    }

    #[Override]
    public static function clock(bool $singleton = false): ?object
    {
        return self::implementation(self::PSR_CLOCK, 'Psr20\Clocks', 'PSR-20 Clock', 'psr-discovery/clock-implementations', $singleton);
    }

    #[Override]
    public static function clocks(): array
    {
        return self::implementations(self::PSR_CLOCK, 'Psr20\Clocks', 'PSR-20 Clock', 'psr-discovery/clock-implementations');
    }

    #[Override]
    public static function container(bool $singleton = false): ?object
    {
        return self::implementation(self::PSR_CONTAINER, 'Psr11\Containers', 'PSR-11 Container', 'psr-discovery/container-implementations', $singleton);
    }

    #[Override]
    public static function containers(): array
    {
        return self::implementations(self::PSR_CONTAINER, 'Psr11\Containers', 'PSR-11 Container', 'psr-discovery/container-implementations');
    }

    #[Override]
    public static function eventDispatcher(bool $singleton = false): ?object
    {
        return self::implementation(self::PSR_EVENT_DISPATCHER, 'Psr14\EventDispatchers', 'PSR-14 Event Dispatcher', 'psr-discovery/event-dispatcher-implementations', $singleton);
    }

    #[Override]
    public static function eventDispatchers(): array
    {
        return self::implementations(self::PSR_EVENT_DISPATCHER, 'Psr14\EventDispatchers', 'PSR-14 Event Dispatcher', 'psr-discovery/event-dispatcher-implementations');
    }

    #[Override]
    public static function httpClient(bool $singleton = false): ?object
    {
        return self::implementation(self::PSR_HTTP_CLIENT, 'Psr18\Clients', 'PSR-18 HTTP Client', 'psr-discovery/http-client-implementations', $singleton);
    }

    #[Override]
    public static function httpClients(): array
    {
        return self::implementations(self::PSR_HTTP_CLIENT, 'Psr18\Clients', 'PSR-18 HTTP Client', 'psr-discovery/http-client-implementations');
    }

    #[Override]
    public static function httpRequestFactories(): array
    {
        return self::implementations(self::PSR_HTTP_REQUEST_FACTORY, 'Psr17\RequestFactories', 'PSR-17 HTTP Request Factory', 'psr-discovery/http-factory-implementations');
    }

    #[Override]
    public static function httpRequestFactory(bool $singleton = false): ?object
    {
        return self::implementation(self::PSR_HTTP_REQUEST_FACTORY, 'Psr17\RequestFactories', 'PSR-17 HTTP Request Factory', 'psr-discovery/http-factory-implementations', $singleton);
    }

    #[Override]
    public static function httpResponseFactories(): array
    {
        return self::implementations(self::PSR_HTTP_RESPONSE_FACTORY, 'Psr17\ResponseFactories', 'PSR-17 HTTP Response Factory', 'psr-discovery/http-factory-implementations');
    }

    #[Override]
    public static function httpResponseFactory(bool $singleton = false): ?object
    {
        return self::implementation(self::PSR_HTTP_RESPONSE_FACTORY, 'Psr17\ResponseFactories', 'PSR-17 HTTP Response Factory', 'psr-discovery/http-factory-implementations', $singleton);
    }

    #[Override]
    public static function httpServerRequestFactories(): array
    {
        return self::implementations(self::PSR_HTTP_SERVER_REQUEST_FACTORY, 'Psr17\ServerRequestFactories', 'PSR-17 HTTP Server Request Factory', 'psr-discovery/http-factory-implementations');
    }

    #[Override]
    public static function httpServerRequestFactory(bool $singleton = false): ?object
    {
        return self::implementation(self::PSR_HTTP_SERVER_REQUEST_FACTORY, 'Psr17\ServerRequestFactories', 'PSR-17 HTTP Server Request Factory', 'psr-discovery/http-factory-implementations', $singleton);
    }

    #[Override]
    public static function httpStreamFactories(): array
    {
        return self::implementations(self::PSR_HTTP_STREAM_FACTORY, 'Psr17\StreamFactories', 'PSR-17 HTTP Stream Factory', 'psr-discovery/http-factory-implementations');
    }

    #[Override]
    public static function httpStreamFactory(bool $singleton = false): ?object
    {
        return self::implementation(self::PSR_HTTP_STREAM_FACTORY, 'Psr17\StreamFactories', 'PSR-17 HTTP Stream Factory', 'psr-discovery/http-factory-implementations', $singleton);
    }

    #[Override]
    public static function httpUploadedFileFactories(): array
    {
        return self::implementations(self::PSR_HTTP_UPLOADED_FILE_FACTORY, 'Psr17\UploadedFileFactories', 'PSR-17 HTTP UploadedFile Factory', 'psr-discovery/http-factory-implementations');
    }

    #[Override]
    public static function httpUploadedFileFactory(bool $singleton = false): ?object
    {
        return self::implementation(self::PSR_HTTP_UPLOADED_FILE_FACTORY, 'Psr17\UploadedFileFactories', 'PSR-17 HTTP UploadedFile Factory', 'psr-discovery/http-factory-implementations', $singleton);
    }

    #[Override]
    public static function httpUriFactories(): array
    {
        return self::implementations(self::PSR_HTTP_URI_FACTORY, 'Psr17\UriFactories', 'PSR-17 HTTP Uri Factory', 'psr-discovery/http-factory-implementations');
    }

    #[Override]
    public static function httpUriFactory(bool $singleton = false): ?object
    {
        return self::implementation(self::PSR_HTTP_URI_FACTORY, 'Psr17\UriFactories', 'PSR-17 HTTP Uri Factory', 'psr-discovery/http-factory-implementations', $singleton);
    }

    #[Override]
    public static function log(bool $singleton = false): ?object
    {
        return self::implementation(self::PSR_LOG, 'Psr3\Logs', 'PSR-3 Logger', 'psr-discovery/log-implementations', $singleton);
    }

    #[Override]
    public static function logs(): array
    {
        return self::implementations(self::PSR_LOG, 'Psr3\Logs', 'PSR-3 Logger', 'psr-discovery/log-implementations');
    }

    #[Override]
    public static function simpleCache(bool $singleton = false): ?object
    {
        return self::implementation(self::PSR_SIMPLE_CACHE, 'Psr16\SimpleCaches', 'PSR-16 Simple Cache', 'psr-discovery/simple-cache-implementations', $singleton);
    }

    #[Override]
    public static function simpleCaches(): array
    {
        return self::implementations(self::PSR_SIMPLE_CACHE, 'Psr16\SimpleCaches', 'PSR-16 Simple Cache', 'psr-discovery/simple-cache-implementations');
    }

    /**
     * Discover an interface implementation from a list of well-known packages.
     *
     * @param string $interface The interface to discover.
     *
     * @return null|object The discovered implementation, or null if none could be found
     *
     * @psalm-suppress MixedInferredReturnType,MixedReturnStatement,MixedMethodCall
     */
    private static function discover(string $interface): ?object
    {
        self::forgetStale($interface);

        // If we've already discovered an implementation, return it.
        if (isset(self::$discovered[$interface])) {
            return self::$discovered[$interface]->build();
        }

        // Try to find a candidate that satisfies the version constraints.
        foreach (self::$candidates[$interface]->all() as $candidateEntity) {
            /** @var CandidateEntity $candidateEntity */
            try {
                if (Composer::satisfies(new Version(), $candidateEntity->getPackage(), $candidateEntity->getVersion())) {
                    $instance = $candidateEntity->build();
                    self::$discovered[$interface] = $candidateEntity;

                    return $instance;
                }
            } catch (Throwable) {
            }
        }

        return null;
    }

    /**
     * Discover all available interface implementations from a list of well-known packages.
     *
     * @param string $interface The interface to discover.
     *
     * @return CandidateEntity[] The discovered implementations, or null if none could be found
     *
     * @psalm-suppress MixedInferredReturnType,MixedReturnStatement,MixedMethodCall
     */
    private static function discoveries(string $interface): array
    {
        $discovered = [];

        // Try to find a candidate that satisfies the version constraints.
        foreach (self::$extendedCandidates[$interface]->all() as $candidateEntity) {
            try {
                /** @var CandidateEntity $candidateEntity */
                if (Composer::satisfies(new Version(), $candidateEntity->getPackage(), $candidateEntity->getVersion())) {
                    $discovered[] = $candidateEntity;
                }
            } catch (Throwable) {
            }
        }

        return $discovered;
    }

    private static function forgetStale(string $interface): void
    {
        $candidates = self::$candidates[$interface]->all();

        if (isset(self::$snapshots[$interface]) && $candidates === self::$snapshots[$interface]) {
            return;
        }

        self::$snapshots[$interface] = $candidates;
        unset(self::$discovered[$interface], self::$singletons[$interface]);
    }

    private static function implementation(string $interface, string $registry, string $psr, string $package, bool $singleton): ?object
    {
        $class = '\\' . __NAMESPACE__ . '\Implementations\\' . $registry;

        if (! is_a($class, Implementation::class, true)) {
            throw new SupportPackageNotFoundException($psr, $package);
        }

        $using = $class::using();

        if (is_object($using)) {
            return $using;
        }

        self::$candidates[$interface] ??= $class::candidates();

        if ($singleton) {
            return self::singleton($interface);
        }

        return self::discover($interface);
    }

    /**
     * @return CandidateEntity[]
     */
    private static function implementations(string $interface, string $registry, string $psr, string $package): array
    {
        $class = '\\' . __NAMESPACE__ . '\Implementations\\' . $registry;

        if (! is_a($class, Implementation::class, true)) {
            throw new SupportPackageNotFoundException($psr, $package);
        }

        self::$extendedCandidates[$interface] ??= $class::allCandidates();

        return self::discoveries($interface);
    }

    /**
     * Discover an interface implementation from a list of well-known packages, and cache the resulting instance.
     *
     * @param string $interface The interface to discover.
     *
     * @return null|object The discovered implementation, or null if none could be found
     *
     * @psalm-suppress MixedInferredReturnType,MixedReturnStatement,MixedMethodCall
     */
    private static function singleton(string $interface): ?object
    {
        self::forgetStale($interface);

        // If we've already discovered an implementation, return it.
        if (isset(self::$singletons[$interface])) {
            return self::$singletons[$interface];
        }

        $instance = self::discover($interface);

        if (null !== $instance) {
            self::$singletons[$interface] = $instance;
        }

        return $instance;
    }
}
