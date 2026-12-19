<?php

declare(strict_types=1);

namespace PsrDiscovery\Internal;

use Attribute;

#[Attribute(Attribute::TARGET_METHOD)]
final readonly class Builds
{
    /**
     * @param list<string>|string $interfaces
     * @param list<string> $with
     */
    public function __construct(
        public array|string $interfaces,
        public string $package,
        public string $constraint,
        public bool $testing = false,
        public array $with = [],
    ) {}
}
