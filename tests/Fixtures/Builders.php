<?php

declare(strict_types=1);

namespace PsrDiscovery\Tests\Fixtures;

use RuntimeException;

final class Builders
{
    public static function broken(): Greeter
    {
        throw new RuntimeException('The greeter is broken.');
    }

    public static function english(): Greeter
    {
        return new EnglishGreeter();
    }

    public static function fake(): Greeter
    {
        return new FakeGreeter();
    }

    public static function french(): Greeter
    {
        return new FrenchGreeter();
    }

    public static function polite(): Farewell&Greeter
    {
        return new PoliteGreeter();
    }
}
