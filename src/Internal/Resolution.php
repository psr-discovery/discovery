<?php

declare(strict_types=1);

namespace PsrDiscovery\Internal;

use PsrDiscovery\Source;

final readonly class Resolution
{
    public function __construct(
        public object $instance,
        public Source $source,
        public ?Candidate $candidate = null,
    ) {}
}
