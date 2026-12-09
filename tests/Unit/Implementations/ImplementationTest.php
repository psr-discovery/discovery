<?php

declare(strict_types=1);

use PsrDiscovery\Collections\CandidatesCollection;
use PsrDiscovery\Entities\CandidateEntity;
use PsrDiscovery\Implementations\Psr3\Logs;
use PsrDiscovery\Tests\Fixtures\StubRegistry;

require_once __DIR__ . '/../../Fixtures/registries.php';

beforeEach(function (): void {
    StubRegistry::reset();
});

it('adds a candidate to the candidates of the registry', function (): void {
    $candidate = CandidateEntity::create('vendor/a', '^1.0', static fn (): object => new stdClass());

    Logs::add($candidate);

    expect(Logs::candidates()->get('vendor/a'))->toBe($candidate);
});

it('moves a preferred package to the front of the candidates of the registry', function (): void {
    Logs::add(CandidateEntity::create('vendor/a', '^1.0', static fn (): object => new stdClass()));
    Logs::add(CandidateEntity::create('vendor/b', '^1.0', static fn (): object => new stdClass()));

    Logs::prefer('vendor/b');

    expect(array_key_first(Logs::candidates()->all()))->toBe('vendor/b');
});

it('replaces the candidates of the registry and keeps the same collection', function (): void {
    $collection = Logs::candidates();
    Logs::add(CandidateEntity::create('vendor/a', '^1.0', static fn (): object => new stdClass()));

    Logs::set(CandidatesCollection::create([CandidateEntity::create('vendor/b', '^1.0', static fn (): object => new stdClass())]));

    expect(Logs::candidates())->toBe($collection);
    expect(array_keys($collection->all()))->toBe(['vendor/b']);
});
