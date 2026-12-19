<?php

declare(strict_types=1);

use Composer\InstalledVersions;
use Psr\Cache\CacheItemPoolInterface;
use Psr\Clock\ClockInterface;
use Psr\Container\ContainerInterface;
use Psr\EventDispatcher\EventDispatcherInterface;
use Psr\Http\Client\ClientInterface;
use Psr\Log\LoggerInterface;
use Psr\Log\NullLogger;
use PsrDiscovery\Discover;
use PsrDiscovery\Discovery;
use PsrDiscovery\Internal\Bootstrap;
use PsrDiscovery\Internal\Cli;
use PsrDiscovery\Provider;
use PsrDiscovery\Report;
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

/**
 * @param list<string> $arguments
 *
 * @return array{int, string, string}
 */
function reportCli(array $arguments, ?string $root = null): array
{
    return Cli::run($arguments, static fn(): Discovery => reportApplication(), $root);
}

function reportBootstrap(string $name): string
{
    return __DIR__ . "/Fixtures/bootstrap/{$name}";
}

function reportOutside(): string
{
    return Cli::outside(InstalledVersions::isInstalled(...));
}

afterEach(function (): void {
    Packages::restore();
    Discover::reset();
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
        expect(reportCli(['explain']))->toBe([0, reportOutside() . "\n\n" . Report::of(reportApplication())->text(), ''])
            ->and(reportCli(['explain', 'logger']))->toBe([0, reportOutside() . "\n\n" . Report::of(reportApplication(), 'logger')->text(), ''])
            ->and(reportCli(['explain', 'httpClient'])[0])->toBe(1);
    });

    it('takes the options before or after the name', function (array $arguments, bool $verbose): void {
        expect(reportCli($arguments))->toBe([0, reportOutside() . "\n\n" . Report::of(reportApplication(), 'logger')->text($verbose), '']);
    })->with([
        [['explain', 'logger', '-v'], true],
        [['explain', '--verbose', 'logger'], true],
        [['explain', 'logger'], false],
    ]);

    it('prints JSON alone', function (): void {
        expect(reportCli(['explain', 'logger', '--json']))->toBe([0, Report::of(reportApplication(), 'logger')->json(), '']);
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
        expect(reportCli($arguments))->toBe([0, Cli::USAGE, '']);
    })->with([[[]], [['help']], [['--help']], [['-h']], [['explain', '--help']], [['explain', '-b', '--help']]]);

    it('refuses what it does not know', function (array $arguments, string $message): void {
        expect(reportCli($arguments))->toBe([2, $message . "\n\n" . Cli::USAGE, '']);
    })->with([
        [['frobnicate'], 'There is no command "frobnicate".'],
        [['explain', '--loud'], 'There is no option "--loud".'],
        [['explain', 'logger', 'clock'], 'Name one shortcut or interface, or none.'],
        [['explain', 'mailer'], '"mailer" is not a shortcut, an interface or a class. The shortcuts are cache, clock, container, eventDispatcher, httpClient, httpRequestFactory, httpResponseFactory, httpServerRequestFactory, httpStreamFactory, httpUploadedFileFactory, httpUriFactory, logger and simpleCache.'],
        [['explain', '--bootstrap'], 'Name the file after --bootstrap.'],
        [['explain', '--bootstrap='], 'Name the file after --bootstrap.'],
        [['explain', '-b', '--json'], 'Name the file after --bootstrap.'],
        [['explain', '--no-bootstrap', '-b', 'app.php'], '--bootstrap and --no-bootstrap exclude each other.'],
    ]);

    it('names the console of the framework that is installed, or how to boot the application', function (array $installed, string $advice): void {
        expect(Cli::outside(static fn(string $package): bool => in_array($package, $installed, true)))
            ->toBe("This runs outside your application, so no container is attached: it shows what the installed packages provide.\n" . $advice);
    })->with([
        [[], 'Boot the application with --bootstrap=<file> to see what it gets.'],
        [['guzzlehttp/guzzle'], 'Boot the application with --bootstrap=<file> to see what it gets.'],
        [['laravel/framework'], 'Laravel is installed: php artisan psr-discovery:explain shows what the application gets.'],
        [['guzzlehttp/guzzle', 'symfony/framework-bundle'], 'Symfony is installed: bin/console psr-discovery:explain shows what the application gets.'],
        [['symfony/framework-bundle', 'laravel/framework'], 'Laravel is installed: php artisan psr-discovery:explain shows what the application gets.'],
        [['yiisoft/yii-console', 'yiisoft/di'], 'Yii is installed: ./yii psr-discovery:explain shows what the application gets.'],
        [['psr-discovery/cakephp', 'cakephp/cakephp'], 'CakePHP is installed: bin/cake psr-discovery explain shows what the application gets.'],
        [['cakephp/cakephp'], 'Boot the application with --bootstrap=<file> to see what it gets.'],
        [['psr-discovery/drupal', 'drupal/core'], 'Drupal is installed: drush psr-discovery:explain, or dr psr-discovery:explain from Drupal 11.4, shows what the application gets.'],
        [['drupal/core', 'drush/drush'], 'Boot the application with --bootstrap=<file> to see what it gets.'],
        [['yiisoft/yii-console', 'symfony/framework-bundle'], 'Symfony is installed: bin/console psr-discovery:explain shows what the application gets.'],
    ]);
});

describe('bootstrap', function (): void {
    it('boots the application and explains what it attached', function (array $arguments): void {
        $file = reportBootstrap('attaches.php');
        $result = Cli::run(['explain', 'logger', ...str_replace('{file}', $file, $arguments)], Discover::discovery(...));

        expect($result)->toBe([0, "Booted with {$file}: a container is attached, so this shows what the application gets.\n\nlogger  Psr\\Log\\NullLogger  the container\n" . REPORT_NOTE, '']);
    })->with([[['--bootstrap={file}']], [['--bootstrap', '{file}']], [['-b', '{file}']], [['-b', 'ignored.php', '--bootstrap={file}']]]);

    it('takes a path from the working directory, or with a scheme', function (string $named): void {
        $directory = (string) getcwd();
        chdir(__DIR__ . '/Fixtures');

        try {
            $result = Cli::run(['explain', 'logger', '-b', $named], Discover::discovery(...));
        } finally {
            chdir($directory);
        }

        expect($result[0])->toBe(0)
            ->and($result[1])->toStartWith("Booted with {$named}: a container is attached, so this shows what the application gets.\n\n");
    })->with(['bootstrap/attaches.php', 'file://' . __DIR__ . '/Fixtures/bootstrap/attaches.php']);

    it('explains the engine the file returns, without asking the facade', function (): void {
        $file = reportBootstrap('engine.php');
        $result = Cli::run(['explain', 'logger', '-b', $file], static fn(): never => throw new LogicException('The facade is not asked.'));

        expect($result)->toBe([0, "Booted with {$file}: this explains the engine it returned.\n\nlogger  Psr\\Log\\NullLogger  a binding\n" . REPORT_NOTE, '']);
    });

    it('says so when nothing is attached afterwards, and what the file returned', function (string $name, string $advice): void {
        $file = reportBootstrap($name);
        $result = Cli::run(['explain', 'clock', '-b', $file], static fn(): Discovery => reportEngine());

        expect($result)->toBe([1, "Booted with {$file}, but no container is attached afterwards: this shows what the installed packages provide.\n{$advice}\n\n" . Report::of(reportEngine(), 'clock')->text(), '']);
    })->with([
        ['container.php', 'It returned a PsrDiscovery\Tests\Fixtures\HostContainer. Pass that to Discover::attach() where the application builds it.'],
        ['closure.php', 'It returned a closure, which is not called. Name a file that boots the application.'],
        ['nothing.php', "Call Discover::attach() with the application's container where it is built."],
    ]);

    it('takes a container that throws for an attached one', function (): void {
        $file = reportBootstrap('nothing.php');
        $container = new class implements ContainerInterface {
            public function get(string $id): never
            {
                throw new RuntimeException('The container is not built.');
            }

            public function has(string $id): never
            {
                throw new RuntimeException('The container is not built.');
            }
        };
        $result = Cli::run(['explain', 'logger', '-b', $file], static fn(): Discovery => reportEngine()->withContainer($container));

        expect($result[1])->toStartWith("Booted with {$file}: a container is attached, so this shows what the application gets.\n\nlogger  failed: RuntimeException: The container is not built.");
    });

    it('sends what the file prints to the error stream, and closes the buffers it left open', function (): void {
        $level = ob_get_level();
        [$code, $output, $errors] = Cli::run(['explain', 'logger', '--json', '-b', reportBootstrap('prints.php')], Discover::discovery(...));

        expect($code)->toBe(0)
            ->and(array_column(json_decode($output, true), 'class'))->toBe([NullLogger::class])
            ->and($errors)->toBe("Booting.\nBooted.\n")
            ->and(ob_get_level())->toBe($level);
    });

    it('fails with a file that does not exist or that throws', function (): void {
        $missing = reportBootstrap('missing.php');
        $throws = reportBootstrap('throws.php');

        expect(Cli::run(['explain', '-b', $missing], Discover::discovery(...)))->toBe([2, "The bootstrap {$missing} does not exist.", ''])
            ->and(Cli::run(['explain', '-b', $throws], Discover::discovery(...)))->toBe([2, "The bootstrap {$throws} failed with RuntimeException in {$throws}:7: The application does not boot.", "Half a page.\n"]);
    });

    it('keeps what the file printed when the name is refused', function (): void {
        [$code, $output, $errors] = Cli::run(['explain', 'mailer', '-b', reportBootstrap('prints.php')], Discover::discovery(...));

        expect($code)->toBe(2)
            ->and($output)->toStartWith('"mailer" is not a shortcut, an interface or a class.')
            ->and($errors)->toBe("Booting.\nBooted.\n");
    });

    it('boots with the file the root manifest names', function (): void {
        $root = reportBootstrap('configured');

        expect(Bootstrap::configured($root))->toBe('boot/app.php')
            ->and(Bootstrap::configured($root . '/'))->toBe('boot/app.php')
            ->and(Cli::run(['explain', 'logger'], Discover::discovery(...), $root))
            ->toBe([0, "Booted with boot/app.php: a container is attached, so this shows what the application gets.\n\nlogger  Psr\\Log\\NullLogger  the container\n" . REPORT_NOTE, '']);
    });

    it('lets the option win over the manifest, and leaves the application alone when asked to', function (): void {
        $root = reportBootstrap('configured');
        $engine = reportBootstrap('engine.php');

        expect(Cli::run(['explain', 'logger', '-b', $engine], Discover::discovery(...), $root)[1])->toStartWith("Booted with {$engine}: this explains the engine it returned.")
            ->and(reportCli(['explain', 'logger', '--no-bootstrap'], $root))->toBe([0, reportOutside() . "\n\n" . Report::of(reportApplication(), 'logger')->text(), '']);
    });

    it('reads no bootstrap from a manifest that names none', function (string $root): void {
        expect(Bootstrap::configured(reportBootstrap($root)))->toBeNull()
            ->and(reportCli(['explain', 'logger'], reportBootstrap($root)))->toBe([0, reportOutside() . "\n\n" . Report::of(reportApplication(), 'logger')->text(), '']);
    })->with(['plain', 'malformed', 'nowhere']);

    it('refuses a manifest whose bootstrap is not a path', function (string $root): void {
        expect(reportCli(['explain'], reportBootstrap($root)))->toBe([2, 'extra.psr-discovery.bootstrap in composer.json has to name a PHP file.', '']);
    })->with(['invalid', 'empty']);

    it('gives the file nothing of its own scope', function (): void {
        expect(Bootstrap::run(reportBootstrap('scope.php'), ''))->toBe([['file'], '', null])
            ->and(Bootstrap::run('scope.php', reportBootstrap('')))->toBe([['file'], '', null])
            ->and(Bootstrap::run('scope.php', __DIR__ . '/Fixtures/bootstrap'))->toBe([['file'], '', null]);
    });

    it('reports a file that ends the process, with what it printed', function (): void {
        $file = reportBootstrap('interrupts.php');
        $level = ob_get_level();

        expect(Bootstrap::interrupted())->toBeNull()
            ->and(Bootstrap::run($file, ''))->toBe([1, '', null])
            ->and($GLOBALS['psrDiscoveryInterrupted'])->toBe(["Half a page.\nThe bootstrap {$file} ended the process before anything was explained. Name a file that boots the application without running it.", null])
            ->and(Bootstrap::interrupted())->toBeNull()
            ->and(ob_get_level())->toBe($level);

        unset($GLOBALS['psrDiscoveryInterrupted']);
    });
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

    it('boots the application, and keeps what the bootstrap prints out of the report', function (): void {
        $process = proc_open([PHP_BINARY, dirname(__DIR__) . '/bin/psr-discovery', 'explain', 'logger', '--json', '--bootstrap=' . reportBootstrap('prints.php')], [1 => ['pipe', 'w'], 2 => ['pipe', 'w']], $pipes);
        [$output, $errors] = [stream_get_contents($pipes[1]), stream_get_contents($pipes[2])];

        expect(proc_close($process))->toBe(0)
            ->and(array_column(json_decode((string) $output, true), 'class'))->toBe([NullLogger::class])
            ->and($errors)->toBe("Booting.\nBooted.\n");
    });

    it('fails when the bootstrap ends the process, and prints no report', function (): void {
        $file = reportBootstrap('exits.php');
        $process = proc_open([PHP_BINARY, dirname(__DIR__) . '/bin/psr-discovery', 'explain', '--json', '-b', $file], [1 => ['pipe', 'w'], 2 => ['pipe', 'w']], $pipes);
        [$output, $errors] = [stream_get_contents($pipes[1]), stream_get_contents($pipes[2])];

        expect(proc_close($process))->toBe(2)
            ->and($output)->toBe('')
            ->and($errors)->toBe("Half a page.\nThe bootstrap {$file} ended the process before anything was explained. Name a file that boots the application without running it.\n");
    });
});
