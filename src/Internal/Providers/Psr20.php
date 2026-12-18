<?php

declare(strict_types=1);

namespace PsrDiscovery\Internal\Providers;

use Psr\Clock\ClockInterface;
use PsrDiscovery\Internal\Builds;
use PsrDiscovery\Internal\Hint;

#[Hint(ClockInterface::class, package: 'aeon-php/calendar', constraint: '^1.0.11')]
final class Psr20
{
    #[Builds(ClockInterface::class, package: 'nesbot/carbon', constraint: '^2.69 || ^3.0')]
    public static function carbon(): ClockInterface
    {
        return new \Carbon\FactoryImmutable();
    }

    #[Builds(ClockInterface::class, package: 'symfony/clock', constraint: '^6.3 || ^7.0 || ^8.0')]
    public static function symfony(): ClockInterface
    {
        return new \Symfony\Component\Clock\Clock();
    }

    #[Builds(ClockInterface::class, package: 'symfony/symfony', constraint: '^6.3 || ^7.0 || ^8.0')]
    public static function symfonyFramework(): ClockInterface
    {
        return new \Symfony\Component\Clock\Clock();
    }

    #[Builds(ClockInterface::class, package: 'lcobucci/clock', constraint: '^2.3 || ^3.0')]
    public static function lcobucci(): ClockInterface
    {
        return \Lcobucci\Clock\SystemClock::fromSystemTimezone();
    }

    #[Builds(ClockInterface::class, package: 'beste/clock', constraint: '^2.3 || ^3.0 || ^4.0')]
    public static function beste(): ClockInterface
    {
        return \Beste\Clock\SystemClock::create();
    }

    #[Builds(ClockInterface::class, package: 'sanmai/duoclock', constraint: '^0.1')]
    public static function duoClock(): ClockInterface
    {
        return new \DuoClock\DuoClock();
    }

    #[Builds(ClockInterface::class, package: 'cakephp/chronos', constraint: '^3.1')]
    public static function chronos(): ClockInterface
    {
        return new \Cake\Chronos\ClockFactory();
    }

    #[Builds(ClockInterface::class, package: 'okvpn/clock-lts', constraint: '^1.0')]
    public static function okvpn(): ClockInterface
    {
        return \Lcobucci\Clock\SystemClock::fromSystemTimezone();
    }

    #[Builds(ClockInterface::class, package: 'eventsauce/clock', constraint: '^1.2')]
    public static function eventSauce(): ClockInterface
    {
        return new \EventSauce\Clock\SystemClock();
    }

    #[Builds(ClockInterface::class, package: 'wikimedia/timestamp', constraint: '^5.0')]
    public static function wikimedia(): ClockInterface
    {
        return new \Wikimedia\Timestamp\Clock();
    }

    #[Builds(ClockInterface::class, package: 'ergebnis/clock', constraint: '^2.9')]
    public static function ergebnis(): ClockInterface
    {
        return new \Ergebnis\Clock\UtcClock();
    }

    #[Builds(ClockInterface::class, package: 'lendable/clock', constraint: '^2.2 || ^3.0 || ^4.0')]
    public static function lendable(): ClockInterface
    {
        return new \Lendable\Clock\SystemClock();
    }

    #[Builds(ClockInterface::class, package: 'orisai/clock', constraint: '^1.1')]
    public static function orisai(): ClockInterface
    {
        return new \Orisai\Clock\SystemClock();
    }

    #[Builds(ClockInterface::class, package: 'arokettu/system-clock', constraint: '^2.0')]
    public static function arokettu(): ClockInterface
    {
        return new \Arokettu\Clock\SystemClock();
    }

    #[Builds(ClockInterface::class, package: 'bag2/clock', constraint: '^1.0')]
    public static function bag2(): ClockInterface
    {
        return new \Bag2\Clock\StandardClock();
    }

    #[Builds(ClockInterface::class, package: 'nexusphp/clock', constraint: '^1.0')]
    public static function nexus(): ClockInterface
    {
        return new \Nexus\Clock\SystemClock();
    }

    #[Builds(ClockInterface::class, package: 'tempest/clock', constraint: '^1.0 || ^2.0 || ^3.0')]
    public static function tempest(): ClockInterface
    {
        return new \Tempest\Clock\PsrClock(new \Tempest\Clock\GenericClock());
    }

    #[Builds(ClockInterface::class, package: 'tempest/framework', constraint: '^1.0 || ^2.0 || ^3.0')]
    public static function tempestFramework(): ClockInterface
    {
        return new \Tempest\Clock\PsrClock(new \Tempest\Clock\GenericClock());
    }
}
