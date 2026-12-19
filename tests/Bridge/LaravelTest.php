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

describe('psr-discovery:explain', function (): void {
    it('says what the application gets', function (): void {
        $code = Illuminate\Support\Facades\Artisan::call('psr-discovery:explain');
        $output = Illuminate\Support\Facades\Artisan::output();

        expect($code)->toBe(0)
            ->and($output)->toMatch('/^logger +Illuminate\\\\Log\\\\LogManager +the container$/m')
            ->and($output)->toMatch('/^httpClient +GuzzleHttp\\\\Client +guzzlehttp\/guzzle \d/m')
            ->and($output)->toMatch('/^eventDispatcher +not discovered: /m')
            ->and($output)->not->toContain('outside your application');
    });

    it('lists what was tried with -v', function (): void {
        Illuminate\Support\Facades\Artisan::call('psr-discovery:explain', ['name' => 'logger', '-v' => true]);

        expect(Illuminate\Support\Facades\Artisan::output())->toContain("\n    - container: selected\n");
    });

    it('fails when the one it was asked for is not discovered', function (): void {
        expect(Illuminate\Support\Facades\Artisan::call('psr-discovery:explain', ['name' => 'eventDispatcher']))->toBe(1)
            ->and(Illuminate\Support\Facades\Artisan::call('psr-discovery:explain', ['name' => LoggerInterface::class]))->toBe(0);
    });

    it('refuses a name it does not know', function (): void {
        expect(Illuminate\Support\Facades\Artisan::call('psr-discovery:explain', ['name' => 'mailer']))->toBe(2)
            ->and(Illuminate\Support\Facades\Artisan::output())->toContain('"mailer" is not a shortcut, an interface or a class.');
    });

    it('prints JSON', function (): void {
        Illuminate\Support\Facades\Artisan::call('psr-discovery:explain', ['name' => 'logger', '--json' => true]);

        expect(json_decode(Illuminate\Support\Facades\Artisan::output(), true, flags: JSON_THROW_ON_ERROR)[0])->toMatchArray([
            'shortcut' => 'logger',
            'class' => Illuminate\Log\LogManager::class,
            'origin' => 'the container',
        ]);
    });
});
