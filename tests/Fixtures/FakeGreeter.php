<?php

declare(strict_types=1);

namespace PsrDiscovery\Tests\Fixtures;

use Override;

final class FakeGreeter implements Greeter
{
    #[Override]
    public function greet(): string
    {
        return 'Fake';
    }
}
