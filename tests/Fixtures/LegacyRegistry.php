<?php

declare(strict_types=1);

namespace PsrDiscovery\Tests\Fixtures;

use PsrDiscovery\Collections\CandidatesCollection;
use PsrDiscovery\Implementations\Implementation;

final class LegacyRegistry extends Implementation
{
    public static function allCandidates(): CandidatesCollection
    {
        return CandidatesCollection::create();
    }

    public static function candidates(): CandidatesCollection
    {
        return CandidatesCollection::create();
    }
}
