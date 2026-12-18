<?php

declare(strict_types=1);

use GuzzleHttp\Client;
use Illuminate\Container\Container;
use Psr\Cache\CacheItemPoolInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Log\LoggerInterface;
use Psr\Log\NullLogger;
use Psr\SimpleCache\CacheInterface;
use PsrDiscovery\Bridge\Laravel\DiscoveryServiceProvider;
use PsrDiscovery\Discover;
use PsrDiscovery\Source;
use PsrDiscovery\Tests\Fixtures\LaravelTestCase;
use Symfony\Component\Cache\Adapter\Psr16Adapter;

uses(LaravelTestCase::class);

afterEach(function (): void {
    Discover::reset();
});

it('is registered by Laravel package discovery', function (): void {
    $manifest = json_decode((string) file_get_contents(dirname(__DIR__, 2) . '/composer.json'), true);

    expect($manifest['extra']['laravel']['providers'])->toBe([DiscoveryServiceProvider::class]);
});

it('gives libraries the logger and the cache store the application configured', function (): void {
    expect(Discover::logger())->toBe($this->app->make(LoggerInterface::class))
        ->and(Discover::explain(LoggerInterface::class)->source)->toBe(Source::Container)
        ->and(Discover::simpleCache())->toBe($this->app->make(CacheInterface::class));
});

it('gives the PSR-6 pool Laravel builds over its default store once symfony/cache is installed', function (): void {
    expect(Discover::cache())->toBeInstanceOf(Psr16Adapter::class)
        ->and(Discover::explain(CacheItemPoolInterface::class)->source)->toBe(Source::Container);
});

it('does not take a PSR-7 request from Laravel without the bridge that converts it', function (): void {
    expect($this->app->has(ServerRequestInterface::class))->toBeTrue()
        ->and(Discover::find(ServerRequestInterface::class))->toBeNull();
});

it('follows the application Octane swaps in for each request', function (): void {
    $logger = new NullLogger();
    $sandbox = clone $this->app;
    $sandbox->instance(LoggerInterface::class, $logger);
    Container::setInstance($sandbox);

    try {
        expect(Discover::logger())->toBe($logger);
    } finally {
        Container::setInstance($this->app);
    }

    expect(Discover::logger())->not->toBe($logger);
});

it('builds what Laravel does not bind from the built-in providers', function (): void {
    expect(Discover::httpClient())->toBeInstanceOf(Client::class)
        ->and(Discover::explain(Psr\Http\Client\ClientInterface::class)->source)->toBe(Source::Provider);
});
