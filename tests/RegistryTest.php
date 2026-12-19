<?php

declare(strict_types=1);

use GuzzleHttp\Client;
use GuzzleHttp\Psr7\HttpFactory;
use Psr\Cache\CacheItemPoolInterface;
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
use PsrDiscovery\Discovery;
use PsrDiscovery\Exceptions\NotDiscovered;
use PsrDiscovery\Internal\Registry;
use PsrDiscovery\Outcome;
use PsrDiscovery\Provider;
use PsrDiscovery\Source;
use PsrDiscovery\Tests\Fixtures\Builders;
use PsrDiscovery\Tests\Fixtures\EnglishGreeter;
use PsrDiscovery\Tests\Fixtures\FakeGreeter;
use PsrDiscovery\Tests\Fixtures\Farewell;
use PsrDiscovery\Tests\Fixtures\FrenchGreeter;
use PsrDiscovery\Tests\Fixtures\Greeter;
use PsrDiscovery\Tests\Fixtures\Packages;
use PsrDiscovery\Tests\Fixtures\PoliteGreeter;

const UP_TO_2 = [['1.0.0.0-dev', '>=', '2.0.0.0-dev', '<']];

/**
 * @param array<string, list<array<string, mixed>>> $builds
 * @param array<string, list<array<string, mixed>>> $hints
 */
function withRegistry(Discovery $discovery, array $builds, array $hints = []): Discovery
{
    return Closure::bind(fn(): Discovery => $this->configure(builds: $builds, hints: $hints), $discovery, Discovery::class)();
}

/**
 * @param list<array{string, string, string, string}> $bounds
 *
 * @return array<string, mixed>
 */
function entry(string $package, string $build, array $bounds = UP_TO_2, bool $testing = false, string $constraint = '^1.0'): array
{
    return ['package' => $package, 'constraint' => $constraint, 'build' => Builders::class . '::' . $build, 'testing' => $testing, 'bounds' => $bounds];
}

afterEach(function (): void {
    Packages::restore();
});

describe('registry', function (): void {
    it('builds a candidate whose installed version is within its bounds', function (): void {
        Packages::install(['fixture/english' => '1.4.0']);
        $discovery = withRegistry(new Discovery(), [Greeter::class => [entry('fixture/english', 'english')]]);

        expect($discovery->get(Greeter::class))->toBeInstanceOf(EnglishGreeter::class)
            ->and($discovery->has(Greeter::class))->toBeTrue()
            ->and((string) $discovery->explain(Greeter::class))->toBe(Greeter::class . ': ' . EnglishGreeter::class . " from fixture/english 1.4.0\n  - fixture/english ^1.0: selected, 1.4.0 installed");
    });

    it('decides with the precomputed bounds', function (): void {
        Packages::install(['fixture/english' => '1.6.0', 'fixture/french' => '1.0.0']);
        $discovery = withRegistry(new Discovery(), [Greeter::class => [
            entry('fixture/english', 'english', [['1.0.0.0-dev', '>=', '1.5.0.0-dev', '<']], constraint: '*'),
            entry('fixture/french', 'french'),
        ]]);

        expect($discovery->get(Greeter::class))->toBeInstanceOf(FrenchGreeter::class);
    });

    it('checks a dev branch against the constraint', function (): void {
        Packages::install(['fixture/english' => 'dev-main']);
        $discovery = withRegistry(new Discovery(), [Greeter::class => [entry('fixture/english', 'english', [], constraint: 'dev-main')]]);

        expect($discovery->get(Greeter::class))->toBeInstanceOf(EnglishGreeter::class);
    });

    it('compares a replaced package by the version of its replacement', function (string $version): void {
        Packages::install([], ['fixture/english' => $version]);
        $discovery = withRegistry(new Discovery(), [Greeter::class => [entry('fixture/english', 'english', constraint: '^9.0')]]);

        expect($discovery->get(Greeter::class))->toBeInstanceOf(EnglishGreeter::class);
    })->with(['v1.4.0', '1.4.0', 'V1.4', '1', '1.0.0', '1.99.99.99']);

    it('skips a replaced package whose replacement is outside the bounds', function (string $version): void {
        Packages::install(['fixture/french' => '1.0.0'], ['fixture/english' => $version]);
        $discovery = withRegistry(new Discovery(), [Greeter::class => [entry('fixture/english', 'english', constraint: '*'), entry('fixture/french', 'french')]]);

        expect($discovery->get(Greeter::class))->toBeInstanceOf(FrenchGreeter::class);
    })->with(['v2.0.0', '2', '0.9.9', 'v0.9']);

    it('checks a replacement that is not a plain version against the constraint', function (string $version): void {
        Packages::install([], ['fixture/english' => $version]);
        $discovery = withRegistry(new Discovery(), [Greeter::class => [entry('fixture/english', 'english', [])]]);

        expect($discovery->get(Greeter::class))->toBeInstanceOf(EnglishGreeter::class);
    })->with(['^1.0', '*', 'v1.0.0-RC1', '1.2.x-dev', '1.0.0 || 1.1.0']);

    it('has no entry for a framework beside the components it replaces', function (): void {
        $packages = [];

        foreach ([...array_values(Registry::BUILDS), ...array_values(Registry::HINTS)] as $entries) {
            $packages = [...$packages, ...array_column($entries, 'package')];
        }

        expect(array_values(array_intersect(['symfony/symfony', 'laravel/framework', 'cakephp/cakephp', 'tempest/framework'], $packages)))->toBe([]);
    });

    it('tries the providers it is given before the registry', function (): void {
        Packages::install(['fixture/english' => '1.0.0', 'fixture/french' => '1.0.0']);
        $french = new Provider('fixture/french', '^1.0', [Greeter::class => static fn(): FrenchGreeter => new FrenchGreeter()]);
        $discovery = withRegistry(new Discovery($french), [Greeter::class => [entry('fixture/english', 'english')]]);

        expect($discovery->get(Greeter::class))->toBeInstanceOf(FrenchGreeter::class)
            ->and($discovery->withPreferred('fixture/english')->get(Greeter::class))->toBeInstanceOf(EnglishGreeter::class);
    });

    it('builds one instance for every interface a builder serves', function (): void {
        Packages::install(['fixture/polite' => '1.0.0']);
        $polite = entry('fixture/polite', 'polite');
        $discovery = withRegistry(new Discovery(), [Greeter::class => [$polite], Farewell::class => [$polite]]);
        $greeter = $discovery->get(Greeter::class);

        expect($greeter)->toBeInstanceOf(PoliteGreeter::class)
            ->and($discovery->get(Farewell::class))->toBe($greeter)
            ->and($discovery->make(Farewell::class))->not->toBe($greeter);
    });

    it('builds afresh for make() even after get()', function (): void {
        Packages::install(['fixture/polite' => '1.0.0']);
        $polite = entry('fixture/polite', 'polite');
        $discovery = withRegistry(new Discovery(), [Greeter::class => [$polite], Farewell::class => [$polite]]);
        $farewell = $discovery->make(Farewell::class);

        expect($discovery->get(Greeter::class))->not->toBe($farewell)
            ->and($discovery->get(Farewell::class))->toBe($discovery->get(Greeter::class));
    });

    it('uses a testing candidate only while testing is on', function (): void {
        Packages::install(['fixture/fake' => '1.0.0']);
        $discovery = withRegistry(new Discovery(), [Greeter::class => [entry('fixture/fake', 'fake', testing: true)]]);

        expect($discovery->find(Greeter::class))->toBeNull()
            ->and((string) $discovery->explain(Greeter::class))->toContain('fixture/fake ^1.0: used only while testing is on')
            ->and($discovery->withTesting()->get(Greeter::class))->toBeInstanceOf(FakeGreeter::class);
    });

    it('records a builder that fails and moves on', function (): void {
        Packages::install(['fixture/broken' => '1.0.0', 'fixture/english' => '1.0.0']);
        $discovery = withRegistry(new Discovery(), [Greeter::class => [entry('fixture/broken', 'broken'), entry('fixture/english', 'english')]]);

        expect($discovery->get(Greeter::class))->toBeInstanceOf(EnglishGreeter::class)
            ->and((string) $discovery->explain(Greeter::class))->toContain('fixture/broken ^1.0: failed to build: The greeter is broken.');
    });
});

describe('hints', function (): void {
    it('names an installed package that needs configuration', function (): void {
        Packages::install(['fixture/configured' => '1.2.0']);
        $discovery = withRegistry(new Discovery(), [], [Greeter::class => [
            ['package' => 'fixture/configured', 'constraint' => '^1.0', 'bounds' => UP_TO_2],
            ['package' => 'fixture/absent', 'constraint' => '^1.0', 'bounds' => UP_TO_2],
        ]]);
        $explanation = $discovery->explain(Greeter::class);

        expect($explanation->found)->toBeFalse()
            ->and($explanation->attempts)->toHaveCount(1)
            ->and($explanation->attempts[0]->source)->toBe(Source::Provider)
            ->and($explanation->attempts[0]->outcome)->toBe(Outcome::NeedsConfiguration)
            ->and((string) $explanation->attempts[0])->toBe('fixture/configured ^1.0: 1.2.0 is installed, but needs configuration')
            ->and(fn(): Greeter => $discovery->get(Greeter::class))->toThrow(
                NotDiscovered::class,
                'No implementation of ' . Greeter::class . ' was discovered. fixture/configured 1.2.0 is installed but needs configuration: bind an instance or attach the container that configures it.',
            );
    });
});

describe('built-in registry', function (): void {
    it('discovers the HTTP client installed here', function (): void {
        $discovery = new Discovery();

        expect($discovery->get(ClientInterface::class))->toBeInstanceOf(Client::class)
            ->and($discovery->explain(ClientInterface::class)->package)->toBe('guzzlehttp/guzzle');
    });

    it('builds one Guzzle factory for all six PSR-17 interfaces', function (): void {
        $discovery = new Discovery();
        $factory = $discovery->get(RequestFactoryInterface::class);

        expect($factory)->toBeInstanceOf(HttpFactory::class);

        foreach ([ResponseFactoryInterface::class, ServerRequestFactoryInterface::class, StreamFactoryInterface::class, UploadedFileFactoryInterface::class, UriFactoryInterface::class] as $interface) {
            expect($discovery->get($interface))->toBe($factory);
        }
    });

    it('never builds a container or an event dispatcher, and names the installed ones', function (): void {
        expect(Registry::BUILDS)->not->toHaveKey(ContainerInterface::class)
            ->and(Registry::BUILDS)->not->toHaveKey(EventDispatcherInterface::class)
            ->and(array_column(Registry::HINTS[ContainerInterface::class], 'package'))->toContain('symfony/dependency-injection', 'php-di/php-di', 'illuminate/container')
            ->and(array_column(Registry::HINTS[EventDispatcherInterface::class], 'package'))->toContain('symfony/event-dispatcher', 'league/event');
    });

    it('builds one pool for PSR-6 and PSR-16 from each cache adapter that implements both', function (): void {
        $simple = array_column(Registry::BUILDS[CacheInterface::class], 'build', 'package');
        $pools = array_column(Registry::BUILDS[CacheItemPoolInterface::class], 'build', 'package');

        expect(array_keys($simple))->toBe(['cache/array-adapter', 'cache/apcu-adapter', 'cache/void-adapter'])
            ->and($simple)->toBe(array_intersect_key($pools, $simple));
    });

    it('builds only test loggers, and only while testing is on', function (): void {
        expect(array_column(Registry::BUILDS[LoggerInterface::class], 'testing', 'package'))->toBe([
            'colinodell/psr-testlogger' => true,
            'fig/log-test' => true,
        ])
            ->and(array_column(Registry::HINTS[LoggerInterface::class], 'package'))->toContain('apix/log', 'monolog/monolog');
    });
});
