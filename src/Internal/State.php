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

    /** @var array<string, list<int>> */
    public array $candidates = [];

    /** @var array<int, bool> */
    public array $eligible = [];

    /** @var array<string, array<int|string, Attempt>> */
    public array $failures = [];
}
