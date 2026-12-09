<?php

declare(strict_types=1);

use PsrDiscovery\Collections\CandidatesCollection;
use PsrDiscovery\Entities\CandidateEntity;

function collectionCandidate(string $package): CandidateEntity
{
    return CandidateEntity::create($package, '^1.0', static fn (): object => new stdClass());
}

it('returns null without a warning for a package it does not hold', function (): void {
    set_error_handler(static fn (int $severity, string $message): never => throw new ErrorException($message, 0, $severity));

    try {
        $found = CandidatesCollection::create()->get('vendor/missing');
    } finally {
        restore_error_handler();
    }

    expect($found)->toBeNull();
});

it('keys candidates by package name when created from a list', function (): void {
    $collection = CandidatesCollection::create([collectionCandidate('vendor/a'), collectionCandidate('vendor/b')]);

    expect(array_keys($collection->all()))->toBe(['vendor/a', 'vendor/b']);
});

it('rejects anything that is not a candidate', function (): void {
    CandidatesCollection::create(['vendor/a' => new stdClass()]);
})->throws(InvalidArgumentException::class);

it('holds a candidate that was added', function (): void {
    $candidate = collectionCandidate('vendor/a');
    $collection = CandidatesCollection::create();

    $collection->add($candidate);

    expect($collection->has('vendor/a'))->toBeTrue();
    expect($collection->get('vendor/a'))->toBe($candidate);
});

it('replaces a candidate when the same package is added again', function (): void {
    $replacement = collectionCandidate('vendor/a');
    $collection = CandidatesCollection::create([collectionCandidate('vendor/a'), collectionCandidate('vendor/b')]);

    $collection->add($replacement);

    expect(array_keys($collection->all()))->toBe(['vendor/a', 'vendor/b']);
    expect($collection->get('vendor/a'))->toBe($replacement);
});

it('reports a package it does not hold as missing', function (): void {
    expect(CandidatesCollection::create()->has('vendor/missing'))->toBeFalse();
});

it('lists candidates in the order they were added', function (): void {
    $collection = CandidatesCollection::create();
    $collection->add(collectionCandidate('vendor/b'));
    $collection->add(collectionCandidate('vendor/a'));

    expect(array_keys($collection->all()))->toBe(['vendor/b', 'vendor/a']);
});

it('moves a preferred package to the front and keeps the rest in order', function (): void {
    $collection = CandidatesCollection::create([collectionCandidate('vendor/a'), collectionCandidate('vendor/b'), collectionCandidate('vendor/c')]);

    $collection->prefer('vendor/c');

    expect(array_keys($collection->all()))->toBe(['vendor/c', 'vendor/a', 'vendor/b']);
});

it('ignores surrounding whitespace in a preferred package name', function (): void {
    $collection = CandidatesCollection::create([collectionCandidate('vendor/a'), collectionCandidate('vendor/b')]);

    $collection->prefer(' vendor/b ');

    expect(array_key_first($collection->all()))->toBe('vendor/b');
});

it('leaves the order alone when the preferred package is unknown or blank', function (string $package): void {
    $collection = CandidatesCollection::create([collectionCandidate('vendor/a'), collectionCandidate('vendor/b')]);

    $collection->prefer($package);

    expect(array_keys($collection->all()))->toBe(['vendor/a', 'vendor/b']);
})->with(['unknown' => 'vendor/missing', 'blank' => '  ']);

it('removes a package it holds', function (): void {
    $collection = CandidatesCollection::create([collectionCandidate('vendor/a'), collectionCandidate('vendor/b')]);

    expect($collection->remove('vendor/a'))->toBeTrue();
    expect(array_keys($collection->all()))->toBe(['vendor/b']);
});

it('reports that there was nothing to remove for an unknown package', function (): void {
    $collection = CandidatesCollection::create([collectionCandidate('vendor/a')]);

    expect($collection->remove('vendor/missing'))->toBeFalse();
    expect($collection->has('vendor/a'))->toBeTrue();
});

it('holds nothing after it is cleared', function (): void {
    $collection = CandidatesCollection::create([collectionCandidate('vendor/a')]);

    $collection->clear();

    expect($collection->all())->toBe([]);
});

it('takes over the candidates of another collection', function (): void {
    $replacement = collectionCandidate('vendor/b');
    $collection = CandidatesCollection::create([collectionCandidate('vendor/a')]);

    $collection->set(CandidatesCollection::create([$replacement]));

    expect($collection->all())->toBe(['vendor/b' => $replacement]);
});
