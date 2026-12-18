<?php

declare(strict_types=1);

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
use PsrDiscovery\Discover;
use PsrDiscovery\Discovery;
use PsrDiscovery\Exceptions\NotDiscovered;
use PsrDiscovery\Provider;
use PsrDiscovery\Source;
use PsrDiscovery\Tests\Fixtures\EnglishGreeter;
use PsrDiscovery\Tests\Fixtures\FakeGreeter;
use PsrDiscovery\Tests\Fixtures\FrenchGreeter;
use PsrDiscovery\Tests\Fixtures\Greeter;
use PsrDiscovery\Tests\Fixtures\HostContainer;
use PsrDiscovery\Tests\Fixtures\Packages;

function greeters(): array
{
    return [
        new Provider('fixture/english', '^1.0', [Greeter::class => static fn(): EnglishGreeter => new EnglishGreeter()]),
        new Provider('fixture/french', '^1.0', [Greeter::class => static fn(): FrenchGreeter => new FrenchGreeter()]),
        new Provider('fixture/fake', '^1.0', [Greeter::class => static fn(): FakeGreeter => new FakeGreeter()], testing: true),
    ];
}

function clearTestingVariable(): void
{
    putenv('PSR_DISCOVERY_TESTING');
    unset($_SERVER['PSR_DISCOVERY_TESTING'], $_ENV['PSR_DISCOVERY_TESTING']);
}

beforeEach(function (): void {
    clearTestingVariable();
    Discover::reset();
});

afterEach(function (): void {
    clearTestingVariable();
    Discover::reset();
    Packages::restore();
});

it('creates one engine on first use and keeps it until reset', function (): void {
    $discovery = Discover::discovery();

    expect(Discover::discovery())->toBe($discovery);

    Discover::reset();

    expect(Discover::discovery())->not->toBe($discovery);
});

it('replaces the engine with what configure returns', function (): void {
    $replacement = new Discovery();
    Discover::configure(static fn(Discovery $discovery): Discovery => $replacement);

    expect(Discover::discovery())->toBe($replacement);
});

it('resolves through the engine', function (): void {
    Packages::install(['fixture/english' => '1.0.0', 'fixture/french' => '1.0.0']);
    Discover::register(...greeters());

    expect(Discover::get(Greeter::class))->toBeInstanceOf(EnglishGreeter::class)
        ->and(Discover::get(Greeter::class))->toBe(Discover::find(Greeter::class))
        ->and(Discover::make(Greeter::class))->not->toBe(Discover::get(Greeter::class))
        ->and(Discover::has(Greeter::class))->toBeTrue()
        ->and(Discover::explain(Greeter::class)->package)->toBe('fixture/english');
});

it('throws NotDiscovered from get() and make() and returns null from find()', function (): void {
    expect(fn() => Discover::get(Greeter::class))->toThrow(NotDiscovered::class)
        ->and(fn() => Discover::make(Greeter::class))->toThrow(NotDiscovered::class)
        ->and(Discover::find(Greeter::class))->toBeNull()
        ->and(Discover::has(Greeter::class))->toBeFalse();
});

it('prefers packages and registers providers ahead of the others', function (): void {
    Packages::install(['fixture/english' => '1.0.0', 'fixture/french' => '1.0.0']);
    Discover::register(...greeters());
    Discover::prefer('fixture/french');

    expect(Discover::get(Greeter::class))->toBeInstanceOf(FrenchGreeter::class);
});

it('binds a fake that wins over everything else', function (): void {
    Packages::install(['fixture/english' => '1.0.0']);
    $fake = new FakeGreeter();
    Discover::register(...greeters());
    Discover::fake(Greeter::class, $fake);

    expect(Discover::get(Greeter::class))->toBe($fake)
        ->and(Discover::explain(Greeter::class)->source)->toBe(Source::Binding);
});

it('switches testing providers on and off', function (): void {
    Packages::install(['fixture/english' => '1.0.0', 'fixture/fake' => '1.0.0']);
    Discover::register(...greeters());

    expect(Discover::get(Greeter::class))->toBeInstanceOf(EnglishGreeter::class);

    Discover::testing();

    expect(Discover::get(Greeter::class))->toBeInstanceOf(FakeGreeter::class);

    Discover::testing(false);

    expect(Discover::get(Greeter::class))->toBeInstanceOf(EnglishGreeter::class);
});

it('switches testing on from the environment', function (string $value, bool $testing): void {
    Packages::install(['fixture/english' => '1.0.0', 'fixture/fake' => '1.0.0']);
    putenv("PSR_DISCOVERY_TESTING={$value}");
    Discover::register(...greeters());

    expect(Discover::get(Greeter::class))->toBeInstanceOf($testing ? FakeGreeter::class : EnglishGreeter::class);
})->with([
    'one' => ['1', true],
    'true' => ['true', true],
    'yes' => ['yes', true],
    'zero' => ['0', false],
    'false' => ['false', false],
    'not a boolean' => ['sometimes', false],
]);

it('reads the testing switch from \$_SERVER and \$_ENV, where dotenv loaders put it', function (string $variable): void {
    Packages::install(['fixture/english' => '1.0.0', 'fixture/fake' => '1.0.0']);
    $GLOBALS[$variable]['PSR_DISCOVERY_TESTING'] = '1';
    Discover::register(...greeters());

    expect(Discover::get(Greeter::class))->toBeInstanceOf(FakeGreeter::class);
})->with(['_SERVER', '_ENV']);

it('attaches and detaches the host container', function (): void {
    Packages::install(['fixture/english' => '1.0.0']);
    Discover::register(...greeters());
    Discover::attach(new HostContainer([Greeter::class => static fn(): FrenchGreeter => new FrenchGreeter()]));

    expect(Discover::get(Greeter::class))->toBeInstanceOf(FrenchGreeter::class);

    Discover::attach(null);

    expect(Discover::get(Greeter::class))->toBeInstanceOf(EnglishGreeter::class);
});

it('detaches the host container only when it is still the one attached', function (): void {
    Packages::install(['fixture/english' => '1.0.0']);
    Discover::register(...greeters());
    $first = new HostContainer([Greeter::class => static fn(): FrenchGreeter => new FrenchGreeter()]);
    $second = new HostContainer([Greeter::class => static fn(): FakeGreeter => new FakeGreeter()]);
    Discover::attach($first);
    Discover::attach($second);

    Discover::detach($first);

    expect(Discover::get(Greeter::class))->toBeInstanceOf(FakeGreeter::class);

    Discover::detach($second);

    expect(Discover::get(Greeter::class))->toBeInstanceOf(EnglishGreeter::class);
});

it('detaches any host container when given none', function (): void {
    Packages::install(['fixture/english' => '1.0.0']);
    Discover::register(...greeters());
    Discover::attach(new HostContainer([Greeter::class => static fn(): FrenchGreeter => new FrenchGreeter()]));

    Discover::detach();

    expect(Discover::get(Greeter::class))->toBeInstanceOf(EnglishGreeter::class);
});

it('has a typed shortcut for every PSR interface', function (string $method, string $interface): void {
    $instance = $this->createStub($interface);
    Discover::fake($interface, $instance);

    expect(Discover::{$method}())->toBe($instance);
})->with([
    ['cache', CacheItemPoolInterface::class],
    ['clock', ClockInterface::class],
    ['container', ContainerInterface::class],
    ['eventDispatcher', EventDispatcherInterface::class],
    ['httpClient', ClientInterface::class],
    ['httpRequestFactory', RequestFactoryInterface::class],
    ['httpResponseFactory', ResponseFactoryInterface::class],
    ['httpServerRequestFactory', ServerRequestFactoryInterface::class],
    ['httpStreamFactory', StreamFactoryInterface::class],
    ['httpUploadedFileFactory', UploadedFileFactoryInterface::class],
    ['httpUriFactory', UriFactoryInterface::class],
    ['logger', LoggerInterface::class],
    ['simpleCache', CacheInterface::class],
]);
