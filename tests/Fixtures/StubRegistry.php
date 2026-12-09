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

    /**
     * @var array<class-string, object>
     */
    private static array $instances = [];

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
        self::$instances = [];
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
