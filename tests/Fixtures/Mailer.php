<?php

declare(strict_types=1);

namespace PsrDiscovery\Tests\Fixtures;

final readonly class Mailer
{
    public function __construct(public Greeter $greeter) {}
}
