<?php

declare(strict_types=1);

use PsrDiscovery\Collections\CandidatesCollection;
use PsrDiscovery\Discover;
use PsrDiscovery\Entities\CandidateEntity;
use PsrDiscovery\Implementations\Psr11\Containers;
use PsrDiscovery\Implementations\Psr14\EventDispatchers;
use PsrDiscovery\Implementations\Psr17\RequestFactories;
use PsrDiscovery\Implementations\Psr17\ResponseFactories;
use PsrDiscovery\Implementations\Psr17\StreamFactories;
use PsrDiscovery\Implementations\Psr17\UploadedFileFactories;
use PsrDiscovery\Implementations\Psr17\UriFactories;
use PsrDiscovery\Implementations\Psr18\Clients;
use PsrDiscovery\Implementations\Psr3\Logs;
use PsrDiscovery\Implementations\Psr6\Caches;
use PsrDiscovery\Tests\Fixtures\LegacyRegistry;
use PsrDiscovery\Tests\Fixtures\StubRegistry;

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
    'containers' => ['containers', Containers::class],
    'eventDispatchers' => ['eventDispatchers', EventDispatchers::class],
    'httpClients' => ['httpClients', Clients::class],
    'httpRequestFactories' => ['httpRequestFactories', RequestFactories::class],
    'httpResponseFactories' => ['httpResponseFactories', ResponseFactories::class],
    'httpStreamFactories' => ['httpStreamFactories', StreamFactories::class],
    'httpUploadedFileFactories' => ['httpUploadedFileFactories', UploadedFileFactories::class],
    'httpUriFactories' => ['httpUriFactories', UriFactories::class],
    'logs' => ['logs', Logs::class],
]);

dataset('singular methods', [
    'cache' => ['cache', Caches::class],
    'container' => ['container', Containers::class],
    'eventDispatcher' => ['eventDispatcher', EventDispatchers::class],
    'httpClient' => ['httpClient', Clients::class],
    'httpRequestFactory' => ['httpRequestFactory', RequestFactories::class],
    'httpResponseFactory' => ['httpResponseFactory', ResponseFactories::class],
    'httpStreamFactory' => ['httpStreamFactory', StreamFactories::class],
    'httpUploadedFileFactory' => ['httpUploadedFileFactory', UploadedFileFactories::class],
    'httpUriFactory' => ['httpUriFactory', UriFactories::class],
    'log' => ['log', Logs::class],
]);

it('lists the installed candidates of its registry', function (string $method, string $registry): void {
    $candidate = installedCandidate(static fn (): object => new stdClass());
    $registry::add($candidate);

    expect(Discover::{$method}())->toBe([$candidate]);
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
