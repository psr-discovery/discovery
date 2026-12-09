<?php

declare(strict_types=1);

namespace PsrDiscovery\Implementations;

use Override;
use PsrDiscovery\Collections\CandidatesCollection;
use PsrDiscovery\Contracts\Implementations\ImplementationContract;
use PsrDiscovery\Entities\CandidateEntity;

abstract class Implementation implements ImplementationContract
{
    /**
     * Return all potential candidates, including those that cannot be instantiated automatically.
     */
    abstract public static function allCandidates(): CandidatesCollection;

    /**
     * Return potential candidates that can be instantiated automatically.
     */
    abstract public static function candidates(): CandidatesCollection;

    #[Override]
    public static function add(CandidateEntity $candidate): void
    {
        static::candidates()->add($candidate);
    }

    #[Override]
    public static function prefer(string $package): void
    {
        static::candidates()->prefer($package);
    }

    #[Override]
    public static function set(CandidatesCollection $candidates): void
    {
        static::candidates()->set($candidates);
    }

    public static function using(): ?object
    {
        return null;
    }
}
