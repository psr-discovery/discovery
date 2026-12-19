<?php

declare(strict_types=1);

namespace PsrDiscovery\Internal;

use InvalidArgumentException;
use Throwable;

final class Bootstrap
{
    private static int $level = 0;

    private static ?string $running = null;

    public static function configured(string $root): ?string
    {
        $manifest = rtrim($root, '/\\') . DIRECTORY_SEPARATOR . 'composer.json';

        if (!is_file($manifest)) {
            return null;
        }

        return self::named(self::key(self::key(self::key(json_decode((string) file_get_contents($manifest), true), 'extra'), 'psr-discovery'), 'bootstrap'));
    }

    public static function interrupted(): ?string
    {
        $named = self::$running;

        if (null === $named) {
            return null;
        }

        return self::finish() . "The bootstrap {$named} ended the process before anything was explained. Name a file that boots the application without running it.";
    }

    /**
     * @return array{mixed, string, ?string}
     */
    public static function run(string $named, string $base): array
    {
        $file = 1 === preg_match('~^(?:[/\\\\]|[A-Za-z]:[/\\\\]|[A-Za-z][A-Za-z0-9+.-]*://)~', $named) ? $named : rtrim($base, '/\\') . DIRECTORY_SEPARATOR . $named;

        if (!is_file($file)) {
            return [null, '', "The bootstrap {$named} does not exist."];
        }

        self::$level = ob_get_level();
        self::$running = $named;
        ob_start();

        try {
            return [(static fn(string $file): mixed => require $file)($file), self::finish(), null];
        } catch (Throwable $throwable) {
            return [null, self::finish(), "The bootstrap {$named} failed with " . $throwable::class . " in {$throwable->getFile()}:{$throwable->getLine()}: {$throwable->getMessage()}"];
        }
    }

    private static function drain(): string
    {
        $output = '';

        while (ob_get_level() > self::$level) {
            $buffer = ob_get_clean();
            $output = (false === $buffer ? '' : $buffer) . $output;
        }

        return $output;
    }

    private static function finish(): string
    {
        self::$running = null;
        $output = self::drain();

        return '' === $output || str_ends_with($output, "\n") ? $output : $output . "\n";
    }

    private static function key(mixed $value, string $key): mixed
    {
        return is_array($value) ? $value[$key] ?? null : null;
    }

    private static function named(mixed $setting): ?string
    {
        return match (true) {
            null === $setting => null,
            is_string($setting) && '' !== $setting => $setting,
            default => throw new InvalidArgumentException('extra.psr-discovery.bootstrap in composer.json has to name a PHP file.'),
        };
    }
}
