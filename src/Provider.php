<?php

declare(strict_types=1);

namespace PsrDiscovery;

use Closure;

final readonly class Provider
{
    /**
     * @param array<string, Closure(Discovery): object> $builds
     */
    public function __construct(
        public string $package,
        public string $constraint,
        public array $builds,
        public bool $testing = false,
    ) {}
}
