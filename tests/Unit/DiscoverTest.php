<?php

declare(strict_types=1);

use PsrDiscovery\Collections\CandidatesCollection;
use PsrDiscovery\Contracts\DiscoverContract;
use PsrDiscovery\Discover;
use PsrDiscovery\Entities\CandidateEntity;
use PsrDiscovery\Implementations\Psr11\Containers;
use PsrDiscovery\Implementations\Psr14\EventDispatchers;
use PsrDiscovery\Implementations\Psr16\SimpleCaches;
use PsrDiscovery\Implementations\Psr17\{RequestFactories, ResponseFactories, ServerRequestFactories, StreamFactories, UploadedFileFactories, UriFactories};
use PsrDiscovery\Implementations\Psr18\Clients;
use PsrDiscovery\Implementations\Psr20\Clocks;
use PsrDiscovery\Implementations\Psr3\Logs;
use PsrDiscovery\Implementations\Psr6\Caches;
use PsrDiscovery\Tests\Fixtures\{LegacyRegistry, StubRegistry};

require_once __DIR__ . '/../Fixtures/registries.php';

function installedCandidate(Closure $builder, string $package = 'composer/semver'): CandidateEntity
{
    return CandidateEntity::create($package, '*', $builder);
}

beforeEach(function (): void {
    $discover = new ReflectionClass(Discover::class);

    foreach (['candidates', 'discovered', 'extendedCandidates', 'singletons', 'snapshots'] as $property) {
        $discover->getProperty($property)->setValue(null, []);
    }

    StubRegistry::reset();
});

dataset('plural methods', [
    'caches' => ['caches', Caches::class],
    'clocks' => ['clocks', Clocks::class],
    'containers' => ['containers', Containers::class],
    'eventDispatchers' => ['eventDispatchers', EventDispatchers::class],
    'httpClients' => ['httpClients', Clients::class],
    'httpRequestFactories' => ['httpRequestFactories', RequestFactories::class],
    'httpResponseFactories' => ['httpResponseFactories', ResponseFactories::class],
    'httpServerRequestFactories' => ['httpServerRequestFactories', ServerRequestFactories::class],
    'httpStreamFactories' => ['httpStreamFactories', StreamFactories::class],
    'httpUploadedFileFactories' => ['httpUploadedFileFactories', UploadedFileFactories::class],
    'httpUriFactories' => ['httpUriFactories', UriFactories::class],
    'logs' => ['logs', Logs::class],
    'simpleCaches' => ['simpleCaches', SimpleCaches::class],
]);

dataset('singular methods', [
    'cache' => ['cache', Caches::class],
    'clock' => ['clock', Clocks::class],
    'container' => ['container', Containers::class],
    'eventDispatcher' => ['eventDispatcher', EventDispatchers::class],
    'httpClient' => ['httpClient', Clients::class],
    'httpRequestFactory' => ['httpRequestFactory', RequestFactories::class],
    'httpResponseFactory' => ['httpResponseFactory', ResponseFactories::class],
    'httpServerRequestFactory' => ['httpServerRequestFactory', ServerRequestFactories::class],
    'httpStreamFactory' => ['httpStreamFactory', StreamFactories::class],
    'httpUploadedFileFactory' => ['httpUploadedFileFactory', UploadedFileFactories::class],
    'httpUriFactory' => ['httpUriFactory', UriFactories::class],
    'log' => ['log', Logs::class],
    'simpleCache' => ['simpleCache', SimpleCaches::class],
]);

it('lists the installed candidates of its registry in order, with those it only lists', function (string $method, string $registry): void {
    $candidate = installedCandidate(static fn (): object => new stdClass());
    $listed = installedCandidate(static fn (): null => null, 'pestphp/pest');
    $registry::add($candidate);
    $registry::addListed($listed);

    expect(Discover::{$method}())->toBe([$candidate, $listed]);
})->with('plural methods');

it('does not remember a candidate whose builder failed', function (): void {
    Caches::add(installedCandidate(static fn (): object => throw new RuntimeException('cannot build')));

    expect(Discover::cache())->toBeNull();
    expect(Discover::cache())->toBeNull();
});

it('returns the instance its registry is using', function (string $method, string $registry): void {
    $pinned = new stdClass();
    $registry::use($pinned);

    expect(Discover::{$method}())->toBe($pinned);
})->with('singular methods');

it('returns the instance its registry is using when asked for a singleton', function (string $method, string $registry): void {
    $pinned = new stdClass();
    $registry::use($pinned);

    expect(Discover::{$method}(singleton: true))->toBe($pinned);
})->with('singular methods');

it('builds the first installed candidate when its registry is using nothing', function (string $method, string $registry): void {
    $built = new stdClass();
    $registry::add(installedCandidate(static fn (): object => $built));

    expect(Discover::{$method}())->toBe($built);
})->with('singular methods');

it('reports nothing in use for a registry that does not track an instance', function (): void {
    expect(LegacyRegistry::using())->toBeNull();
});

it('discovers again after its registry prefers another candidate', function (): void {
    $first = new stdClass();
    $second = new stdClass();
    Logs::add(installedCandidate(static fn (): object => $first));
    Logs::add(installedCandidate(static fn (): object => $second, 'pestphp/pest'));

    expect(Discover::log())->toBe($first);

    Logs::prefer('pestphp/pest');

    expect(Discover::log())->toBe($second);
});

it('discovers again after its registry replaces its candidates', function (): void {
    $first = new stdClass();
    $second = new stdClass();
    Logs::add(installedCandidate(static fn (): object => $first));

    expect(Discover::log())->toBe($first);

    Logs::set(CandidatesCollection::create([
        'pestphp/pest' => installedCandidate(static fn (): object => $second, 'pestphp/pest'),
    ]));

    expect(Discover::log())->toBe($second);
});

it('hands out a new singleton after its registry prefers another candidate', function (): void {
    $first = new stdClass();
    $second = new stdClass();
    Logs::add(installedCandidate(static fn (): object => $first));
    Logs::add(installedCandidate(static fn (): object => $second, 'pestphp/pest'));

    expect(Discover::log(singleton: true))->toBe($first);

    Logs::prefer('pestphp/pest');

    expect(Discover::log(singleton: true))->toBe($second);
});

it('keeps its singleton while the candidates are unchanged', function (): void {
    Logs::add(installedCandidate(static fn (): object => new stdClass()));

    expect(Discover::log(singleton: true))->toBe(Discover::log(singleton: true));
});

it('skips a candidate whose package is not installed', function (): void {
    $installed = new stdClass();
    Logs::add(CandidateEntity::create('vendor/not-installed', '*', static fn (): object => new stdClass()));
    Logs::add(installedCandidate(static fn (): object => $installed));

    expect(Discover::log())->toBe($installed);
});

it('skips a candidate whose installed version is outside its constraint', function (): void {
    $installed = new stdClass();
    Logs::add(CandidateEntity::create('composer/semver', '^999.0', static fn (): object => new stdClass()));
    Logs::add(installedCandidate(static fn (): object => $installed, 'pestphp/pest'));

    expect(Discover::log())->toBe($installed);
});

it('builds the first installed candidate in list order', function (): void {
    $first = new stdClass();
    Logs::add(installedCandidate(static fn (): object => $first, 'pestphp/pest'));
    Logs::add(installedCandidate(static fn (): object => new stdClass()));

    expect(Discover::log())->toBe($first);
});

it('returns null when no candidate is installed', function (string $method, string $registry): void {
    $registry::add(CandidateEntity::create('vendor/not-installed', '*', static fn (): object => new stdClass()));

    expect(Discover::{$method}())->toBeNull();
})->with('singular methods');

it('builds a new instance on every call', function (): void {
    Logs::add(installedCandidate(static fn (): object => new stdClass()));

    $first = Discover::log();
    $second = Discover::log();

    expect($second)->toBeInstanceOf(stdClass::class);
    expect($second)->not->toBe($first);
});

it('returns one instance when asked for a singleton', function (string $method, string $registry): void {
    $registry::add(installedCandidate(static fn (): object => new stdClass()));

    expect(Discover::{$method}(singleton: true))->toBe(Discover::{$method}(singleton: true));
})->with('singular methods');

it('leaves candidates that are not installed out of the list', function (string $method, string $registry): void {
    $installed = installedCandidate(static fn (): object => new stdClass());
    $registry::add(CandidateEntity::create('vendor/not-installed', '*', static fn (): object => new stdClass()));
    $registry::add(CandidateEntity::create('pestphp/pest', '^999.0', static fn (): object => new stdClass()));
    $registry::add($installed);

    expect(Discover::{$method}())->toBe([$installed]);
})->with('plural methods');

it('lists nothing for a registry without candidates', function (string $method): void {
    expect(Discover::{$method}())->toBe([]);
})->with('plural methods');

it('finds its registries when a prefixing tool has renamed the namespace', function (): void {
    $command = escapeshellarg(PHP_BINARY) . ' -d display_errors=0 ' . escapeshellarg(__DIR__ . '/../Fixtures/prefixed.php');
    $thrown = json_decode((string) shell_exec($command), true);

    expect(array_keys($thrown))->toBe(get_class_methods(DiscoverContract::class));
    expect(array_unique(array_values($thrown)))->toBe([null]);
});
