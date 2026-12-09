<?php

declare(strict_types=1);

namespace PsrDiscovery\Entities;

use Closure;
use Override;
use Stringable;

use TypeError;

use function get_debug_type;
use function is_object;
use function sprintf;

final readonly class CandidateEntity implements Stringable
{
    public function __construct(
        private string $package,
        private string $version,
        private Closure $builder,
    ) {
    }

    #[Override]
    public function __toString(): string
    {
        return $this->package . '@' . $this->version;
    }

    public function build(): object
    {
        $instance = ($this->builder)();

        if (! is_object($instance)) {
            throw new TypeError(sprintf('The builder for %s returned %s instead of an object.', $this->package, get_debug_type($instance)));
        }

        return $instance;
    }

    public function getPackage(): string
    {
        return $this->package;
    }

    public function getVersion(): string
    {
        return $this->version;
    }

    public static function create(
        string $package,
        string $version,
        Closure $builder,
    ): self {
        return new self($package, $version, $builder);
    }
}
