<?php

declare(strict_types=1);

namespace PsrDiscovery\Internal;

use Closure;
use Psr\Container\ContainerInterface;
use PsrDiscovery\Discovery;
use PsrDiscovery\Provider;

final readonly class Configuration
{
    /**
     * @param list<Provider> $providers
     * @param array<string, Closure(Discovery): object> $bindings
     * @param list<string> $preferred
     * @param array<string, list<array{package: string, constraint: string, build: callable-string, testing: bool, bounds: list<array{string, '>'|'>=', string, '<'|'<='}>, with?: list<string>}>> $builds
     * @param array<string, list<array{package: string, constraint: string, bounds: list<array{string, '>'|'>=', string, '<'|'<='}>}>> $hints
     */
    public function __construct(
        public array $providers = [],
        public ?ContainerInterface $container = null,
        public array $bindings = [],
        public array $preferred = [],
        public bool $testing = false,
        public array $builds = Registry::BUILDS,
        public array $hints = Registry::HINTS,
    ) {}

    public function with(mixed ...$changes): self
    {
        return clone($this, $changes);
    }
}
