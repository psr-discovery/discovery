<?php

declare(strict_types=1);

namespace PsrDiscovery\Tests\Fixtures;

use PsrDiscovery\Collections\CandidatesCollection;
use PsrDiscovery\Implementations\Implementation;

abstract class StubRegistry extends Implementation
{
    /**
     * @var array<class-string, CandidatesCollection>
     */
    private static array $collections = [];

    public static function allCandidates(): CandidatesCollection
    {
        return static::candidates();
    }

    public static function candidates(): CandidatesCollection
    {
        return self::$collections[static::class] ??= CandidatesCollection::create();
    }

    public static function reset(): void
    {
        self::$collections = [];
    }
}
