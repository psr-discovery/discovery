<?php

declare(strict_types=1);

namespace PsrDiscovery;

use Override;
use Stringable;
use Throwable;

final readonly class Attempt implements Stringable
{
    public function __construct(
        public Source $source,
        public Outcome $outcome,
        public ?string $package = null,
        public ?string $constraint = null,
        public ?string $installed = null,
        public ?string $class = null,
        public ?Throwable $error = null,
    ) {}

    #[Override]
    public function __toString(): string
    {
        $label = match ($this->source) {
            Source::Binding => 'binding',
            Source::Container => 'container',
            Source::Provider => "{$this->package} {$this->constraint}",
        };

        $description = match ($this->outcome) {
            Outcome::Selected => Source::Provider === $this->source ? "selected, {$this->installed} installed" : 'selected',
            Outcome::Missing => 'not bound',
            Outcome::NotInstalled => 'not installed',
            Outcome::Unsatisfied => "{$this->installed} is installed, outside the supported range",
            Outcome::Failed => 'failed to build: ' . ($this->error?->getMessage() ?? ''),
            Outcome::WrongType => (Source::Provider === $this->source ? 'built' : 'returned') . " {$this->class}, which does not implement it",
            Outcome::TestingOnly => 'used only while testing is on',
            Outcome::NeedsConfiguration => "{$this->installed} is installed, but needs configuration",
        };

        return "{$label}: {$description}";
    }
}
