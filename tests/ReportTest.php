<?php

declare(strict_types=1);

use Psr\Cache\CacheItemPoolInterface;
use Psr\Clock\ClockInterface;
use Psr\EventDispatcher\EventDispatcherInterface;
use Psr\Http\Client\ClientInterface;
use Psr\Log\LoggerInterface;
use Psr\Log\NullLogger;
use PsrDiscovery\Discover;
use PsrDiscovery\Discovery;
use PsrDiscovery\Internal\Cli;
use PsrDiscovery\Internal\Report;
use PsrDiscovery\Provider;
use PsrDiscovery\Tests\Fixtures\EnglishGreeter;
use PsrDiscovery\Tests\Fixtures\FrozenClock;
use PsrDiscovery\Tests\Fixtures\Greeter;
use PsrDiscovery\Tests\Fixtures\HostContainer;
use PsrDiscovery\Tests\Fixtures\Packages;

function reportEngine(Provider ...$providers): Discovery
{
    return Closure::bind(fn(): Discovery => $this->configure(builds: [], hints: []), new Discovery(...$providers), Discovery::class)();
}

function reportApplication(): Discovery
{
    Packages::install(['fixture/logger' => '1.2.0', 'fixture/broken' => '2.0.0']);

    return reportEngine(
        new Provider('fixture/logger', '^1.0', [LoggerInterface::class => static fn(): NullLogger => new NullLogger()]),
        new Provider('fixture/cache', '^1.0', [CacheItemPoolInterface::class => static fn(): never => throw new LogicException('Never built.')]),
        new Provider('fixture/client', '^1.0', [ClientInterface::class => static fn(): never => throw new LogicException('Never built.')]),
        new Provider('fixture/broken', '^1.0', [ClientInterface::class => static fn(): never => throw new LogicException('Never built.')]),
    )
        ->withBinding(ClockInterface::class, new FrozenClock())
        ->withContainer(new HostContainer([EventDispatcherInterface::class => static fn(): object => new class implements EventDispatcherInterface {
            public function dispatch(object $event): object
            {
                return $event;
            }
        }]));
}

const REPORT_NOTE = "\nEach line is what Discover returns in this process. The instances were built to name them.";

afterEach(function (): void {
    Packages::restore();
});

describe('report', function (): void {
    it('has a line for every shortcut of Discover', function (): void {
        $shortcuts = [];

        foreach (new ReflectionClass(Discover::class)->getMethods(ReflectionMethod::IS_STATIC) as $method) {
            $type = $method->getReturnType();

            if ($method->isPublic() && 0 === $method->getNumberOfParameters() && $type instanceof ReflectionNamedType && str_starts_with($type->getName(), 'Psr\\')) {
                $shortcuts[$method->getName()] = $type->getName();
            }
        }

        ksort($shortcuts);

        expect(Report::SHORTCUTS)->toBe($shortcuts)->toHaveCount(13);
    });

    it('says what each shortcut returns and where it comes from', function (): void {
        $dispatcher = EventDispatcherInterface::class . '@anonymous';

        expect(Report::of(reportApplication())->text())->toBe(implode("\n", [
            'cache                     not discovered: composer require fixture/cache',
            'clock                     ' . str_pad(FrozenClock::class, strlen($dispatcher)) . '  a binding',
            'container                 not discovered: bind an instance or attach a container that has one',
            'eventDispatcher           ' . $dispatcher . '  the container',
            'httpClient                not discovered: fixture/broken 2.0.0 is installed, but only ^1.0 is supported',
            'httpRequestFactory        not discovered: bind an instance or attach a container that has one',
            'httpResponseFactory       not discovered: bind an instance or attach a container that has one',
            'httpServerRequestFactory  not discovered: bind an instance or attach a container that has one',
            'httpStreamFactory         not discovered: bind an instance or attach a container that has one',
            'httpUploadedFileFactory   not discovered: bind an instance or attach a container that has one',
            'httpUriFactory            not discovered: bind an instance or attach a container that has one',
            'logger                    ' . str_pad(NullLogger::class, strlen($dispatcher)) . '  fixture/logger 1.2.0',
            'simpleCache               not discovered: bind an instance or attach a container that has one',
        ]) . "\n" . REPORT_NOTE);
    });

    it('adds what was tried when it is verbose', function (): void {
        expect(Report::of(reportApplication(), 'httpClient')->text(true))->toBe(implode("\n", [
            'httpClient  not discovered: fixture/broken 2.0.0 is installed, but only ^1.0 is supported',
            '    - container: not bound',
            '    - fixture/client ^1.0: not installed',
            '    - fixture/broken ^1.0: 2.0.0 is installed, outside the supported range',
        ]) . "\n" . REPORT_NOTE)
            ->and(Report::of(reportApplication(), 'logger')->text(true))->toBe(implode("\n", [
                'logger  ' . NullLogger::class . '  fixture/logger 1.2.0',
                '    - container: not bound',
                '    - fixture/logger ^1.0: selected, 1.2.0 installed',
            ]) . "\n" . REPORT_NOTE);
    });

    it('takes a shortcut, an interface or any other id', function (string $name, string $line): void {
        Packages::install(['fixture/english' => '1.0.0']);
        $discovery = reportEngine(new Provider('fixture/english', '^1.0', [Greeter::class => static fn(): EnglishGreeter => new EnglishGreeter()]))->withBinding(ClockInterface::class, new FrozenClock());

        expect(Report::of($discovery, $name)->text())->toBe($line . "\n" . REPORT_NOTE);
    })->with([
        'a shortcut' => ['clock', 'clock  ' . FrozenClock::class . '  a binding'],
        'a shortcut in another case' => ['CLOCK', 'clock  ' . FrozenClock::class . '  a binding'],
        'its interface' => [ClockInterface::class, 'clock  ' . FrozenClock::class . '  a binding'],
        'its interface with a leading backslash' => ['\\' . ClockInterface::class, 'clock  ' . FrozenClock::class . '  a binding'],
        'an interface of the application' => [Greeter::class, Greeter::class . '  ' . EnglishGreeter::class . '  fixture/english 1.0.0'],
    ]);

    it('fails only when the one it was asked for is not discovered', function (): void {
        expect(Report::of(reportApplication())->code())->toBe(0)
            ->and(Report::of(reportApplication(), 'logger')->code())->toBe(0)
            ->and(Report::of(reportApplication(), 'httpClient')->code())->toBe(1);
    });

    it('refuses a name that is neither a shortcut nor a class or interface', function (): void {
        expect(static fn(): Report => Report::of(reportApplication(), 'mailer'))->toThrow(
            InvalidArgumentException::class,
            '"mailer" is not a shortcut, an interface or a class. The shortcuts are cache, clock, container, eventDispatcher, httpClient, httpRequestFactory, httpResponseFactory, httpServerRequestFactory, httpStreamFactory, httpUploadedFileFactory, httpUriFactory, logger and simpleCache.',
        );
    });

    it('shows what the container threw and carries on', function (): void {
        $discovery = reportEngine()->withContainer(new HostContainer([LoggerInterface::class => static fn(): never => throw new RuntimeException('The channel is not configured.')]));
        $report = Report::of($discovery);

        expect($report->text())->toContain("logger                    failed: RuntimeException: The channel is not configured.\n")
            ->and($report->text())->toContain("simpleCache               not discovered")
            ->and(Report::of($discovery, 'logger')->code())->toBe(1);
    });

    it('says why an installed package or the container did not answer', function (Discovery $discovery, string $advice): void {
        Packages::install(['fixture/logger' => '1.2.0']);

        expect(Report::of($discovery, 'logger')->text())->toBe("logger  not discovered: {$advice}\n" . REPORT_NOTE);
    })->with([
        'a builder that throws' => [
            fn(): Discovery => reportEngine(new Provider('fixture/logger', '^1.0', [LoggerInterface::class => static fn(): never => throw new LogicException("It needs a channel.\nSet one first.")])),
            'fixture/logger 1.2.0 failed to build: It needs a channel',
        ],
        'a builder that returns something else' => [
            fn(): Discovery => reportEngine(new Provider('fixture/logger', '^1.0', [LoggerInterface::class => static fn(): object => new FrozenClock()])),
            'fixture/logger 1.2.0 built ' . FrozenClock::class . ', which does not implement it',
        ],
        'a container that returns something else' => [
            fn(): Discovery => reportEngine()->withContainer(new HostContainer([LoggerInterface::class => static fn(): object => new FrozenClock()])),
            'the container returned ' . FrozenClock::class . ', which does not implement it',
        ],
        'what failed before what is not installed' => [
            fn(): Discovery => reportEngine(
                new Provider('fixture/missing', '^1.0', [LoggerInterface::class => static fn(): never => throw new LogicException('Never built.')]),
                new Provider('fixture/logger', '^9.0', [LoggerInterface::class => static fn(): never => throw new LogicException('Never built.')]),
            ),
            'fixture/logger 1.2.0 is installed, but only ^9.0 is supported',
        ],
    ]);

    it('advises the package that fits what is installed', function (): void {
        Packages::install(['fixture/framework' => '2.0.0']);
        $entry = static fn(string $package, array $with): array => ['package' => $package, 'constraint' => '^1.0', 'build' => 'strval', 'testing' => false, 'bounds' => [['1.0.0.0-dev', '>=', '2.0.0.0-dev', '<']], 'with' => $with];
        $discovery = Closure::bind(fn(): Discovery => $this->configure(builds: [CacheItemPoolInterface::class => [$entry('fixture/first', []), $entry('fixture/second', ['fixture/framework'])]], hints: []), new Discovery(), Discovery::class)();

        expect(Report::of($discovery, 'cache')->text())->toBe("cache  not discovered: composer require fixture/second\n" . REPORT_NOTE);
    });

    it('says which installed package needs configuration', function (): void {
        Packages::install(['fixture/unconfigured' => '3.1.0']);
        $discovery = Closure::bind(fn(): Discovery => $this->configure(builds: [], hints: [LoggerInterface::class => [['package' => 'fixture/unconfigured', 'constraint' => '^3.0', 'bounds' => [['3.0.0.0-dev', '>=', '4.0.0.0-dev', '<']]]]]), new Discovery(), Discovery::class)();

        expect(Report::of($discovery, 'logger')->text())->toBe('logger  not discovered: fixture/unconfigured 3.1.0 is installed but needs configuration' . "\n" . REPORT_NOTE);
    });

    it('names a package that failed before one that needs configuration', function (): void {
        Packages::install(['fixture/unconfigured' => '3.1.0', 'fixture/logger' => '1.2.0']);
        $provider = new Provider('fixture/logger', '^1.0', [LoggerInterface::class => static fn(): never => throw new LogicException('It needs a channel.')]);
        $discovery = Closure::bind(fn(): Discovery => $this->configure(builds: [], hints: [LoggerInterface::class => [['package' => 'fixture/unconfigured', 'constraint' => '^3.0', 'bounds' => [['3.0.0.0-dev', '>=', '4.0.0.0-dev', '<']]]]]), new Discovery($provider), Discovery::class)();

        expect(Report::of($discovery, 'logger')->text())->toBe('logger  not discovered: fixture/logger 1.2.0 failed to build: It needs a channel' . "\n" . REPORT_NOTE);
    });

    it('prints the same as JSON', function (): void {
        expect(json_decode(Report::of(reportApplication(), 'logger')->json(), true))->toBe([[
            'shortcut' => 'logger',
            'interface' => LoggerInterface::class,
            'class' => NullLogger::class,
            'origin' => 'fixture/logger 1.2.0',
            'advice' => null,
            'error' => null,
            'attempts' => ['container: not bound', 'fixture/logger ^1.0: selected, 1.2.0 installed'],
        ]])
            ->and(json_decode(Report::of(reportApplication(), 'httpClient')->json(), true)[0])->toMatchArray([
                'class' => null,
                'origin' => null,
                'advice' => 'fixture/broken 2.0.0 is installed, but only ^1.0 is supported',
            ])
            ->and(json_decode(Report::of(reportApplication())->json(), true))->toHaveCount(13);
    });
});

describe('cli', function (): void {
    it('explains every shortcut, or one of them', function (): void {
        expect(Cli::run(['explain'], reportApplication()))->toBe([0, Cli::OUTSIDE . "\n\n" . Report::of(reportApplication())->text()])
            ->and(Cli::run(['explain', 'logger'], reportApplication()))->toBe([0, Cli::OUTSIDE . "\n\n" . Report::of(reportApplication(), 'logger')->text()])
            ->and(Cli::run(['explain', 'httpClient'], reportApplication())[0])->toBe(1);
    });

    it('takes the options before or after the name', function (array $arguments, bool $verbose): void {
        expect(Cli::run($arguments, reportApplication()))->toBe([0, Cli::OUTSIDE . "\n\n" . Report::of(reportApplication(), 'logger')->text($verbose)]);
    })->with([
        [['explain', 'logger', '-v'], true],
        [['explain', '--verbose', 'logger'], true],
        [['explain', 'logger'], false],
    ]);

    it('prints JSON alone', function (): void {
        expect(Cli::run(['explain', 'logger', '--json'], reportApplication()))->toBe([0, Report::of(reportApplication(), 'logger')->json()]);
    });

    it('takes its arguments from what PHP was started with', function (mixed $argv, array $arguments): void {
        expect(Cli::arguments($argv))->toBe($arguments);
    })->with([
        [['vendor/bin/psr-discovery', 'explain', '-v'], ['explain', '-v']],
        [['vendor/bin/psr-discovery'], []],
        [[3 => 'psr-discovery', 7 => 'explain', 9 => 12], ['explain']],
        [null, []],
    ]);

    it('prints how it is used', function (array $arguments): void {
        expect(Cli::run($arguments, reportApplication()))->toBe([0, Cli::USAGE]);
    })->with([[[]], [['help']], [['--help']], [['-h']], [['explain', '--help']]]);

    it('refuses what it does not know', function (array $arguments, string $message): void {
        expect(Cli::run($arguments, reportApplication()))->toBe([2, $message . "\n\n" . Cli::USAGE]);
    })->with([
        [['frobnicate'], 'There is no command "frobnicate".'],
        [['explain', '--loud'], 'There is no option "--loud".'],
        [['explain', 'logger', 'clock'], 'Name one shortcut or interface, or none.'],
        [['explain', 'mailer'], '"mailer" is not a shortcut, an interface or a class. The shortcuts are cache, clock, container, eventDispatcher, httpClient, httpRequestFactory, httpResponseFactory, httpServerRequestFactory, httpStreamFactory, httpUploadedFileFactory, httpUriFactory, logger and simpleCache.'],
    ]);
});

describe('binary', function (): void {
    it('runs with the autoloader of the project it is installed in', function (): void {
        $binary = dirname(__DIR__) . '/bin/psr-discovery';
        $run = static function (string ...$arguments) use ($binary): array {
            $process = proc_open([PHP_BINARY, $binary, ...$arguments], [1 => ['pipe', 'w'], 2 => ['pipe', 'w']], $pipes);
            $output = [stream_get_contents($pipes[1]), stream_get_contents($pipes[2])];

            return [proc_close($process), ...$output];
        };

        [$code, $output] = $run('explain', '--json');
        [$unknown, $nothing, $errors] = $run('frobnicate');

        expect($code)->toBe(0)
            ->and(array_column(json_decode((string) $output, true), 'shortcut'))->toBe(array_keys(Report::SHORTCUTS))
            ->and($unknown)->toBe(2)
            ->and($nothing)->toBe('')
            ->and($errors)->toContain('There is no command "frobnicate".')
            ->and(is_executable($binary))->toBeTrue();
    });

    it('sends what PHP reports to the error stream, so the report stays readable', function (): void {
        $process = proc_open([PHP_BINARY, '-d', 'display_errors=1', '-d', 'error_reporting=-1', __DIR__ . '/Fixtures/bin/proxy.php', 'explain', '--json'], [1 => ['pipe', 'w'], 2 => ['pipe', 'w']], $pipes);
        [$output, $errors] = [stream_get_contents($pipes[1]), stream_get_contents($pipes[2])];

        expect(proc_close($process))->toBe(0)
            ->and(str_starts_with((string) $output, '['))->toBeTrue()
            ->and(array_column(json_decode((string) $output, true), 'shortcut'))->toBe(array_keys(Report::SHORTCUTS))
            ->and($errors)->toContain('A dependency is deprecated.');
    });
});
