<?php

declare(strict_types=1);

namespace PsrDiscovery\Tests\Fixtures;

use PsrDiscovery\Collections\CandidatesCollection;
use PsrDiscovery\Entities\CandidateEntity;
use PsrDiscovery\Implementations\Implementation;

abstract class StubRegistry extends Implementation
{
    /**
     * @var array<class-string, CandidatesCollection>
     */
    private static array $collections = [];

    /**
     * @var array<class-string, object>
     */
    private static array $instances = [];

    /**
     * @var array<class-string, list<CandidateEntity>>
     */
    private static array $listed = [];

    public static function addListed(CandidateEntity $candidate): void
    {
        self::$listed[static::class][] = $candidate;
    }

    public static function allCandidates(): CandidatesCollection
    {
        return CandidatesCollection::create([...array_values(static::candidates()->all()), ...self::$listed[static::class] ?? []]);
    }

    public static function candidates(): CandidatesCollection
    {
        return self::$collections[static::class] ??= CandidatesCollection::create();
    }

    public static function reset(): void
    {
        self::$collections = [];
        self::$instances = [];
        self::$listed = [];
    }

    public static function use(object $instance): void
    {
        self::$instances[static::class] = $instance;
    }

    public static function using(): ?object
    {
        return self::$instances[static::class] ?? null;
    }
}
