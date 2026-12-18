<?php

declare(strict_types=1);

namespace PsrDiscovery\Internal;

use PsrDiscovery\Attempt;

final class State
{
    /** @var array<string, int> */
    public array $active = [];

    /** @var array<string, Resolution> */
    public array $bound = [];

    /** @var array<string, Resolution> */
    public array $shared = [];

    /** @var array<string, object> */
    public array $built = [];

    /** @var array<string, list<Candidate>> */
    public array $candidates = [];

    /** @var array<string, bool> */
    public array $eligible = [];

    /** @var array<string, array<string, Attempt>> */
    public array $failures = [];
}
