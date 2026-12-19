<?php

declare(strict_types=1);

namespace PsrDiscovery\Internal;

use InvalidArgumentException;
use Psr\Cache\CacheItemPoolInterface;
use Psr\Clock\ClockInterface;
use Psr\Container\ContainerInterface;
use Psr\EventDispatcher\EventDispatcherInterface;
use Psr\Http\Client\ClientInterface;
use Psr\Http\Message\RequestFactoryInterface;
use Psr\Http\Message\ResponseFactoryInterface;
use Psr\Http\Message\ServerRequestFactoryInterface;
use Psr\Http\Message\StreamFactoryInterface;
use Psr\Http\Message\UploadedFileFactoryInterface;
use Psr\Http\Message\UriFactoryInterface;
use Psr\Log\LoggerInterface;
use Psr\SimpleCache\CacheInterface;
use PsrDiscovery\Attempt;
use PsrDiscovery\Discovery;
use PsrDiscovery\Exceptions\NotDiscovered;
use PsrDiscovery\Explanation;
use PsrDiscovery\Outcome;
use PsrDiscovery\Source;
use ReflectionClass;
use Throwable;

final readonly class Report
{
    public const array SHORTCUTS = [
        'cache' => CacheItemPoolInterface::class,
        'clock' => ClockInterface::class,
        'container' => ContainerInterface::class,
        'eventDispatcher' => EventDispatcherInterface::class,
        'httpClient' => ClientInterface::class,
        'httpRequestFactory' => RequestFactoryInterface::class,
        'httpResponseFactory' => ResponseFactoryInterface::class,
        'httpServerRequestFactory' => ServerRequestFactoryInterface::class,
        'httpStreamFactory' => StreamFactoryInterface::class,
        'httpUploadedFileFactory' => UploadedFileFactoryInterface::class,
        'httpUriFactory' => UriFactoryInterface::class,
        'logger' => LoggerInterface::class,
        'simpleCache' => CacheInterface::class,
    ];

    private const string NOTE = 'Each line is what Discover returns in this process. The instances were built to name them.';

    /**
     * @param non-empty-list<array{shortcut: ?string, interface: string, class: ?string, origin: ?string, advice: ?string, error: ?string, attempts: list<string>}> $rows
     */
    private function __construct(
        private array $rows,
        private bool $named,
    ) {}

    public static function of(Discovery $discovery, ?string $name = null): self
    {
        if (null === $name) {
            return new self(array_map(
                static fn(string $shortcut, string $interface): array => self::row($discovery, $shortcut, $interface),
                array_keys(self::SHORTCUTS),
                array_values(self::SHORTCUTS),
            ), false);
        }

        $id = ltrim($name, '\\');

        foreach (self::SHORTCUTS as $shortcut => $interface) {
            if (0 === strcasecmp($id, $shortcut) || 0 === strcasecmp($id, $interface)) {
                return new self([self::row($discovery, $shortcut, $interface)], true);
            }
        }

        if (!interface_exists($id) && !class_exists($id)) {
            $shortcuts = array_keys(self::SHORTCUTS);
            $last = array_pop($shortcuts);

            throw new InvalidArgumentException("\"{$name}\" is not a shortcut, an interface or a class. The shortcuts are " . implode(', ', $shortcuts) . " and {$last}.");
        }

        return new self([self::row($discovery, null, new ReflectionClass($id)->getName())], true);
    }

    public function code(): int
    {
        return $this->named && null === $this->rows[0]['class'] ? 1 : 0;
    }

    public function json(): string
    {
        return json_encode($this->rows, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE | JSON_THROW_ON_ERROR);
    }

    public function text(bool $verbose = false): string
    {
        $labels = max(array_map(static fn(array $row): int => strlen($row['shortcut'] ?? $row['interface']), $this->rows));
        $classes = max(array_map(static fn(array $row): int => strlen((string) $row['class']), $this->rows));
        $lines = [];

        foreach ($this->rows as $row) {
            $lines[] = str_pad($row['shortcut'] ?? $row['interface'], $labels) . '  ' . match (true) {
                null !== $row['error'] => "failed: {$row['error']}",
                null === $row['class'] => "not discovered: {$row['advice']}",
                default => str_pad($row['class'], $classes) . "  {$row['origin']}",
            };

            if ($verbose) {
                foreach ($row['attempts'] as $attempt) {
                    $lines[] = "    - {$attempt}";
                }
            }
        }

        return implode("\n", $lines) . "\n\n" . self::NOTE;
    }

    /**
     * @param class-string $id
     *
     * @return array{shortcut: ?string, interface: string, class: ?string, origin: ?string, advice: ?string, error: ?string, attempts: list<string>}
     */
    private static function row(Discovery $discovery, ?string $shortcut, string $id): array
    {
        $row = ['shortcut' => $shortcut, 'interface' => $id, 'class' => null, 'origin' => null, 'advice' => null, 'error' => null, 'attempts' => []];
        $packages = [];

        try {
            $explanation = $discovery->explain($id);

            if (!$explanation->found) {
                $discovery->get($id);
            }
        } catch (NotDiscovered $exception) {
            $explanation = $exception->explanation;
            $packages = $exception->packages;
        } catch (Throwable $error) {
            $row['error'] = $error::class . ': ' . $error->getMessage();

            return $row;
        }

        $selected = $explanation->selected;
        $row['attempts'] = array_map(strval(...), $explanation->attempts);

        if ($selected instanceof Attempt) {
            $row['class'] = explode("\0", (string) $selected->class, 2)[0];
            $row['origin'] = match ($selected->source) {
                Source::Binding => 'a binding',
                Source::Container => 'the container',
                Source::Provider => trim("{$selected->package} {$selected->installed}"),
            };

            return $row;
        }

        $row['advice'] = self::advice($explanation, $packages);

        return $row;
    }

    /**
     * @param list<string> $packages
     */
    private static function advice(Explanation $explanation, array $packages): string
    {
        $attempt = array_find($explanation->attempts, static fn(Attempt $attempt): bool => in_array($attempt->outcome, [Outcome::Failed, Outcome::WrongType, Outcome::Unsatisfied], true))
            ?? array_find($explanation->attempts, static fn(Attempt $attempt): bool => Outcome::NeedsConfiguration === $attempt->outcome);

        if (!$attempt instanceof Attempt) {
            return [] === $packages ? 'bind an instance or attach a container that has one' : "composer require {$packages[0]}";
        }

        return match ($attempt->outcome) {
            Outcome::Failed => "{$attempt->package} {$attempt->installed} failed to build: " . rtrim(explode("\n", (string) $attempt->error?->getMessage(), 2)[0], '.'),
            Outcome::WrongType => (null === $attempt->package ? 'the container returned' : "{$attempt->package} {$attempt->installed} built") . " {$attempt->class}, which does not implement it",
            Outcome::Unsatisfied => "{$attempt->package} {$attempt->installed} is installed, but only {$attempt->constraint} is supported",
            default => "{$attempt->package} {$attempt->installed} is installed but needs configuration",
        };
    }
}
