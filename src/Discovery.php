<?php

declare(strict_types=1);

namespace PsrDiscovery;

use Closure;
use NoDiscard;
use Override;
use Psr\Container\ContainerInterface;
use PsrDiscovery\Exceptions\InvalidBinding;
use PsrDiscovery\Exceptions\NotDiscovered;
use PsrDiscovery\Internal\Candidate;
use PsrDiscovery\Internal\Configuration;
use PsrDiscovery\Internal\Packages;
use PsrDiscovery\Internal\Resolution;
use PsrDiscovery\Internal\State;
use Throwable;

final readonly class Discovery implements ContainerInterface
{
    private const int BINDING = 0;

    private const int CONTAINER = 1;

    private const int PROVIDER = 2;

    private Configuration $configuration;

    private State $state;

    public function __construct(Provider ...$providers)
    {
        $this->configuration = new Configuration(array_values($providers));
        $this->state = new State();
    }

    /**
     * @template T of object
     *
     * @param class-string<T> $id
     *
     * @return T
     */
    #[Override]
    public function get(string $id): object
    {
        $instance = $this->resolve($id, true)?->instance;

        return $instance instanceof $id ? $instance : throw $this->notDiscovered($id);
    }

    /**
     * @template T of object
     *
     * @param class-string<T> $id
     *
     * @return T|null
     */
    public function find(string $id): ?object
    {
        $instance = $this->resolve($id, true)?->instance;

        return $instance instanceof $id ? $instance : null;
    }

    /**
     * @template T of object
     *
     * @param class-string<T> $id
     *
     * @return T
     */
    public function make(string $id): object
    {
        $instance = $this->resolve($id, false)?->instance;

        return $instance instanceof $id ? $instance : throw $this->notDiscovered($id);
    }

    #[Override]
    public function has(string $id): bool
    {
        return isset($this->configuration->bindings[$id])
            || true === $this->configuration->container?->has($id)
            || array_any($this->candidates($id), $this->eligible(...));
    }

    public function explain(string $id): Explanation
    {
        return $this->explanation($id, $this->resolve($id, true));
    }

    /**
     * @param (Closure(Discovery): object)|object $concrete
     */
    #[NoDiscard]
    public function withBinding(string $id, object $concrete): self
    {
        if (!$concrete instanceof Closure && !$concrete instanceof $id) {
            throw new InvalidBinding($id, $concrete::class);
        }

        $binding = $concrete instanceof Closure ? $concrete : static fn(): object => $concrete;

        return $this->configure(bindings: [...$this->configuration->bindings, $id => $binding]);
    }

    #[NoDiscard]
    public function withContainer(?ContainerInterface $container): self
    {
        return $this->configure(container: $container);
    }

    #[NoDiscard]
    public function withoutContainer(?ContainerInterface $container = null): self
    {
        if ($container instanceof ContainerInterface && $container !== $this->configuration->container) {
            return $this;
        }

        return $this->configure(container: null);
    }

    #[NoDiscard]
    public function withPreferred(string ...$packages): self
    {
        return $this->configure(preferred: array_values($packages));
    }

    #[NoDiscard]
    public function withProvider(Provider ...$providers): self
    {
        return $this->configure(providers: [...array_values($providers), ...$this->configuration->providers]);
    }

    #[NoDiscard]
    public function withTesting(bool $testing = true): self
    {
        return $this->configure(testing: $testing);
    }

    private function configure(mixed ...$changes): self
    {
        return clone($this, ['configuration' => $this->configuration->with(...$changes), 'state' => new State()]);
    }

    private function resolve(string $id, bool $shared): ?Resolution
    {
        $state = $this->state;
        $active = $state->active[$id] ?? null;

        if (null === $active && $shared) {
            if (isset($state->bound[$id])) {
                return $state->bound[$id];
            }

            if (!$this->configuration->container instanceof ContainerInterface && isset($state->shared[$id])) {
                return $state->shared[$id];
            }
        }

        $from = null === $active ? self::BINDING : $active + 1;

        try {
            if (self::BINDING === $from && isset($this->configuration->bindings[$id])) {
                $state->active[$id] = self::BINDING;

                return $this->bind($id, $shared);
            }

            if ($from <= self::CONTAINER && $this->configuration->container instanceof ContainerInterface && $this->configuration->container->has($id)) {
                $state->active[$id] = self::CONTAINER;
                $resolution = $this->host($id, $this->configuration->container->get($id));

                if ($resolution instanceof Resolution) {
                    return $resolution;
                }
            }

            if ($from <= self::PROVIDER) {
                if ($shared && isset($state->shared[$id])) {
                    return $state->shared[$id];
                }

                $state->active[$id] = self::PROVIDER;

                return $this->build($id, $shared);
            }

            return null;
        } finally {
            if (null === $active) {
                unset($state->active[$id]);
            } else {
                $state->active[$id] = $active;
            }
        }
    }

    private function host(string $id, mixed $instance): ?Resolution
    {
        if (is_object($instance) && $instance instanceof $id) {
            return new Resolution($instance, Source::Container);
        }

        $this->state->failures[$id]['container'] = new Attempt(Source::Container, Outcome::WrongType, class: get_debug_type($instance));

        return null;
    }

    private function bind(string $id, bool $shared): Resolution
    {
        $binding = $this->configuration->bindings[$id];
        $instance = $binding($this);

        if (!$instance instanceof $id) {
            throw new InvalidBinding($id, get_debug_type($instance), returned: true);
        }

        $resolution = new Resolution($instance, Source::Binding);

        if ($shared) {
            $this->state->bound[$id] = $resolution;
        }

        return $resolution;
    }

    private function build(string $id, bool $shared): ?Resolution
    {
        $state = $this->state;

        foreach ($this->candidates($id) as $candidate) {
            if (!$this->eligible($candidate)) {
                continue;
            }

            try {
                $resolution = $this->provide($id, $candidate, $shared, $shared && isset($state->built[$candidate->key]) ? $state->built[$candidate->key] : $candidate->build($this));
            } catch (Throwable $error) {
                $state->failures[$id][$candidate->key] = $this->attempt($candidate, Outcome::Failed, error: $error);

                continue;
            }

            if ($resolution instanceof Resolution) {
                return $resolution;
            }
        }

        return null;
    }

    private function provide(string $id, Candidate $candidate, bool $shared, mixed $instance): ?Resolution
    {
        if (!is_object($instance) || !$instance instanceof $id) {
            $this->state->failures[$id][$candidate->key] = $this->attempt($candidate, Outcome::WrongType, get_debug_type($instance));

            return null;
        }

        $resolution = new Resolution($instance, Source::Provider, $candidate);

        if ($shared) {
            $this->state->shared[$id] = $resolution;
            $this->state->built[$candidate->key] = $instance;
        }

        return $resolution;
    }

    /**
     * @return list<Candidate>
     */
    private function candidates(string $id): array
    {
        return $this->state->candidates[$id] ??= $this->rank($id);
    }

    /**
     * @return list<Candidate>
     */
    private function collect(string $id): array
    {
        $candidates = [];

        foreach ($this->configuration->providers as $index => $provider) {
            if (isset($provider->builds[$id])) {
                $candidates[] = new Candidate($provider->package, $provider->constraint, $provider->builds[$id], "{$index} {$id}", $provider->testing);
            }
        }

        return [...$candidates, ...Candidate::registered($this->configuration->builds, $id)];
    }

    /**
     * @return list<Candidate>
     */
    private function rank(string $id): array
    {
        $candidates = $this->collect($id);
        $ranks = [];

        foreach ($candidates as $index => $candidate) {
            if (!$candidate->testing || $this->configuration->testing) {
                $preference = array_search($candidate->package, $this->configuration->preferred, true);
                $ranks[$index] = [$candidate->testing ? 0 : 1, false === $preference ? PHP_INT_MAX : $preference];
            }
        }

        asort($ranks);

        return array_map(static fn(int $index): Candidate => $candidates[$index], array_keys($ranks));
    }

    private function eligible(Candidate $candidate): bool
    {
        return $this->state->eligible["{$candidate->package} {$candidate->constraint}"] ??= $candidate->satisfied();
    }

    private function attempt(Candidate $candidate, Outcome $outcome, ?string $class = null, ?Throwable $error = null): Attempt
    {
        return new Attempt(Source::Provider, $outcome, $candidate->package, $candidate->constraint, Packages::version($candidate->package), $class, $error);
    }

    private function explanation(string $id, ?Resolution $resolution): Explanation
    {
        if (Source::Binding === $resolution?->source) {
            return new Explanation($id, [new Attempt(Source::Binding, Outcome::Selected, class: $resolution->instance::class)]);
        }

        $attempts = [];

        if ($this->configuration->container instanceof ContainerInterface) {
            if (Source::Container === $resolution?->source) {
                return new Explanation($id, [new Attempt(Source::Container, Outcome::Selected, class: $resolution->instance::class)]);
            }

            $attempts[] = $this->state->failures[$id]['container'] ?? new Attempt(Source::Container, Outcome::Missing);
        }

        foreach ($this->candidates($id) as $candidate) {
            if ($candidate === $resolution?->candidate) {
                $attempts[] = $this->attempt($candidate, Outcome::Selected, $resolution->instance::class);

                return new Explanation($id, $attempts);
            }

            $attempts[] = $this->state->failures[$id][$candidate->key]
                ?? $this->attempt($candidate, null === Packages::version($candidate->package) ? Outcome::NotInstalled : Outcome::Unsatisfied);
        }

        if (!$this->configuration->testing) {
            foreach ($this->collect($id) as $candidate) {
                if ($candidate->testing) {
                    $attempts[] = new Attempt(Source::Provider, Outcome::TestingOnly, $candidate->package, $candidate->constraint);
                }
            }
        }

        foreach (Candidate::hinted($this->configuration->hints, $id) as $hint) {
            if ($this->eligible($hint)) {
                $attempts[] = $this->attempt($hint, Outcome::NeedsConfiguration);
            }
        }

        return new Explanation($id, $attempts);
    }

    private function notDiscovered(string $id): NotDiscovered
    {
        $packages = [];
        $suggestion = null;

        foreach ($this->candidates($id) as $candidate) {
            if (!$candidate->testing) {
                $packages[] = $candidate->package;
                $suggestion ??= $candidate->suggested($this->configuration->preferred) ? $candidate->package : null;
            }
        }

        return new NotDiscovered($this->explanation($id, null), array_values(array_unique($packages)), $suggestion);
    }
}
