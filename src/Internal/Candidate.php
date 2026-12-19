<?php

declare(strict_types=1);

namespace PsrDiscovery\Internal;

use Closure;
use Composer\InstalledVersions;
use PsrDiscovery\Discovery;

final readonly class Candidate
{
    /**
     * @param (Closure(Discovery): object)|callable-string|null $build
     * @param list<array{string, '>'|'>=', string, '<'|'<='}>|null $bounds
     * @param list<string> $with
     */
    public function __construct(
        public string $package,
        public string $constraint,
        public Closure|string|null $build,
        public string $key,
        public bool $testing = false,
        public ?array $bounds = null,
        public array $with = [],
    ) {}

    /**
     * @param array<string, list<array{package: string, constraint: string, build: callable-string, testing: bool, bounds: list<array{string, '>'|'>=', string, '<'|'<='}>, with?: list<string>}>> $builds
     *
     * @return list<self>
     */
    public static function registered(array $builds, string $id): array
    {
        $candidates = [];

        foreach ($builds[$id] ?? [] as $entry) {
            $candidates[] = new self($entry['package'], $entry['constraint'], $entry['build'], $entry['build'], $entry['testing'], $entry['bounds'], $entry['with'] ?? []);
        }

        return $candidates;
    }

    /**
     * @param array<string, list<array{package: string, constraint: string, bounds: list<array{string, '>'|'>=', string, '<'|'<='}>}>> $hints
     *
     * @return list<self>
     */
    public static function hinted(array $hints, string $id): array
    {
        $candidates = [];

        foreach ($hints[$id] ?? [] as $entry) {
            $candidates[] = new self($entry['package'], $entry['constraint'], null, "hint {$entry['package']}", bounds: $entry['bounds']);
        }

        return $candidates;
    }

    public function build(Discovery $discovery): mixed
    {
        $build = $this->build;

        return null === $build ? null : $build($discovery);
    }

    /**
     * @param list<string> $preferred
     */
    public function suggested(array $preferred): bool
    {
        return !InstalledVersions::isInstalled($this->package) && (
            null === $this->bounds
            || in_array($this->package, $preferred, true)
            || array_any($this->with, static fn(string $package): bool => InstalledVersions::isInstalled($package))
        );
    }

    public function satisfied(): bool
    {
        if (null === $this->bounds) {
            return Packages::satisfies($this->package, $this->constraint);
        }

        if (!InstalledVersions::isInstalled($this->package)) {
            return false;
        }

        $version = InstalledVersions::getVersion($this->package) ?? Packages::replacement($this->package);

        if (null === $version || str_starts_with($version, 'dev-')) {
            return Packages::satisfies($this->package, $this->constraint);
        }

        return array_any($this->bounds, static fn(array $bound): bool => version_compare($version, $bound[0], $bound[1]) && version_compare($version, $bound[2], $bound[3]));
    }
}
