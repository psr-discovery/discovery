<?php

declare(strict_types=1);

use Psr\Container\ContainerExceptionInterface;
use Psr\Container\ContainerInterface;
use Psr\Container\NotFoundExceptionInterface;
use PsrDiscovery\Attempt;
use PsrDiscovery\Discovery;
use PsrDiscovery\Exceptions\InvalidBinding;
use PsrDiscovery\Exceptions\NotDiscovered;
use PsrDiscovery\Outcome;
use PsrDiscovery\Provider;
use PsrDiscovery\Source;
use PsrDiscovery\Tests\Fixtures\EnglishGreeter;
use PsrDiscovery\Tests\Fixtures\FakeGreeter;
use PsrDiscovery\Tests\Fixtures\FrenchGreeter;
use PsrDiscovery\Tests\Fixtures\Greeter;
use PsrDiscovery\Tests\Fixtures\HostContainer;
use PsrDiscovery\Tests\Fixtures\Mailer;
use PsrDiscovery\Tests\Fixtures\Packages;

function english(string $constraint = '^1.0'): Provider
{
    return new Provider('fixture/english', $constraint, [Greeter::class => static fn(): EnglishGreeter => new EnglishGreeter()]);
}

function french(): Provider
{
    return new Provider('fixture/french', '^1.0', [Greeter::class => static fn(): FrenchGreeter => new FrenchGreeter()]);
}

function fakeProvider(): Provider
{
    return new Provider('fixture/fake', '^1.0', [Greeter::class => static fn(): FakeGreeter => new FakeGreeter()], testing: true);
}

afterEach(function (): void {
    Packages::restore();
});

describe('providers', function (): void {
    it('builds the first provider whose package is installed', function (): void {
        Packages::install(['fixture/french' => '1.2.0']);

        expect(new Discovery(english(), french())->get(Greeter::class))->toBeInstanceOf(FrenchGreeter::class);
    });

    it('skips a provider whose installed version is outside its range', function (): void {
        Packages::install(['fixture/english' => '2.0.0', 'fixture/french' => '1.0.0']);

        expect(new Discovery(english(), french())->get(Greeter::class))->toBeInstanceOf(FrenchGreeter::class);
    });

    it('shares what get() builds and builds afresh for make()', function (): void {
        Packages::install(['fixture/english' => '1.0.0']);
        $discovery = new Discovery(english());
        $shared = $discovery->get(Greeter::class);

        expect($discovery->get(Greeter::class))->toBe($shared)
            ->and($discovery->make(Greeter::class))->not->toBe($shared)
            ->and($discovery->make(Greeter::class))->not->toBe($discovery->make(Greeter::class))
            ->and($discovery->get(Greeter::class))->toBe($shared);
    });

    it('passes the engine to a builder to resolve what it needs', function (): void {
        Packages::install(['fixture/english' => '1.0.0', 'fixture/mailer' => '1.0.0']);
        $discovery = new Discovery(
            new Provider('fixture/mailer', '^1.0', [Mailer::class => static fn(Discovery $d): Mailer => new Mailer($d->get(Greeter::class))]),
            english(),
        );

        expect($discovery->get(Mailer::class)->greeter)->toBe($discovery->get(Greeter::class));
    });

    it('takes every interface a package builds from that package before the next', function (): void {
        Packages::install(['fixture/english' => '1.0.0', 'fixture/both' => '1.0.0']);
        $both = new Provider('fixture/both', '^1.0', [
            Greeter::class => static fn(): FrenchGreeter => new FrenchGreeter(),
            Mailer::class => static fn(Discovery $d): Mailer => new Mailer($d->get(Greeter::class)),
        ]);
        $discovery = new Discovery($both, english());

        expect($discovery->get(Greeter::class))->toBeInstanceOf(FrenchGreeter::class)
            ->and($discovery->get(Mailer::class)->greeter)->toBeInstanceOf(FrenchGreeter::class);
    });

    it('records a builder that throws and moves on to the next provider', function (): void {
        Packages::install(['fixture/broken' => '1.0.0', 'fixture/french' => '1.0.0']);
        $failure = new LogicException('Constructor changed.');
        $discovery = new Discovery(new Provider('fixture/broken', '^1.0', [Greeter::class => static fn(): never => throw $failure]), french());

        expect($discovery->get(Greeter::class))->toBeInstanceOf(FrenchGreeter::class)
            ->and($discovery->explain(Greeter::class)->attempts[0])->toEqual(
                new Attempt(Source::Provider, Outcome::Failed, 'fixture/broken', '^1.0', '1.0.0', error: $failure),
            );
    });

    it('rejects a built object that does not implement the interface and moves on', function (): void {
        Packages::install(['fixture/wrong' => '1.0.0', 'fixture/french' => '1.0.0']);
        $discovery = new Discovery(new Provider('fixture/wrong', '^1.0', [Greeter::class => static fn(): stdClass => new stdClass()]), french());

        expect($discovery->get(Greeter::class))->toBeInstanceOf(FrenchGreeter::class)
            ->and($discovery->explain(Greeter::class)->attempts[0])->toEqual(
                new Attempt(Source::Provider, Outcome::WrongType, 'fixture/wrong', '^1.0', '1.0.0', class: 'stdClass'),
            );
    });

    it('moves preferred packages ahead of the registry order', function (): void {
        Packages::install(['fixture/english' => '1.0.0', 'fixture/french' => '1.0.0']);

        expect(new Discovery(english(), french())->withPreferred('fixture/french')->get(Greeter::class))->toBeInstanceOf(FrenchGreeter::class);
    });

    it('puts providers added later ahead of the ones it has', function (): void {
        Packages::install(['fixture/english' => '1.0.0', 'fixture/french' => '1.0.0']);

        expect(new Discovery(english())->withProvider(french())->get(Greeter::class))->toBeInstanceOf(FrenchGreeter::class);
    });

    it('ignores testing providers until testing is switched on, then tries them first', function (): void {
        Packages::install(['fixture/english' => '1.0.0', 'fixture/fake' => '1.0.0']);
        $discovery = new Discovery(english(), fakeProvider());

        expect($discovery->get(Greeter::class))->toBeInstanceOf(EnglishGreeter::class)
            ->and($discovery->withTesting()->get(Greeter::class))->toBeInstanceOf(FakeGreeter::class)
            ->and($discovery->withTesting()->withTesting(false)->get(Greeter::class))->toBeInstanceOf(EnglishGreeter::class);
    });

    it('lets a preference reorder testing providers without moving them behind the others', function (): void {
        Packages::install(['fixture/english' => '1.0.0', 'fixture/fake' => '1.0.0', 'fixture/mock' => '1.0.0']);
        $mock = new Provider('fixture/mock', '^1.0', [Greeter::class => static fn(): FrenchGreeter => new FrenchGreeter()], testing: true);
        $discovery = new Discovery(english(), fakeProvider(), $mock)->withTesting()->withPreferred('fixture/english', 'fixture/mock');

        expect($discovery->get(Greeter::class))->toBeInstanceOf(FrenchGreeter::class);
    });
});

describe('failure', function (): void {
    it('throws NotDiscovered naming the interface and what to install', function (): void {
        $discovery = new Discovery(english(), french(), fakeProvider());

        expect(fn() => $discovery->get(Greeter::class))->toThrow(
            NotDiscovered::class,
            'No implementation of PsrDiscovery\\Tests\\Fixtures\\Greeter was discovered. Install one, for example with `composer require fixture/english`. Supported packages: fixture/english, fixture/french. Discover::explain() lists what was tried.',
        );
    });

    it('says when no provider builds the interface', function (): void {
        expect(fn() => new Discovery()->get(Greeter::class))->toThrow(
            NotDiscovered::class,
            'No implementation of PsrDiscovery\\Tests\\Fixtures\\Greeter was discovered. No provider builds it: bind an instance or register a provider. Discover::explain() lists what was tried.',
        );
    });

    it('names an installed version outside the range and a builder that failed', function (): void {
        Packages::install(['fixture/english' => '3.1.0', 'fixture/french' => '1.0.0']);
        $failure = new LogicException('Constructor changed.');
        $discovery = new Discovery(english(), new Provider('fixture/french', '^1.0', [Greeter::class => static fn(): never => throw $failure]));

        try {
            $discovery->get(Greeter::class);
            $this->fail('Nothing was thrown.');
        } catch (NotDiscovered $exception) {
            expect($exception->getMessage())->toBe(
                'No implementation of PsrDiscovery\\Tests\\Fixtures\\Greeter was discovered. fixture/english 3.1.0 is installed, but only ^1.0 is supported. fixture/french 1.0.0 is installed but failed to build: Constructor changed. Install one, for example with `composer require fixture/english`. Supported packages: fixture/english, fixture/french. Discover::explain() lists what was tried.',
            )
                ->and($exception->getPrevious())->toBe($failure)
                ->and($exception->explanation->found)->toBeFalse()
                ->and($exception->packages)->toBe(['fixture/english', 'fixture/french'])
                ->and($exception->suggestion)->toBe('fixture/english');
        }
    });

    it('names a builder and a host that returned the wrong type', function (): void {
        Packages::install(['fixture/wrong' => '1.0.0']);
        $discovery = new Discovery(new Provider('fixture/wrong', '^1.0', [Greeter::class => static fn(): stdClass => new stdClass()]))
            ->withContainer(new HostContainer([Greeter::class => static fn(): string => 'greeter']));

        expect(fn() => $discovery->get(Greeter::class))->toThrow(
            NotDiscovered::class,
            'No implementation of PsrDiscovery\\Tests\\Fixtures\\Greeter was discovered. The container returned string, which does not implement it. fixture/wrong 1.0.0 is installed but built stdClass, which does not implement it. Install it with `composer require fixture/wrong`. Discover::explain() lists what was tried.',
        );
    });

    it('returns null from find() where get() throws', function (): void {
        Packages::install(['fixture/french' => '1.0.0']);

        expect(new Discovery(english())->find(Greeter::class))->toBeNull()
            ->and(new Discovery(french())->find(Greeter::class))->toBeInstanceOf(FrenchGreeter::class);
    });

    it('throws NotDiscovered from make() too', function (): void {
        expect(fn() => new Discovery(english())->make(Greeter::class))->toThrow(NotDiscovered::class);
    });

    it('reports a builder that resolves its own interface as a failure', function (): void {
        Packages::install(['fixture/loop' => '1.0.0']);
        $discovery = new Discovery(new Provider('fixture/loop', '^1.0', [Greeter::class => static fn(Discovery $d): Greeter => $d->get(Greeter::class)]));

        try {
            $discovery->get(Greeter::class);
            $this->fail('Nothing was thrown.');
        } catch (NotDiscovered $exception) {
            expect($exception->getPrevious())->toBeInstanceOf(NotDiscovered::class);
        }
    });
});

describe('bindings', function (): void {
    it('returns a bound instance before the host and the providers', function (): void {
        Packages::install(['fixture/english' => '1.0.0']);
        $bound = new FakeGreeter();
        $host = new HostContainer([Greeter::class => static fn(): FrenchGreeter => new FrenchGreeter()]);
        $discovery = new Discovery(english())->withContainer($host)->withBinding(Greeter::class, $bound);

        expect($discovery->get(Greeter::class))->toBe($bound)
            ->and($discovery->make(Greeter::class))->toBe($bound)
            ->and($host->calls)->toBe(0);
    });

    it('calls a bound closure once for get() and every time for make()', function (): void {
        $calls = 0;
        $discovery = new Discovery()->withBinding(Greeter::class, function (Discovery $d) use (&$calls): FakeGreeter {
            ++$calls;

            return new FakeGreeter();
        });

        expect($calls)->toBe(0)
            ->and($discovery->get(Greeter::class))->toBe($discovery->get(Greeter::class))
            ->and($discovery->make(Greeter::class))->not->toBe($discovery->get(Greeter::class))
            ->and($calls)->toBe(2);
    });

    it('lets a bound closure decorate what the next source resolves', function (): void {
        Packages::install(['fixture/english' => '1.0.0']);
        $discovery = new Discovery(english())->withBinding(Mailer::class, static fn(Discovery $d): Mailer => new Mailer($d->get(Greeter::class)))
            ->withBinding(Greeter::class, static fn(Discovery $d): Greeter => $d->get(Greeter::class));

        expect($discovery->get(Greeter::class))->toBeInstanceOf(EnglishGreeter::class);
    });

    it('rejects an instance that does not implement the interface', function (): void {
        expect(fn() => new Discovery()->withBinding(Greeter::class, new stdClass()))->toThrow(
            InvalidBinding::class,
            'The binding for PsrDiscovery\\Tests\\Fixtures\\Greeter is stdClass, which does not implement it.',
        );
    });

    it('rejects a closure that returns something that does not implement the interface', function (): void {
        $discovery = new Discovery()->withBinding(Greeter::class, static fn(): stdClass => new stdClass());

        expect(fn() => $discovery->get(Greeter::class))->toThrow(
            InvalidBinding::class,
            'The binding for PsrDiscovery\\Tests\\Fixtures\\Greeter returned stdClass, which does not implement it.',
        );
    });

    it('is a PSR-11 container exception that names the interface and the type', function (): void {
        $exception = new InvalidBinding(Greeter::class, 'stdClass');

        expect($exception)->toBeInstanceOf(ContainerExceptionInterface::class)
            ->and($exception)->toBeInstanceOf(InvalidArgumentException::class)
            ->and($exception->id)->toBe(Greeter::class)
            ->and($exception->type)->toBe('stdClass');
    });
});

describe('host container', function (): void {
    it('asks the host before the providers and never keeps what it returns', function (): void {
        Packages::install(['fixture/english' => '1.0.0']);
        $host = new HostContainer([Greeter::class => static fn(): FrenchGreeter => new FrenchGreeter()]);
        $discovery = new Discovery(english())->withContainer($host);
        $first = $discovery->get(Greeter::class);

        expect($first)->toBeInstanceOf(FrenchGreeter::class)
            ->and($discovery->get(Greeter::class))->not->toBe($first)
            ->and($host->calls)->toBe(2);
    });

    it('falls through to the providers when the host has no entry', function (): void {
        Packages::install(['fixture/english' => '1.0.0']);
        $discovery = new Discovery(english())->withContainer(new HostContainer());

        expect($discovery->get(Greeter::class))->toBeInstanceOf(EnglishGreeter::class)
            ->and($discovery->get(Greeter::class))->toBe($discovery->get(Greeter::class));
    });

    it('lets an exception from the host through', function (): void {
        Packages::install(['fixture/english' => '1.0.0']);
        $discovery = new Discovery(english())->withContainer(new HostContainer([Greeter::class => static fn(): never => throw new RuntimeException('Misconfigured.')]));

        expect(fn() => $discovery->get(Greeter::class))->toThrow(RuntimeException::class, 'Misconfigured.');
    });

    it('falls through when the host returns something that does not implement the interface', function (): void {
        Packages::install(['fixture/english' => '1.0.0']);
        $discovery = new Discovery(english())->withContainer(new HostContainer([Greeter::class => static fn(): string => 'greeter']));

        expect($discovery->get(Greeter::class))->toBeInstanceOf(EnglishGreeter::class)
            ->and($discovery->explain(Greeter::class)->attempts[0])->toEqual(new Attempt(Source::Container, Outcome::WrongType, class: 'string'));
    });

    it('skips the host while the host itself is resolving the same interface', function (): void {
        Packages::install(['fixture/english' => '1.0.0']);
        $discovery = null;
        $host = new HostContainer([Greeter::class => static function () use (&$discovery): Greeter {
            return $discovery->get(Greeter::class);
        }]);
        $discovery = new Discovery(english())->withContainer($host);

        expect($discovery->get(Greeter::class))->toBeInstanceOf(EnglishGreeter::class)
            ->and($host->calls)->toBe(1);
    });
});

describe('detaching the host container', function (): void {
    it('detaches the container it is given', function (): void {
        Packages::install(['fixture/english' => '1.0.0']);
        $host = new HostContainer([Greeter::class => static fn(): FrenchGreeter => new FrenchGreeter()]);

        expect(new Discovery(english())->withContainer($host)->withoutContainer($host)->get(Greeter::class))->toBeInstanceOf(EnglishGreeter::class);
    });

    it('keeps another container, and what it has built, when given a different one', function (): void {
        Packages::install(['fixture/english' => '1.0.0']);
        $discovery = new Discovery(english())->withContainer(new HostContainer([Mailer::class => static fn(): Mailer => new Mailer(new FakeGreeter())]));
        $greeter = $discovery->get(Greeter::class);

        $kept = $discovery->withoutContainer(new HostContainer());

        expect($kept)->toBe($discovery)
            ->and($kept->get(Greeter::class))->toBe($greeter);
    });

    it('detaches whatever is attached when given nothing', function (): void {
        Packages::install(['fixture/english' => '1.0.0']);
        $discovery = new Discovery(english())->withContainer(new HostContainer([Greeter::class => static fn(): FrenchGreeter => new FrenchGreeter()]));

        expect($discovery->withoutContainer()->get(Greeter::class))->toBeInstanceOf(EnglishGreeter::class);
    });
});

describe('PSR-11', function (): void {
    it('is a container', function (): void {
        expect(new Discovery())->toBeInstanceOf(ContainerInterface::class)
            ->and(new NotDiscovered(new PsrDiscovery\Explanation(Greeter::class, []), []))->toBeInstanceOf(NotFoundExceptionInterface::class);
    });

    it('answers has() from bindings, the host and installed providers without building anything', function (): void {
        Packages::install(['fixture/english' => '1.0.0']);
        $built = 0;
        $counting = new Provider('fixture/english', '^1.0', [Greeter::class => function () use (&$built): EnglishGreeter {
            ++$built;

            return new EnglishGreeter();
        }]);
        $host = new HostContainer([Mailer::class => static fn(): Mailer => new Mailer(new FakeGreeter())]);

        expect(new Discovery($counting)->has(Greeter::class))->toBeTrue()
            ->and(new Discovery(french())->has(Greeter::class))->toBeFalse()
            ->and(new Discovery()->withContainer($host)->has(Mailer::class))->toBeTrue()
            ->and(new Discovery()->withContainer($host)->has(Greeter::class))->toBeFalse()
            ->and(new Discovery()->withBinding(Greeter::class, new FakeGreeter())->has(Greeter::class))->toBeTrue()
            ->and($built)->toBe(0)
            ->and($host->calls)->toBe(0);
    });
});

describe('immutability', function (): void {
    it('returns a new engine from every with method and leaves the original alone', function (): void {
        Packages::install(['fixture/english' => '1.0.0', 'fixture/french' => '1.0.0']);
        $original = new Discovery(english(), french());
        $shared = $original->get(Greeter::class);
        $changed = $original->withPreferred('fixture/french');

        expect($changed)->not->toBe($original)
            ->and($changed->get(Greeter::class))->toBeInstanceOf(FrenchGreeter::class)
            ->and($original->get(Greeter::class))->toBe($shared)
            ->and($original->withBinding(Greeter::class, new FakeGreeter())->get(Greeter::class))->toBeInstanceOf(FakeGreeter::class)
            ->and($original->get(Greeter::class))->toBe($shared);
    });
});

describe('explain', function (): void {
    it('lists the providers it tried up to the one it selected', function (): void {
        Packages::install(['fixture/english' => '2.0.0', 'fixture/french' => '1.4.0']);
        $explanation = new Discovery(english(), french(), new Provider('fixture/other', '^1.0', [Greeter::class => static fn(): FakeGreeter => new FakeGreeter()]))->explain(Greeter::class);

        expect($explanation->id)->toBe(Greeter::class)
            ->and($explanation->found)->toBeTrue()
            ->and($explanation->source)->toBe(Source::Provider)
            ->and($explanation->package)->toBe('fixture/french')
            ->and($explanation->class)->toBe(FrenchGreeter::class)
            ->and($explanation->attempts)->toEqual([
                new Attempt(Source::Provider, Outcome::Unsatisfied, 'fixture/english', '^1.0', '2.0.0'),
                new Attempt(Source::Provider, Outcome::Selected, 'fixture/french', '^1.0', '1.4.0', FrenchGreeter::class),
            ]);
    });

    it('names the version of a package that another package replaces', function (): void {
        Packages::install(['fixture/french' => '1.0.0'], ['fixture/english' => 'v2.3.1', 'fixture/other' => 'v1.4.0']);
        $other = new Provider('fixture/other', '^1.0', [Greeter::class => static fn(): FakeGreeter => new FakeGreeter()]);
        $discovery = new Discovery(english(), $other, french());

        expect($discovery->explain(Greeter::class)->attempts)->toEqual([
            new Attempt(Source::Provider, Outcome::Unsatisfied, 'fixture/english', '^1.0', 'v2.3.1'),
            new Attempt(Source::Provider, Outcome::Selected, 'fixture/other', '^1.0', 'v1.4.0', FakeGreeter::class),
        ])
            ->and((string) $discovery->explain(Greeter::class))->toBe(implode("\n", [
                Greeter::class . ': ' . FakeGreeter::class . ' from fixture/other v1.4.0',
                '  - fixture/english ^1.0: v2.3.1 is installed, outside the supported range',
                '  - fixture/other ^1.0: selected, v1.4.0 installed',
            ]));
    });

    it('lists testing providers as testing only while testing is off', function (): void {
        $explanation = new Discovery(english(), fakeProvider())->explain(Greeter::class);

        expect($explanation->found)->toBeFalse()
            ->and($explanation->source)->toBeNull()
            ->and($explanation->package)->toBeNull()
            ->and($explanation->class)->toBeNull()
            ->and($explanation->attempts)->toEqual([
                new Attempt(Source::Provider, Outcome::NotInstalled, 'fixture/english', '^1.0'),
                new Attempt(Source::Provider, Outcome::TestingOnly, 'fixture/fake', '^1.0'),
            ]);
    });

    it('names the host when it answered and when it had nothing', function (): void {
        Packages::install(['fixture/english' => '1.0.0']);
        $host = new HostContainer([Greeter::class => static fn(): FrenchGreeter => new FrenchGreeter()]);

        expect(new Discovery(english())->withContainer($host)->explain(Greeter::class)->attempts)->toEqual([
            new Attempt(Source::Container, Outcome::Selected, class: FrenchGreeter::class),
        ])
            ->and(new Discovery(english())->withContainer(new HostContainer())->explain(Greeter::class)->attempts)->toEqual([
                new Attempt(Source::Container, Outcome::Missing),
                new Attempt(Source::Provider, Outcome::Selected, 'fixture/english', '^1.0', '1.0.0', EnglishGreeter::class),
            ]);
    });

    it('names a binding', function (): void {
        $explanation = new Discovery(english())->withBinding(Greeter::class, new FakeGreeter())->explain(Greeter::class);

        expect($explanation->source)->toBe(Source::Binding)
            ->and($explanation->attempts)->toEqual([new Attempt(Source::Binding, Outcome::Selected, class: FakeGreeter::class)]);
    });

    it('reads as a list of attempts', function (): void {
        Packages::install(['fixture/english' => '2.0.0', 'fixture/broken' => '1.0.0', 'fixture/wrong' => '1.0.0']);
        $discovery = new Discovery(
            english(),
            new Provider('fixture/broken', '^1.0', [Greeter::class => static fn(): never => throw new LogicException('Constructor changed.')]),
            new Provider('fixture/wrong', '^1.0', [Greeter::class => static fn(): stdClass => new stdClass()]),
            french(),
            fakeProvider(),
        )->withContainer(new HostContainer());

        expect((string) $discovery->explain(Greeter::class))->toBe(implode("\n", [
            'PsrDiscovery\\Tests\\Fixtures\\Greeter: not discovered',
            '  - container: not bound',
            '  - fixture/english ^1.0: 2.0.0 is installed, outside the supported range',
            '  - fixture/broken ^1.0: failed to build: Constructor changed.',
            '  - fixture/wrong ^1.0: built stdClass, which does not implement it',
            '  - fixture/french ^1.0: not installed',
            '  - fixture/fake ^1.0: used only while testing is on',
        ]))
            ->and((string) new Discovery(french())->withBinding(Greeter::class, new FakeGreeter())->explain(Greeter::class))->toBe(implode("\n", [
                'PsrDiscovery\\Tests\\Fixtures\\Greeter: PsrDiscovery\\Tests\\Fixtures\\FakeGreeter',
                '  - binding: selected',
            ]));
    });

    it('describes a host that returned the wrong type and one that answered', function (): void {
        Packages::install(['fixture/french' => '1.0.0']);
        $wrong = new Discovery(french())->withContainer(new HostContainer([Greeter::class => static fn(): string => 'greeter']));
        $right = new Discovery()->withContainer(new HostContainer([Greeter::class => static fn(): FakeGreeter => new FakeGreeter()]));

        expect((string) $wrong->explain(Greeter::class))->toBe(implode("\n", [
            'PsrDiscovery\\Tests\\Fixtures\\Greeter: PsrDiscovery\\Tests\\Fixtures\\FrenchGreeter from fixture/french 1.0.0',
            '  - container: returned string, which does not implement it',
            '  - fixture/french ^1.0: selected, 1.0.0 installed',
        ]))
            ->and((string) $right->explain(Greeter::class))->toBe(implode("\n", [
                'PsrDiscovery\\Tests\\Fixtures\\Greeter: PsrDiscovery\\Tests\\Fixtures\\FakeGreeter',
                '  - container: selected',
            ]));
    });
});
