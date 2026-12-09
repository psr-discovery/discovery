# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Overview

`psr-discovery/discovery` is the core of the [PSR Discovery](https://github.com/psr-discovery) suite: the `Discover` facade, the candidate model, and the abstract base class that registries extend. It knows how to discover. The lists of what can be discovered live in six separate `psr-discovery/*-implementations` repos, which require this package (`^1.3`). This package requires none of them and no `psr/*` package, only `composer/semver`.

## Commands

```bash
composer install
composer test            # pest, phpstan, psalm, rector (dry run), phpcs (dry run), in that order
composer pest            # tests only, random order
composer pest:coverage   # needs pcov or xdebug
vendor/bin/pest tests/Unit/DiscoverTest.php
vendor/bin/pest --filter "lists the installed candidates"
composer phpstan         # level max + strict rules
composer psalm           # errorLevel 1
composer rector          # dry run; composer rector:fix applies
composer phpcs           # dry run; composer phpcs:fix applies
```

- Tests live under `tests/Unit/`, one file per class: `DiscoverTest.php`, `Collections/CandidatesCollectionTest.php`, `Entities/CandidateEntityTest.php`, `Implementations/ImplementationTest.php` and `Exceptions/SupportPackageNotFoundExceptionTest.php`.
- The registries are not dev dependencies, so `tests/Fixtures/registries.php` declares a stub at each real class name (`PsrDiscovery\Implementations\Psr6\Caches` and so on), each extending `StubRegistry`. Test files require it by hand because those namespaces sit outside `PsrDiscovery\Tests\`. `LegacyRegistry` has the shape of a registry released before 1.3: it does not override `using()`.
- Once the stubs are loaded, no test in that process can see a missing registry. The exception test therefore runs `tests/Fixtures/unsupported.php` in a separate PHP process and expects every `DiscoverContract` method to throw `SupportPackageNotFoundException`.
- Candidates in tests use `composer/semver`, which is always installed. `Discover` keeps static state, so `beforeEach` resets it by reflection.
- `composer.lock` is gitignored, so installs always resolve the newest versions the constraints allow.
- php-cs-fixer, rector, phpstan and psalm only look at `src/`. Nothing lints or analyses `tests/`.
- CI (`.github/workflows/`) runs one workflow per tool on PRs and pushes to `1.x`, on PHP 8.2 only, plus `composer validate` and `composer normalize` (keep `composer.json` in normalized key order).
- The dev tools are old majors (Pest 2, PHPStan 1, Psalm 5, Rector 0.15). Psalm 5 caps PHP at 8.3, so on newer PHP `composer install` fails unless you add `--ignore-platform-req=php`. Seen on PHP 8.6: pest and phpstan work (Pest marks every test "deprecated" because of vendor deprecation notices, exit code 0), and php-cs-fixer refuses to run without `PHP_CS_FIXER_IGNORE_ENV=1`. Psalm crashes in two places in its own code (`ConstantTypeResolver::getLiteralTypeFromScalarValue()` meets an enum-valued class constant, and `ErrorHandler` turns deprecation notices into exceptions) and runs once both are patched in the gitignored `vendor/` copy. Rector cannot run at all: its bundled PHPStan phar is a fatal error on load. Treat CI as the reference for rector, and for psalm unless you patch it.

## Architecture

`src/Discover.php` is a final, static-only class with one pair of methods per supported interface:

- `x(bool $singleton = false): ?object` (`cache()`, `container()`, `eventDispatcher()`, `httpClient()`, `httpRequestFactory()`, `log()` and so on) returns a built instance or `null`.
- `xs(): array` (`caches()`, `containers()` and so on) returns the `CandidateEntity` of every installed implementation without building any.

Every method does the same three things: name its registry class as a string and throw `SupportPackageNotFoundException` if `class_exists` fails; lazily store that registry's `candidates()` (singular methods) or `allCandidates()` (plural methods) in a static array keyed by the PSR interface name; hand off to the private `discover()`, `singleton()` or `discoveries()`. The singular methods first call the registry's `using()` and return that instance when there is one, which is how `Registry::use($instance)` overrides discovery.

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
- `Entities\CandidateEntity`: package name, version constraint, builder closure.
- `Collections\CandidatesCollection`: ordered map keyed by package name, so adding a package that is already present replaces it. The constructor and `create()` re-key the array they are given by package name, whatever its keys were. `get()` returns `null` for a package that is not present. `prefer()` moves an entry to the front.

## Coupling with the registry repos

Every package in the suite maps `PsrDiscovery\` to its own `src/`, and this class names the registries by string:

| `Discover` methods | Registry class | Repo |
|---|---|---|
| `cache()` / `caches()` | `PsrDiscovery\Implementations\Psr6\Caches` | `cache-implementations` |
| `container()` / `containers()` | `...\Psr11\Containers` | `container-implementations` |
| `eventDispatcher()` / `eventDispatchers()` | `...\Psr14\EventDispatchers` | `event-dispatcher-implementations` |
| `httpClient()` / `httpClients()` | `...\Psr18\Clients` | `http-client-implementations` |
| `http{Request,Response,Stream,UploadedFile,Uri}Factory()` / `...Factories()` | `...\Psr17\{Request,Response,Stream,UploadedFile,Uri}Factories` | `http-factory-implementations` |
| `log()` / `logs()` | `...\Psr3\Logs` | `log-implementations` |

- `Implementation`, `ImplementationContract`, `CandidatesCollection` and `CandidateEntity` are extended or called by six released packages under a `^1` constraint. Changing a signature there is a breaking change for all of them.
- Adding a discovery method or a new PSR starts here: add the interface constant and the method pair to `Discover`, declare them in `DiscoverContract`, document them in `README.md`, and release. Only then can the registry repo ship the class and raise its `psr-discovery/discovery` constraint to that release (all six did this with `^1.3`, for `using()`). A brand-new package also has to be added to `psr-discovery/all`.
- To try a change against a registry, add a gitignored `composer.local.json` in the registry repo with `{"repositories": [{"type": "path", "url": "../discovery"}]}` and run `composer update psr-discovery/discovery` there. The merge plugin picks the file up and symlinks this checkout in as `1.x-dev`.

## Conventions

Enforced on `src/` by php-cs-fixer and rector, so run `composer phpcs:fix` instead of formatting by hand: `declare(strict_types=1)`, `final` classes, Yoda comparisons, `! $x` spacing, static closures, trailing commas in multiline lists, and class members sorted alphabetically within their visibility group (a new method goes in alphabetical position, not at the end).

Commit subjects in the history use `feat:`, `fix:`, `chore:`, `docs:`, `change:` and `release: X.Y.Z`. `CHANGELOG.md` follows Keep a Changelog and credits the contributor and PR. Releases are tagged `X.Y.Z` on `1.x`.
