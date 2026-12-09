<?php

declare(strict_types=1);

namespace PsrDiscovery\Collections;

use InvalidArgumentException;
use PsrDiscovery\Entities\CandidateEntity;

use function array_key_exists;

final class CandidatesCollection
{
    /**
     * @var array<string,CandidateEntity>
     */
    private array $candidates = [];

    /**
     * @param array<array-key,CandidateEntity> $candidates
     */
    public function __construct(
        array $candidates = [],
    ) {
        foreach ($candidates as $candidate) {
            if (! $candidate instanceof CandidateEntity) {
                throw new InvalidArgumentException('CandidatesCollection::__construct only accepts an array of valid CandidateEntities.');
            }

            $this->candidates[$candidate->getPackage()] = $candidate;
        }
    }

    public function add(
        CandidateEntity $candidate,
    ): CandidateEntity {
        return $this->candidates[$candidate->getPackage()] = $candidate;
    }

    /**
     * @return array<string,CandidateEntity>
     */
    public function all(): array
    {
        return $this->candidates;
    }

    public function clear(): void
    {
        $this->candidates = [];
    }

    public function get(
        string $package,
    ): ?CandidateEntity {
        $candidate = $this->candidates[$package] ?? null;

        return $candidate instanceof CandidateEntity ? $candidate : null;
    }

    public function has(
        string $package,
    ): bool {
        return isset($this->candidates[$package]);
    }

    public function prefer(
        string $candidate,
    ): void {
        $candidates = $this->candidates;
        $package = trim($candidate);

        if ('' === $package || ! array_key_exists($package, $candidates)) {
            return;
        }

        $preferred = $candidates[$package];

        unset($candidates[$package]);

        $candidates = array_reverse($candidates, true);
        $candidates[$package] = $preferred;
        $this->candidates = array_reverse($candidates, true);
    }

    public function remove(
        string $package,
    ): bool {
        $candidate = $this->candidates[$package] ?? null;

        if (! $candidate instanceof CandidateEntity) {
            return false;
        }

        unset($this->candidates[$package]);

        return true;
    }

    public function set(
        self $candidates,
    ): void {
        foreach ($candidates->all() as $candidateEntity) {
            if (! $candidateEntity instanceof CandidateEntity) {
                throw new InvalidArgumentException('CandidatesCollection::__construct only accepts an array of valid CandidateEntities.');
            }
        }

        $this->candidates = $candidates->all();
    }

    /**
     * @param array<array-key,CandidateEntity> $candidates
     */
    public static function create(
        array $candidates = [],
    ): self {
        return new self($candidates);
    }
}
