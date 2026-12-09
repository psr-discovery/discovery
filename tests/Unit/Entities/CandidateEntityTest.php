<?php

declare(strict_types=1);

use PsrDiscovery\Entities\CandidateEntity;

it('exposes the package and version it was created with', function (): void {
    $candidate = CandidateEntity::create('vendor/a', '^1.0 | ^2.0', static fn (): object => new stdClass());

    expect($candidate->getPackage())->toBe('vendor/a');
    expect($candidate->getVersion())->toBe('^1.0 | ^2.0');
});

it('casts to its package and version', function (): void {
    $candidate = CandidateEntity::create('vendor/a', '^1.0', static fn (): object => new stdClass());

    expect((string) $candidate)->toBe('vendor/a@^1.0');
});

it('builds what its builder returns', function (): void {
    $built = new stdClass();
    $candidate = CandidateEntity::create('vendor/a', '^1.0', static fn (): object => $built);

    expect($candidate->build())->toBe($built);
});

it('runs its builder on every build', function (): void {
    $candidate = CandidateEntity::create('vendor/a', '^1.0', static fn (): object => new stdClass());

    expect($candidate->build())->not->toBe($candidate->build());
});

it('names the package when its builder returns no object', function (): void {
    $candidate = CandidateEntity::create('vendor/a', '^1.0', static fn (): mixed => null);

    expect(static fn (): object => $candidate->build())
        ->toThrow(TypeError::class, 'The builder for vendor/a returned null instead of an object.');
});
