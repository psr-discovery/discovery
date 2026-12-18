<?php

declare(strict_types=1);

namespace PsrDiscovery;

use Closure;
use NoDiscard;
use Override;
use Psr\Container\ContainerInterface;

final readonly class Host implements ContainerInterface
{
    /**
     * @param Closure(): ContainerInterface $container
     * @param array<string, Closure(ContainerInterface): mixed> $entries
     * @param array<string, Closure(ContainerInterface): bool> $conditions
     */
    private function __construct(
        private Closure $container,
        private array $entries = [],
        private array $conditions = [],
    ) {}

    /**
     * @param ContainerInterface|Closure(): ContainerInterface $container
     */
    public static function of(Closure|ContainerInterface $container): self
    {
        return new self($container instanceof ContainerInterface ? static fn(): ContainerInterface => $container : $container);
    }

    #[Override]
    public function get(string $id): mixed
    {
        $container = ($this->container)();

        return isset($this->entries[$id]) ? ($this->entries[$id])($container) : $container->get($id);
    }

    #[Override]
    public function has(string $id): bool
    {
        if (isset($this->entries[$id])) {
            return true;
        }

        $container = ($this->container)();

        return isset($this->conditions[$id]) ? ($this->conditions[$id])($container) : $container->has($id);
    }

    /**
     * @param Closure(ContainerInterface): mixed $entry
     */
    #[NoDiscard]
    public function with(string $id, Closure $entry): self
    {
        return new self($this->container, [...$this->entries, $id => $entry], $this->conditions);
    }

    /**
     * @param Closure(ContainerInterface): bool $condition
     */
    #[NoDiscard]
    public function withCondition(string $id, Closure $condition): self
    {
        return new self($this->container, $this->entries, [...$this->conditions, $id => $condition]);
    }
}
