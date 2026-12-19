<?php

declare(strict_types=1);

namespace PsrDiscovery\Internal;

use InvalidArgumentException;
use PsrDiscovery\Discovery;

final class Cli
{
    public const string OUTSIDE = <<<'TEXT'
        This runs outside your application, so no container is attached: it shows what the installed packages provide.
        In a Laravel or Symfony application, run psr-discovery:explain with artisan or bin/console instead.
        TEXT;

    public const string USAGE = <<<'TEXT'
        Usage: psr-discovery explain [<name>] [-v|--verbose] [--json]

          <name>         One shortcut (httpClient) or interface (Psr\Log\LoggerInterface).
                         The exit code is then 1 when nothing is discovered for it.
          -v, --verbose  Add what was tried for each.
              --json     Print JSON.
        TEXT;

    /**
     * @return list<string>
     */
    public static function arguments(mixed $argv): array
    {
        return is_array($argv) ? array_values(array_filter(array_slice($argv, 1), is_string(...))) : [];
    }

    /**
     * @param list<string> $arguments
     *
     * @return array{int, string}
     */
    public static function run(array $arguments, Discovery $discovery): array
    {
        $command = array_shift($arguments);
        $names = [];
        $verbose = false;
        $json = false;

        if (null === $command || in_array($command, ['help', '--help', '-h'], true)) {
            return [0, self::USAGE];
        }

        if ('explain' !== $command) {
            return self::refuse("There is no command \"{$command}\".");
        }

        foreach ($arguments as $argument) {
            if (in_array($argument, ['--help', '-h'], true)) {
                return [0, self::USAGE];
            }

            if (in_array($argument, ['--verbose', '-v'], true)) {
                $verbose = true;
            } elseif ('--json' === $argument) {
                $json = true;
            } elseif (str_starts_with($argument, '-')) {
                return self::refuse("There is no option \"{$argument}\".");
            } else {
                $names[] = $argument;
            }
        }

        if (count($names) > 1) {
            return self::refuse('Name one shortcut or interface, or none.');
        }

        try {
            $report = Report::of($discovery, $names[0] ?? null);
        } catch (InvalidArgumentException $exception) {
            return self::refuse($exception->getMessage());
        }

        return [$report->code(), $json ? $report->json() : self::OUTSIDE . "\n\n" . $report->text($verbose)];
    }

    /**
     * @return array{int, string}
     */
    private static function refuse(string $message): array
    {
        return [2, $message . "\n\n" . self::USAGE];
    }
}
