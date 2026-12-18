<?php

declare(strict_types=1);

use Psr\Cache\CacheItemPoolInterface;
use Psr\Clock\ClockInterface;
use Psr\Log\LoggerInterface;
use Psr\Log\NullLogger;
use Psr\SimpleCache\CacheInterface;
use PsrDiscovery\Discover;
use PsrDiscovery\Source;
use Symfony\Component\Clock\MockClock as SymfonyMockClock;
use Symfony\Component\Filesystem\Filesystem;
use Tempest\Cache\Cache;
use Tempest\Clock\Clock;
use Tempest\Clock\MockClock;
use Tempest\Clock\PsrClock;
use Tempest\Container\GenericContainer;
use Tempest\Core\FrameworkKernel;

function bootTempest(): GenericContainer
{
    $root = sys_get_temp_dir() . '/psr-discovery-tempest-' . bin2hex(random_bytes(6));
    new Filesystem()->mkdir($root);
    file_put_contents($root . '/composer.json', '{}');
    file_put_contents($root . '/.env', '');
    symlink(dirname(__DIR__, 4) . '/vendor', $root . '/vendor');
    $GLOBALS['tempestRoots'][] = $root;

    FrameworkKernel::boot($root);

    $container = GenericContainer::instance();
    assert($container instanceof GenericContainer);

    return $container;
}

beforeEach(function (): void {
    putenv('ENVIRONMENT=testing');
});

afterEach(function (): void {
    new Filesystem()->remove($GLOBALS['tempestRoots'] ?? []);
    $GLOBALS['tempestRoots'] = [];
    GenericContainer::setInstance(null);
    putenv('ENVIRONMENT');
    putenv('CACHE_ENABLED');
    Discover::reset();
});

it('is discovered by Tempest, apart from the other bridges and the internals', function (): void {
    $manifest = json_decode((string) file_get_contents(dirname(__DIR__, 2) . '/composer.json'), true);

    expect($manifest['extra']['tempest'])->toBe([
        'can-discover' => true,
        'ignore' => ['src/Bridge/Laravel', 'src/Internal', 'src/PsrDiscoveryBundle.php'],
    ]);

    foreach ($manifest['extra']['tempest']['ignore'] as $path) {
        expect(file_exists(dirname(__DIR__, 2) . '/' . $path))->toBeTrue();
    }
});

it('gives the logger Tempest builds with an initializer', function (): void {
    $container = bootTempest();

    expect($container->has(LoggerInterface::class))->toBeFalse()
        ->and(Discover::logger())->toBe($container->get(LoggerInterface::class))
        ->and(Discover::explain(LoggerInterface::class)->source)->toBe(Source::Container);
});

it('gives the container itself', function (): void {
    $container = bootTempest();

    expect(Discover::container())->toBe($container);
});

it('gives the clock of the application as a PSR-20 clock', function (): void {
    $container = bootTempest();
    $container->singleton(Clock::class, new MockClock('2026-12-24 08:00:00'));

    expect(Discover::clock()->now()->format('Y-m-d H:i'))->toBe('2026-12-24 08:00');
});

it('gives the clock Tempest builds as a PSR-20 clock', function (): void {
    bootTempest();

    expect(Discover::clock())->toBeInstanceOf(PsrClock::class)
        ->and(Discover::explain(ClockInterface::class)->source)->toBe(Source::Container);
});

it('gives a PSR-20 clock the application binds before converting its own', function (): void {
    $container = bootTempest();
    $clock = new SymfonyMockClock();
    $container->singleton(ClockInterface::class, $clock);

    expect(Discover::clock())->toBe($clock);
});

it('gives the pool behind the default cache', function (): void {
    $container = bootTempest();
    $cache = $container->get(Cache::class);

    expect(Discover::cache())->toBe($cache->adapter)
        ->and(Discover::explain(CacheItemPoolInterface::class)->source)->toBe(Source::Container);
});

it('does not take the pool of a cache the application disabled', function (): void {
    putenv('CACHE_ENABLED=false');
    bootTempest();

    expect(Discover::explain(CacheItemPoolInterface::class)->source)->not->toBe(Source::Container);
});

it('does not claim what Tempest cannot build', function (): void {
    bootTempest();

    expect(Discover::find(CacheInterface::class))->toBeNull();
});

it('follows the container Tempest currently holds', function (): void {
    bootTempest();
    $logger = new NullLogger();
    $replacement = new GenericContainer();
    $replacement->singleton(LoggerInterface::class, $logger);
    GenericContainer::setInstance($replacement);

    expect(Discover::logger())->toBe($logger)
        ->and(Discover::container())->toBe($replacement)
        ->and(Discover::explain(CacheItemPoolInterface::class)->source)->not->toBe(Source::Container)
        ->and(Discover::explain(ClockInterface::class)->source)->not->toBe(Source::Container);
});
