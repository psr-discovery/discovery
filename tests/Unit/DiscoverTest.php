<?php

declare(strict_types=1);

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
use PsrDiscovery\Tests\Fixtures\StubRegistry;

require_once __DIR__ . '/../Fixtures/registries.php';

function installedCandidate(Closure $builder): CandidateEntity
{
    return CandidateEntity::create('composer/semver', '^3.0', $builder);
}

beforeEach(function (): void {
    $discover = new ReflectionClass(Discover::class);

    foreach (['candidates', 'discovered', 'extendedCandidates', 'singletons'] as $property) {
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
