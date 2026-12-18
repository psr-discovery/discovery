<?php

declare(strict_types=1);

namespace PsrDiscovery\Tests\Fixtures;

use Override;

final class PoliteGreeter implements Farewell, Greeter
{
    #[Override]
    public function farewell(): string
    {
        return 'Goodbye';
    }

    #[Override]
    public function greet(): string
    {
        return 'Good day';
    }
}
