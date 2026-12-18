<?php

declare(strict_types=1);

namespace PsrDiscovery\Internal;

use Attribute;

#[Attribute(Attribute::TARGET_CLASS | Attribute::IS_REPEATABLE)]
final readonly class Hint
{
    public function __construct(
        public string $interface,
        public string $package,
        public string $constraint,
    ) {}
}
