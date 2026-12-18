<?php

declare(strict_types=1);

namespace PsrDiscovery;

use Override;
use Stringable;

final class Explanation implements Stringable
{
    public ?Attempt $selected {
        get => array_find($this->attempts, static fn(Attempt $attempt): bool => Outcome::Selected === $attempt->outcome);
    }

    public bool $found {
        get => $this->selected instanceof Attempt;
    }

    public ?Source $source {
        get => $this->selected?->source;
    }

    public ?string $package {
        get => $this->selected?->package;
    }

    public ?string $class {
        get => $this->selected?->class;
    }

    /**
     * @param list<Attempt> $attempts
     */
    public function __construct(
        public readonly string $id,
        public readonly array $attempts,
    ) {}

    #[Override]
    public function __toString(): string
    {
        $selected = $this->selected;
        $lines = [match (true) {
            !$selected instanceof Attempt => "{$this->id}: not discovered",
            null === $selected->package => "{$this->id}: {$selected->class}",
            default => "{$this->id}: {$selected->class} from {$selected->package} {$selected->installed}",
        }];

        foreach ($this->attempts as $attempt) {
            $lines[] = "  - {$attempt}";
        }

        return implode("\n", $lines);
    }
}
