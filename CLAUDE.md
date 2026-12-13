# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Overview

`psr-discovery/discovery` is the core of the [PSR Discovery](https://github.com/psr-discovery) suite: the `Discover` facade, the candidate model, and the abstract base class that registries extend. It knows how to discover. The lists of what can be discovered live in eight separate `psr-discovery/*-implementations` repos, which require this package (`^1.3` or a later release). This package requires none of them and no `psr/*` package, only `composer/semver`.

## Commands

```bash
composer install
composer test            # pest, phpstan, psalm, rector (dry run), phpcs (dry run), in that order
composer pest            # tests only, random order
composer pest:coverage   # fails below 90% line coverage, writes coverage/clover.xml; needs pcov or xdebug
composer pest:mutate     # mutation testing, not part of composer test
vendor/bin/pest tests/Unit/DiscoverTest.php
vendor/bin/pest --filter "lists the installed candidates"
composer phpstan         # level max + strict rules
composer psalm           # errorLevel 1
composer rector          # dry run; composer rector:fix applies
composer phpcs           # src and tests, dry run; composer phpcs:fix applies
```

- Tests live under `tests/Unit/`, one file per class: `DiscoverTest.php`, `Collections/CandidatesCollectionTest.php`, `Entities/CandidateEntityTest.php`, `Implementations/ImplementationTest.php` and `Exceptions/SupportPackageNotFoundExceptionTest.php`.
- The registries are not dev dependencies, so `tests/Fixtures/registries.php` declares a stub at each real class name (`PsrDiscovery\Implementations\Psr6\Caches` and so on), each extending `StubRegistry`. Test files require it by hand because those namespaces sit outside `PsrDiscovery\Tests\`. `StubRegistry::addListed()` gives a stub a candidate that only `allCandidates()` returns, as the entries that need configuration are in a real registry. `LegacyRegistry` has the shape of a registry released before 1.3: it does not override `using()`.
- Once the stubs are loaded, no test in that process can see a missing registry. The exception test therefore runs `tests/Fixtures/unsupported.php` in a separate PHP process and expects every `DiscoverContract` method to throw `SupportPackageNotFoundException`. `tests/Fixtures/foreign.php` runs the same script after declaring plain classes at the registry names, which must give the same result. `tests/Fixtures/prefixed.php`, also run in its own process, loads `src/` and the stubs under the namespace `Prefixed\PsrDiscovery`, rewriting only the `namespace` and `use` lines as a prefixing tool does, and no method may throw there. Coverage is not collected in any of those processes, so the exception test also calls `implementation()` and `implementations()`, the two private methods every public method of `Discover` goes through, by reflection with a registry name no class has. That is what covers their `throw` lines.
- Candidates in tests use `composer/semver`, which is always installed. `Discover` keeps static state, so `beforeEach` resets it by reflection.
- `composer.lock` is gitignored, so installs always resolve the newest versions the constraints allow.
- `mise.toml` pins PHP 8.2, the version CI lints and analyses on. Run `mise trust` once in this checkout.
- php-cs-fixer formats `src/` and `tests/`. Rector, PHPStan and Psalm only look at `src/`. `.php-cs-fixer.dist.php` switches `group_import` off for `tests/Fixtures/`, because the rule merges the imports of every namespace block in `registries.php` into the first one.
- `composer pest:coverage` fails below 90% line coverage and writes the Clover report CI reads, `coverage/clover.xml` (gitignored). The suite covers every line of `src/`; the minimum leaves a contribution some room and is not the target. `composer pest:mutate` runs Pest's mutation testing and is not part of `composer test` or CI.
- `phpunit.xml.dist` fails the run on a risky test and on a warning raised by this repo's own code. Pest 3 ignores PHPUnit's `failOnDeprecation`: a test that triggers a deprecation is counted as `deprecated` and the exit code stays 0. `vendor/bin/pest --display-deprecations` shows where each one comes from.
- CI (`.github/workflows/ci.yml`) runs on pull requests and pushes to `1.x`: the tests on PHP 8.2, 8.3, 8.4, 8.5 and 8.6, each with the lowest and the highest versions the constraints allow; then on PHP 8.2 the coverage job, PHPStan, Psalm, Rector, php-cs-fixer, `composer validate --strict` and `composer-normalize --dry-run` (keep `composer.json` in normalized key order). That last command is the standalone `ergebnis/composer-normalize` tool, which `setup-php` installs in CI; it is not a dev dependency, so it is not in `vendor/bin`. A last job, `Required`, fails unless every other job succeeded. It is the only status check branch protection on `1.x` requires, so the job matrix can change without touching the protection rules. On pull requests one more job, `Integration`, calls the workflow of `psr-discovery/integration-tests` with the pull request's commit: it installs that commit into applications built on Laravel, Symfony, the Auth0 SDK and others, on each of those PHP versions, and checks what is discovered there. `Required` does not wait for it, so a failure there informs the review and does not block the merge. A second call of that workflow, the `Tempest` job, does block: it runs on pull requests and on pushes, only the `tempest*` scenarios and only on PHP 8.4, 8.5 and 8.6, and `Required` waits for it. Tempest is the one framework that requires the suite: `tempest/http-client` has required two of the registries, and with them this package, in every release since 1.0.0. It passes `Discover::httpClient()` and three of the factory methods to constructor parameters that do not accept `null`, so a change here that makes one of them return something else, or nothing, reaches every Tempest application on its next `composer update`. A change that is meant to alter what those scenarios expect turns the job red too, and the scenario can follow only after a release: an administrator merges that one past the check. The `Schedule` job of the called workflow is part of the call, so a disabled schedule in `integration-tests` fails it as well.
- The `Coverage` job runs `composer pest:coverage` and passes the Clover report to `evansims/coverlint`, which writes the job summary and fails the job below 90%. Its weights count lines only, so its score is the line coverage Pest prints. The step also runs after a failed test run, as long as a report was written. The action is pinned to the commit of a release, which pins the binary it downloads too; Dependabot moves the pin. On a push to `1.x` the `Coverage badge` job commits the badge coverlint drew as `coverage.svg` to the orphan `coverlint` branch, and the README shows that file. `Required` does not wait for that job.
- The dev tools are the newest majors that run on PHP 8.2: Pest 3 (PHPUnit 11), PHPStan 2, Psalm 7, Rector 2 and php-cs-fixer 3. Pest 4 needs PHP 8.3. Checked on PHP 8.6: pest, phpstan, psalm and rector work, and php-cs-fixer stops because it knows PHP syntax only up to 8.5 (`PHP_CS_FIXER_IGNORE_ENV=1` overrides that).

## Architecture

`src/Discover.php` is a final, static-only class with one pair of methods per supported interface:

- `x(bool $singleton = false): ?object` (`cache()`, `container()`, `eventDispatcher()`, `httpClient()`, `httpRequestFactory()`, `log()` and so on) returns a built instance or `null`.
- `xs(): array` (`caches()`, `containers()` and so on) returns the `CandidateEntity` of every installed implementation without building any.

Every public method is one line. It passes its interface constant, the name of its registry class below `Implementations\`, and the PSR label and package name the exception message needs to the private `implementation()` (singular methods) or `implementations()` (plural methods). Those two do the same three things: build the name of the registry class from `__NAMESPACE__` and throw `SupportPackageNotFoundException` unless a class of that name extends `Implementation` (`is_a($class, Implementation::class, true)`), so a foreign class at a registry's name counts as a missing support package; lazily store that registry's `candidates()` or `allCandidates()` in a static array keyed by the PSR interface name; hand off to the private `discover()`, `singleton()` or `discoveries()`. `implementation()` first calls the registry's `using()` and returns that instance when there is one, which is how `Registry::use($instance)` overrides discovery. The two repeat the `is_a()` check instead of sharing it: Psalm ignores docblock types here, so it accepts `$class::candidates()` only in the function where it saw `is_a()` narrow the string.

`discover()` walks the collection in order and takes the first candidate for which `Composer\InstalledVersions::satisfies()` accepts the package name and version constraint. It never checks that the implementation class exists. Any `Throwable` (a package Composer has never heard of, a builder that fails) is swallowed and the loop moves on.

Static state, with no API to reset it:

| Property | Holds |
|---|---|
| `$candidates` | the registry's own `candidates()` collection object, per interface |
| `$extendedCandidates` | the registry's `allCandidates()` collection, per interface |
| `$discovered` | the first matching `CandidateEntity` per interface |
| `$singletons` | the instance handed out for `singleton: true` |
| `$snapshots` | the candidate array each interface was last discovered from |

Because `$candidates` holds the same object the registry mutates, a registry's `add()`, `prefer()` and `set()` are visible here. `discover()` and `singleton()` first compare that collection's array with `$snapshots` and, when it differs, drop `$discovered` and `$singletons` for the interface, so a change made after a discovery takes effect on the next call. `CandidatesCollection::set()` replaces the contents in place so that this shared identity survives.

The return types are `?object` and the PSR interfaces appear only as strings and docblocks because this package cannot reference `psr/*` types. The `ignoreErrors` patterns in `phpstan.neon.dist` exist for exactly that, and `reportUnmatchedIgnoredErrors` is on, so a pattern that stops matching fails the run. `DiscoverContract` declares the methods without the `$singleton` parameter; `Discover` adds it as an optional one.

Supporting classes:

- `Implementations\Implementation` (abstract) and `Contracts\Implementations\ImplementationContract`: the base of every registry. `add()`, `prefer()` and `set()` forward to `static::candidates()`; subclasses supply `candidates()` and `allCandidates()`. `using()` returns `null` here so that registries released before 1.3, which do not override it, keep working.
- `Entities\CandidateEntity`: a readonly class holding package name, version constraint and builder closure. `build()` throws a `TypeError` that names the package when the builder returns anything but an object.
- `Collections\CandidatesCollection`: ordered map keyed by package name, so adding a package that is already present replaces it. The constructor and `create()` re-key the array they are given by package name, whatever its keys were. `add()` returns the entity it was given. `get()` returns `null` for a package that is not present. `prefer()` moves an entry to the front.

## Coupling with the registry repos

Every package in the suite maps `PsrDiscovery\` to its own `src/`, and this class names the registries by string. The string is `'\\' . __NAMESPACE__ . '\Implementations\…'` and not a literal: Strauss (from 0.31) and other prefixing tools rename the namespace of this file without rewriting a class name inside a string, and a literal then makes every method throw `SupportPackageNotFoundException`.

| `Discover` methods | Registry class | Repo |
|---|---|---|
| `cache()` / `caches()` | `PsrDiscovery\Implementations\Psr6\Caches` | `cache-implementations` |
| `clock()` / `clocks()` | `...\Psr20\Clocks` | `clock-implementations` |
| `container()` / `containers()` | `...\Psr11\Containers` | `container-implementations` |
| `eventDispatcher()` / `eventDispatchers()` | `...\Psr14\EventDispatchers` | `event-dispatcher-implementations` |
| `httpClient()` / `httpClients()` | `...\Psr18\Clients` | `http-client-implementations` |
| `http{Request,Response,ServerRequest,Stream,UploadedFile,Uri}Factory()` / `...Factories()` | `...\Psr17\{Request,Response,ServerRequest,Stream,UploadedFile,Uri}Factories` | `http-factory-implementations` |
| `log()` / `logs()` | `...\Psr3\Logs` | `log-implementations` |
| `simpleCache()` / `simpleCaches()` | `...\Psr16\SimpleCaches` | `simple-cache-implementations` |

- `Implementation`, `ImplementationContract`, `CandidatesCollection` and `CandidateEntity` are extended or called by eight released packages under a `^1` constraint. Changing a signature there is a breaking change for all of them.
- Adding a discovery method or a new PSR starts here: add the interface constant and the method pair to `Discover`, declare them in `DiscoverContract`, document them in `README.md`, and release. Only then can the registry repo ship the class and raise its `psr-discovery/discovery` constraint to that release (six did this with `^1.3`, for `using()`, `simple-cache-implementations` requires `^1.5` and `clock-implementations` requires `^1.6`, the releases that added their methods). A brand-new package also has to be added to `psr-discovery/all`.
- To try a change against a registry, add a gitignored `composer.local.json` in the registry repo with `{"repositories": [{"type": "path", "url": "../discovery"}]}` and run `composer update psr-discovery/discovery` there. The merge plugin picks the file up and symlinks this checkout in as `1.x-dev`.

## Conventions

Enforced by php-cs-fixer (`src/` and `tests/`) and rector (`src/`), so run `composer phpcs:fix` instead of formatting by hand: `declare(strict_types=1)`, `final` classes, Yoda comparisons, `! $x` spacing, static closures, trailing commas in multiline lists, and class members sorted alphabetically within their visibility group (a new method goes in alphabetical position, not at the end). Static closures are not enforced in `tests/`, where Pest binds each test closure to the test case. Psalm reports a method that overrides or implements another without `#[Override]`.

Commit subjects in the history use `feat:`, `fix:`, `chore:`, `docs:` and `release: X.Y.Z`. `CHANGELOG.md` follows Keep a Changelog and credits the contributor and PR. Releases are tagged `X.Y.Z` on `1.x`.
