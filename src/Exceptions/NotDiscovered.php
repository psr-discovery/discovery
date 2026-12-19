<?php

declare(strict_types=1);

namespace PsrDiscovery\Exceptions;

use Psr\Container\NotFoundExceptionInterface;
use PsrDiscovery\Explanation;
use PsrDiscovery\Outcome;
use RuntimeException;

final class NotDiscovered extends RuntimeException implements NotFoundExceptionInterface
{
    public readonly ?string $suggestion;

    /**
     * @param list<string> $packages
     */
    public function __construct(
        public readonly Explanation $explanation,
        public readonly array $packages,
        ?string $suggestion = null,
    ) {
        $this->suggestion = $suggestion ?? $packages[0] ?? null;
        $message = "No implementation of {$explanation->id} was discovered.";
        $previous = null;

        foreach ($explanation->attempts as $attempt) {
            $previous ??= $attempt->error;
            $message .= match ($attempt->outcome) {
                Outcome::Unsatisfied => " {$attempt->package} {$attempt->installed} is installed, but only {$attempt->constraint} is supported.",
                Outcome::Failed => " {$attempt->package} {$attempt->installed} is installed but failed to build: " . rtrim((string) $attempt->error?->getMessage(), '.') . '.',
                Outcome::WrongType => null === $attempt->package
                    ? " The container returned {$attempt->class}, which does not implement it."
                    : " {$attempt->package} {$attempt->installed} is installed but built {$attempt->class}, which does not implement it.",
                Outcome::NeedsConfiguration => " {$attempt->package} {$attempt->installed} is installed but needs configuration: bind an instance or attach the container that configures it.",
                default => '',
            };
        }

        $message .= match (count($packages)) {
            0 => ' No provider builds it: bind an instance or register a provider.',
            1 => " Install it with `composer require {$packages[0]}`.",
            default => " Install one, for example with `composer require {$this->suggestion}`. Supported packages: " . implode(', ', $packages) . '.',
        };

        parent::__construct($message . ' Discover::explain() lists what was tried.', previous: $previous);
    }
}
