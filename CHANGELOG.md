# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/), and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [1.6.0] - 2026-12-13

### Added

-   `Discover::clock()` and `Discover::clocks()` discover implementations of PSR-20's `ClockInterface`. They need the new `psr-discovery/clock-implementations` package.

## [1.5.0] - 2026-12-13

### Added

-   `Discover::simpleCache()` and `Discover::simpleCaches()` discover implementations of PSR-16's `CacheInterface`. They need the new `psr-discovery/simple-cache-implementations` package.

### Changed

-   Removed one more check that could not fail from `Discover`: the candidates of an interface are always stored before `Discover` compares them with the last discovery. Nothing behaves differently.

## [1.4.1] - 2026-12-12

### Changed

-   Removed three checks that could not fail from `Discover` and `CandidatesCollection::set()`: a support library always supplies its candidates before `Discover` reads them, and a collection only holds valid candidates. Nothing behaves differently.
-   Each `Discover` method now calls one of two shared private methods instead of repeating the same steps. Nothing behaves differently.

## [1.4.0] - 2026-12-12

### Added

-   `Discover::httpServerRequestFactory()` and `Discover::httpServerRequestFactories()` discover implementations of PSR-17's `ServerRequestFactoryInterface`. They need `psr-discovery/http-factory-implementations` 1.6 or later.

### Fixed

-   `Discover` no longer throws `SupportPackageNotFoundException` for an installed support library when a prefixing tool such as Strauss or PHP-Scoper has renamed the `PsrDiscovery` namespace. It named the support libraries' classes in strings that those tools do not always rewrite, and now builds the names from its own namespace.

## [1.3.0] - 2026-12-08

### Changed

-   `Discover` now returns the instance a support library was given through `use()`, for example `Clients::use($client)`, instead of ignoring it. Support libraries report that instance through a new `using()` method. `Implementation::using()` returns `null` by default, so support library releases that predate it keep working unchanged.
-   `CandidateEntity` is now a `readonly` class.
-   `CandidatesCollection::add()` now declares that it returns the `CandidateEntity` it was given. It never returned `null`.

### Fixed

-   `Discover::caches()` no longer throws `SupportPackageNotFoundException` when `psr-discovery/cache-implementations` is installed. It was looking for a registry class named `Cache` instead of `Caches`.
-   A candidate whose builder throws is no longer remembered as the discovered implementation, so the exception cannot escape from a later call.
-   `Discover` now discovers again when a support library's candidates change. Calls to `prefer()`, `add()` and `set()` made after the first discovery were ignored, also for `singleton: true`.
-   `CandidatesCollection::get()` no longer raises an "Undefined array key" warning for a package the collection does not hold.
-   `CandidatesCollection` now keys its entries by package name whatever keys it is created with, so a plain list of candidates works with `has()`, `get()`, `prefer()` and `add()`.
-   The README's "Using a Specific Implementation" example passed a package name to `use()`, which accepts an instance.
-   `CandidateEntity::build()` now names the package in the `TypeError` it throws when a builder returns something other than an object.
-   `Discover` now throws `SupportPackageNotFoundException` when the class it finds under a support library's name does not extend `Implementation`, instead of failing with a "Call to undefined method" error.

## [1.2.0] - 2024-12-05

### Changed

-   Catch exceptions from `Composer::satisfies` potentially thrown during `discoveries()` method calls, by [\@aidan-casey](https://github.com/aidan-casey) in [\#7](https://github.com/psr-discovery/discovery/pull/7).
-   Bump minimum supported PHP version to 8.2

## [1.1.2] - 2024-08-09

### Fixed

-   Address mismatch in classname for cache discovery by [\@reyostallenberg](https://github.com/reyostallenberg) in [\#6](https://github.com/psr-discovery/discovery/pull/6)

## [1.1.1] - 2024-03-04

### Changed

-   Bump minimum supported PHP version to 8.1

## [1.1.0] - 2024-03-04

### Changed

-   Add support for UploadedFileFactoryInterface and UriFactoryInterface by [\@flavioheleno](https://github.com/flavioheleno) in [\#4](https://github.com/psr-discovery/discovery/pull/4)

## [1.0.2] - 2023-03-27

### Fixed

-   Catch OutOfBoundsException thrown by `composer/semver` when no matching version is found.

## [1.0.1] - 2023-03-27

### Changed

-   Add `composer/semver` as production dependency.

## [1.0.0] - 2023-03-27

### Added

-   First release.
