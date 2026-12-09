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
