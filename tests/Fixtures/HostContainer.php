<?php

declare(strict_types=1);

namespace PsrDiscovery\Tests\Fixtures;

use Closure;
use Override;
use Psr\Container\ContainerInterface;
use RuntimeException;

final class HostContainer implements ContainerInterface
{
    public int $calls = 0;

    /**
     * @param array<string, Closure(): mixed> $entries
     */
    public function __construct(private readonly array $entries = []) {}

    #[Override]
    public function get(string $id): mixed
    {
        ++$this->calls;

        return ($this->entries[$id] ?? throw new RuntimeException("The host has no {$id}."))();
    }

    #[Override]
    public function has(string $id): bool
    {
        return isset($this->entries[$id]);
    }
}
