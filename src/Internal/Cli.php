<?php

declare(strict_types=1);

namespace PsrDiscovery\Internal;

use Closure;
use Composer\InstalledVersions;
use InvalidArgumentException;
use Psr\Container\ContainerInterface;
use PsrDiscovery\Attempt;
use PsrDiscovery\Discovery;
use PsrDiscovery\Report;
use PsrDiscovery\Source;
use Throwable;

final class Cli
{
    public const string OUTSIDE = 'This runs outside your application, so no container is attached: it shows what the installed packages provide.';

    public const string USAGE = <<<'TEXT'
        Usage: psr-discovery explain [<name>] [-b|--bootstrap <file>] [--no-bootstrap] [-v|--verbose] [--json]

          <name>                  One shortcut (httpClient) or interface (Psr\Log\LoggerInterface).
                                  The exit code is then 1 when nothing is discovered for it.
          -b, --bootstrap <file>  Boot the application with this PHP file first, to explain what it gets.
                                  Without it, extra.psr-discovery.bootstrap of composer.json names the file.
              --no-bootstrap      Do not boot the application.
          -v, --verbose           Add what was tried for each.
              --json              Print JSON.
        TEXT;

    private const array CONSOLES = [
        'laravel/framework' => ['Laravel', 'php artisan psr-discovery:explain'],
        'symfony/framework-bundle' => ['Symfony', 'bin/console psr-discovery:explain'],
        'yiisoft/yii-console' => ['Yii', './yii psr-discovery:explain'],
        'psr-discovery/cakephp' => ['CakePHP', 'bin/cake psr-discovery explain'],
        'psr-discovery/drupal' => ['Drupal', 'drush psr-discovery:explain, or dr psr-discovery:explain from Drupal 11.4,'],
    ];

    /**
     * @return list<string>
     */
    public static function arguments(mixed $argv): array
    {
        return is_array($argv) ? array_values(array_filter(array_slice($argv, 1), is_string(...))) : [];
    }

    /**
     * @param Closure(string): bool $installed
     */
    public static function outside(Closure $installed): string
    {
        $console = array_find(self::CONSOLES, static fn(array $console, string $package): bool => $installed($package));

        return self::OUTSIDE . "\n" . (null === $console
            ? 'Boot the application with --bootstrap=<file> to see what it gets.'
            : "{$console[0]} is installed: {$console[1]} shows what the application gets.");
    }

    /**
     * @param list<string> $arguments
     * @param Closure(): Discovery $engine
     *
     * @return array{int, string, string}
     */
    public static function run(array $arguments, Closure $engine, ?string $root = null): array
    {
        $command = array_shift($arguments);
        $names = [];
        $verbose = false;
        $json = false;
        $boot = true;
        $bootstrap = null;

        if (null === $command || in_array($command, ['help', '--help', '-h'], true)) {
            return [0, self::USAGE, ''];
        }

        if ('explain' !== $command) {
            return self::refuse("There is no command \"{$command}\".");
        }

        while (null !== ($argument = array_shift($arguments))) {
            if (in_array($argument, ['--bootstrap', '-b'], true)) {
                $argument = '--bootstrap=' . (str_starts_with($arguments[0] ?? '-', '-') ? '' : (string) array_shift($arguments));
            }

            if (in_array($argument, ['--help', '-h'], true)) {
                return [0, self::USAGE, ''];
            }

            if (in_array($argument, ['--verbose', '-v'], true)) {
                $verbose = true;
            } elseif ('--json' === $argument) {
                $json = true;
            } elseif ('--no-bootstrap' === $argument) {
                $boot = false;
            } elseif (str_starts_with($argument, '--bootstrap=')) {
                $bootstrap = substr($argument, 12);
            } elseif (str_starts_with($argument, '-')) {
                return self::refuse("There is no option \"{$argument}\".");
            } else {
                $names[] = $argument;
            }
        }

        if ('' === $bootstrap) {
            return self::refuse('Name the file after --bootstrap.');
        }

        if (null !== $bootstrap && !$boot) {
            return self::refuse('--bootstrap and --no-bootstrap exclude each other.');
        }

        if (count($names) > 1) {
            return self::refuse('Name one shortcut or interface, or none.');
        }

        try {
            $configured = null === $bootstrap && $boot && null !== $root ? Bootstrap::configured($root) : null;
        } catch (InvalidArgumentException $exception) {
            return [2, $exception->getMessage(), ''];
        }

        $named = $bootstrap ?? $configured;
        $booted = null === $named ? [null, '', null] : Bootstrap::run($named, null === $bootstrap ? (string) $root : (string) getcwd());

        if (null !== $booted[2]) {
            return [2, $booted[2], $booted[1]];
        }

        $discovery = $booted[0] instanceof Discovery ? $booted[0] : $engine();

        try {
            $report = Report::of($discovery, $names[0] ?? null);
        } catch (InvalidArgumentException $exception) {
            return [2, $exception->getMessage() . "\n\n" . self::USAGE, $booted[1]];
        }

        $note = null === $named ? self::outside(InstalledVersions::isInstalled(...)) : self::booted($named, $booted[0], $discovery);

        return [$report->code(), $json ? $report->json() : $note . "\n\n" . $report->text($verbose), $booted[1]];
    }

    private static function attached(Discovery $discovery): bool
    {
        try {
            return array_any($discovery->explain(self::class)->attempts, static fn(Attempt $attempt): bool => Source::Container === $attempt->source);
        } catch (Throwable) {
            return true;
        }
    }

    private static function booted(string $named, mixed $returned, Discovery $discovery): string
    {
        if ($returned === $discovery) {
            return "Booted with {$named}: this explains the engine it returned.";
        }

        if (self::attached($discovery)) {
            return "Booted with {$named}: a container is attached, so this shows what the application gets.";
        }

        return "Booted with {$named}, but no container is attached afterwards: this shows what the installed packages provide.\n" . match (true) {
            $returned instanceof Closure => 'It returned a closure, which is not called. Name a file that boots the application.',
            $returned instanceof ContainerInterface => 'It returned a ' . $returned::class . '. Pass that to Discover::attach() where the application builds it.',
            default => "Call Discover::attach() with the application's container where it is built.",
        };
    }

    /**
     * @return array{int, string, string}
     */
    private static function refuse(string $message): array
    {
        return [2, $message . "\n\n" . self::USAGE, ''];
    }
}
