<?php

declare(strict_types=1);

use Psr\Container\ContainerInterface;
use PsrDiscovery\Discover;
use PsrDiscovery\Host;
use PsrDiscovery\Source;
use PsrDiscovery\Tests\Fixtures\EnglishGreeter;
use PsrDiscovery\Tests\Fixtures\FrenchGreeter;
use PsrDiscovery\Tests\Fixtures\Greeter;
use PsrDiscovery\Tests\Fixtures\HostContainer;
use PsrDiscovery\Tests\Fixtures\Mailer;

afterEach(function (): void {
    Discover::reset();
});

it('answers from the container it wraps', function (): void {
    $english = new EnglishGreeter();
    $host = Host::of(new HostContainer([Greeter::class => static fn(): EnglishGreeter => $english]));

    expect($host->has(Greeter::class))->toBeTrue()
        ->and($host->has(Mailer::class))->toBeFalse()
        ->and($host->get(Greeter::class))->toBe($english);
});

it('looks the container up again on every call', function (): void {
    $current = new HostContainer([Greeter::class => static fn(): EnglishGreeter => new EnglishGreeter()]);
    $host = Host::of(static function () use (&$current): ContainerInterface {
        return $current;
    });
    $first = $host->get(Greeter::class);
    $current = new HostContainer([Greeter::class => static fn(): FrenchGreeter => new FrenchGreeter()]);

    expect($first)->toBeInstanceOf(EnglishGreeter::class)
        ->and($host->get(Greeter::class))->toBeInstanceOf(FrenchGreeter::class);
});

it('serves an entry the container does not bind, built from the current container', function (): void {
    $container = new HostContainer();
    $host = Host::of($container)->with(Greeter::class, static fn(ContainerInterface $from): Greeter => $from === $container ? new FrenchGreeter() : new EnglishGreeter());

    expect($host->has(Greeter::class))->toBeTrue()
        ->and($host->get(Greeter::class))->toBeInstanceOf(FrenchGreeter::class);
});

it('claims an entry the container binds only while its condition holds', function (): void {
    $ready = false;
    $host = Host::of(new HostContainer([Greeter::class => static fn(): EnglishGreeter => new EnglishGreeter()]))
        ->withCondition(Greeter::class, static function (ContainerInterface $container) use (&$ready): bool {
            return $ready && $container->has(Greeter::class);
        });
    $before = $host->has(Greeter::class);
    $ready = true;

    expect($before)->toBeFalse()
        ->and($host->has(Greeter::class))->toBeTrue();
});

it('claims an entry only while its condition holds', function (): void {
    $available = false;
    $host = Host::of(new HostContainer())
        ->with(Greeter::class, static fn(): FrenchGreeter => new FrenchGreeter())
        ->withCondition(Greeter::class, static function () use (&$available): bool {
            return $available;
        });

    expect($host->has(Greeter::class))->toBeFalse();

    $available = true;

    expect($host->has(Greeter::class))->toBeTrue()
        ->and($host->get(Greeter::class))->toBeInstanceOf(FrenchGreeter::class);
});

it('returns a new host from each with method', function (): void {
    $host = Host::of(new HostContainer());
    $with = $host->with(Greeter::class, static fn(): EnglishGreeter => new EnglishGreeter());
    $conditional = $host->withCondition(Greeter::class, static fn(): bool => true);

    expect($with)->not->toBe($host)
        ->and($conditional)->not->toBe($host)
        ->and($host->has(Greeter::class))->toBeFalse();
});

it('is what discovery asks before its providers when attached', function (): void {
    $english = new EnglishGreeter();
    Discover::attach(Host::of(new HostContainer())->with(Greeter::class, static fn(): EnglishGreeter => $english));

    expect(Discover::get(Greeter::class))->toBe($english)
        ->and(Discover::explain(Greeter::class)->source)->toBe(Source::Container);
});
