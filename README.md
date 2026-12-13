**Lightweight library that discovers available PSR implementations by searching for a list of well-known packages that implement the relevant interfaces, and returning an instance of the first one that is found.**

![coverage](https://raw.githubusercontent.com/psr-discovery/discovery/coverlint/coverage.svg)

The library currently supports [PSR-20 Clocks](https://github.com/psr-discovery/clock-implementations), [PSR-18 HTTP Clients](https://github.com/psr-discovery/http-client-implementations), [PSR-17 HTTP Factories](https://github.com/psr-discovery/http-factory-implementations), [PSR-16 Simple Caches](https://github.com/psr-discovery/simple-cache-implementations), [PSR-14 Event Dispatchers](https://github.com/psr-discovery/event-dispatcher-implementations), [PSR-11 Containers](https://github.com/psr-discovery/container-implementations), [PSR-6 Caches](https://github.com/psr-discovery/cache-implementations) and [PSR-3 Logs](https://github.com/psr-discovery/log-implementations).

This is largely intended for inclusion in libraries like SDKs that wish to support PSR interfaces without requiring hard dependencies on specific implementations or demanding extra configuration by users.

-   [Requirements](#requirements)
-   [Installation](#installation)
    -   [Meta-Packages](#meta-packages)
    -   [PSR-20 Clocks](#psr-20-clocks)
    -   [PSR-18 HTTP Clients](#psr-18-http-clients)
    -   [PSR-17 HTTP Factories](#psr-17-http-factories)
    -   [PSR-16 Simple Caches](#psr-16-simple-caches)
    -   [PSR-14 Event Dispatchers](#psr-14-event-dispatchers)
    -   [PSR-11 Containers](#psr-11-containers)
    -   [PSR-6 Caches](#psr-6-caches)
    -   [PSR-3 Logs](#psr-3-logs)
-   [Handling Failures](#handling-failures)
-   [Exceptions](#exceptions)
-   [Singletons](#singletons)
-   [Mocking Priority](#mocking-priority)
-   [Preferring an Implementation](#preferring-an-implementation)
-   [Using a Specific Implementation](#using-a-specific-implementation)
-   [Prefixed Builds](#prefixed-builds)

## Requirements

-   PHP 8.2+
-   Composer 2.0+

The discovery of a particular interface requires the presence of a compatible implementation in the host application. This library does not install any implementations for you.

## Installation

You should install the appropriate dependencies from the list below for the PSRs you wish to have discovery support for.

### Meta-Packages

The [psr-discovery/all](https://github.com/psr-discovery/all) meta-package includes all of the discovery suite packages. If you're looking for an all-in-one solution, this is the one you want.

Installation:

```bash
composer require psr-discovery/all
```

See the following sections for more information on the individual usage of each package.

### PSR-20 Clocks

Installation:

```bash
composer require psr-discovery/clock-implementations
```

Usage:

```php
use PsrDiscovery\Discover;

$clock = Discover::clock();
```

`Discover::clock()` requires `psr-discovery/discovery` 1.6 or later.

PSR-20 does not say which timezone `now()` returns. Most of the supported clocks return PHP's default timezone and some always return UTC, so set the timezone yourself where it matters.

Please see the [psr-discovery/clock-implementations](https://github.com/psr-discovery/clock-implementations) repository for a list of the supported implementations. If a particular implementation is missing you'd like to see, please open a pull request adding support.

### PSR-18 HTTP Clients

Installation:

```bash
composer require psr-discovery/http-client-implementations
```

Usage:

```php
use PsrDiscovery\Discover;

$httpClient = Discover::httpClient();
```

Please see the [psr-discovery/http-client-implementations](https://github.com/psr-discovery/http-client-implementations) repository for a list of the supported implementations. If a particular implementation is missing you'd like to see, please open a pull request adding support.

### PSR-17 HTTP Factories

Installation:

```bash
composer require psr-discovery/http-factory-implementations
```

Usage:

```php
use PsrDiscovery\Discover;

// Returns a PSR-17 RequestFactoryInterface instance
$requestFactory = Discover::httpRequestFactory();

// Returns a PSR-17 ResponseFactoryInterface instance
$responseFactory = Discover::httpResponseFactory();

// Returns a PSR-17 ServerRequestFactoryInterface instance
$serverRequestFactory = Discover::httpServerRequestFactory();

// Returns a PSR-17 StreamFactoryInterface instance
$streamFactory = Discover::httpStreamFactory();

// Returns a PSR-17 UploadedFileFactoryInterface instance
$uploadedFileFactory = Discover::httpUploadedFileFactory();

// Returns a PSR-17 UriFactoryInterface instance
$uriFactory = Discover::httpUriFactory();

// Returns a PSR-7 RequestInterface instance
$request = $requestFactory->createRequest('GET', 'https://example.com');
```

`Discover::httpServerRequestFactory()` requires `psr-discovery/discovery` 1.4 and `psr-discovery/http-factory-implementations` 1.6, or later.

Please see the [psr-discovery/http-factory-implementations](https://github.com/psr-discovery/http-factory-implementations) repository for a list of the supported implementations. If a particular implementation is missing you'd like to see, please open a pull request adding support.

### PSR-16 Simple Caches

Installation:

```bash
composer require psr-discovery/simple-cache-implementations
```

Usage:

```php
use PsrDiscovery\Discover;

$simpleCache = Discover::simpleCache();
```

`Discover::simpleCache()` requires `psr-discovery/discovery` 1.5 or later.

Most cache libraries cannot be built without configuration. When only such libraries are installed, as in a Laravel or Symfony application, `Discover::simpleCache()` returns `null` and `Discover::simpleCaches()` lists what is installed.

`Discover::simpleCache()` never wraps a PSR-6 cache to stand in for a PSR-16 one. An application that wants that wraps the cache from `Discover::cache()` itself and passes the result to `SimpleCaches::use()`.

Please see the [psr-discovery/simple-cache-implementations](https://github.com/psr-discovery/simple-cache-implementations) repository for a list of the supported implementations. If a particular implementation is missing you'd like to see, please open a pull request adding support.

### PSR-14 Event Dispatchers

Installation:

```bash
composer require psr-discovery/event-dispatcher-implementations
```

Usage:

```php
use PsrDiscovery\Discover;

$eventDispatcher = Discover::eventDispatcher();
```

Please see the [psr-discovery/event-dispatcher-implementations](https://github.com/psr-discovery/event-dispatcher-implementations) repository for a list of the supported implementations. If a particular implementation is missing you'd like to see, please open a pull request adding support.

### PSR-11 Containers

Installation:

```bash
composer require psr-discovery/container-implementations
```

Usage:

```php
use PsrDiscovery\Discover;

$container = Discover::container();
```

Please see the [psr-discovery/container-implementations](https://github.com/psr-discovery/container-implementations) repository for a list of the supported implementations. If a particular implementation is missing you'd like to see, please open a pull request adding support.

### PSR-6 Caches

Installation:

```bash
composer require psr-discovery/cache-implementations
```

Usage:

```php
use PsrDiscovery\Discover;

$cache = Discover::cache();
```

Most cache libraries cannot be built without configuration. When only such libraries are installed, as in a Laravel or Symfony application, `Discover::cache()` returns `null` and `Discover::caches()` lists what is installed.

Please see the [psr-discovery/cache-implementations](https://github.com/psr-discovery/cache-implementations) repository for a list of the supported implementations. If a particular implementation is missing you'd like to see, please open a pull request adding support.

### PSR-3 Logs

Installation:

```bash
composer require psr-discovery/log-implementations
```

Usage:

```php
use PsrDiscovery\Discover;

$log = Discover::log();
```

Most loggers cannot be built without configuration. When only such libraries are installed, as in a Laravel or Symfony application, `Discover::log()` returns `null` and `Discover::logs()` lists what is installed.

Please see the [psr-discovery/log-implementations](https://github.com/psr-discovery/log-implementations) repository for a list of the supported implementations. If a particular implementation is missing you'd like to see, please open a pull request adding support.

## Handling Failures

If the library is unable to discover a suitable implementation, the relevant discovery method will simply return `null`. This allows you to handle the failure gracefully, for example by falling back to a default implementation.

Example:

```php
use PsrDiscovery\Discover;

$httpClient = Discover::httpClient();

if ($httpClient === null) {
    // No suitable HTTP Client implementation was discovered.
    // Fall back to a default implementation.
    $httpClient = new DefaultHttpClient();
}
```

Discovery asks Composer what is installed, through its runtime class `Composer\InstalledVersions`, and matches each implementation by package name and version number. Two things follow from that:

-   An implementation installed as a branch such as `dev-main`, which is also what a path repository usually gives, has no version number to match and is not discovered. Give it one with an inline alias (`"dev-main as 1.8.0"`) where you require it, or with a branch alias in its own `composer.json`.
-   Where `Composer\InstalledVersions` cannot be loaded, every discovery method returns `null` and every list is empty, without an error.

## Exceptions

The library will expose a `PsrDiscovery\Exceptions\SupportPackageNotFoundException` when a discovery method is called, but the required support package is not installed.

## Singletons

By default, the discovery methods will always return a new instance of the discovered implementation. If you wish to use a singleton instance instead, simply pass `true` to the `$singleton` parameter of the discovery method.

Example:

```php
use PsrDiscovery\Discover;

// $httpClient1 !== $httpClient2 (default)
$httpClient1 = Discover::httpClient();
$httpClient2 = Discover::httpClient();

// $httpClient1 === $httpClient2
$httpClient1 = Discover::httpClient(singleton: true);
$httpClient2 = Discover::httpClient(singleton: true);
```

## Mocking Priority

This library will give priority to searching for an available PSR mocking library, like `psr-mock/http-client-implementation` or `php-http/mock-client`.

The expectation is that these mocking libraries will always be installed as development dependencies, and therefore if they are available, they are intended to be used.

## Preferring an Implementation

If you wish to prefer a specific implementation over others, you can call `prefer()` on any installed discovery support library.

Example using `psr-discovery/http-factory-implementations`:

```php
use PsrDiscovery\Discover;
use PsrDiscovery\Implementations\Psr17\RequestFactories;

// Prefer a specific implementation of PSR-17 over others.
RequestFactories::prefer('nyholm/psr7');

// Return an instance of Nyholm\Psr7\Factory\Psr17Factory,
// or the next available from the list of candidates,
// Returns null if none are discovered.
$factory = Discover::httpRequestFactory();
```

This will cause the discovery method to return the preferred implementation if it is available, otherwise, it will fall back to the default behavior.

Note that assigning a preferred implementation will give it priority over the default preference of mocking libraries.

## Using a Specific Implementation

If you wish to skip discovery and supply the implementation yourself, pass an instance to `use()` on any installed discovery support library.

Example using `psr-discovery/http-factory-implementations`:

```php
use Nyholm\Psr7\Factory\Psr17Factory;
use PsrDiscovery\Discover;
use PsrDiscovery\Implementations\Psr17\RequestFactories;

// Use this instance instead of discovering one.
RequestFactories::use(new Psr17Factory());

// Returns the instance passed to use().
$factory = Discover::httpRequestFactory();

// Pass null to return to normal discovery.
RequestFactories::use(null);
```

The discovery method returns that same instance on every call, with or without `singleton: true`, until you pass `null` to `use()`. This requires `psr-discovery/discovery` 1.3 or later and a support library release that has `using()`: `log-implementations` 1.2, `http-client-implementations` 1.6, or 1.3 of the other four.

## Prefixed Builds

Where several Composer autoloaders share one process, as with WordPress plugins that each bring a `vendor` directory, discovery answers from all of them: it can return an implementation that another plugin installed. Pass your own to `use()`, or ship your dependencies under a namespace of your own.

In such a prefixed build, discovery finds its support libraries under the new namespace and returns the prefixed implementations, whatever else is loaded next to it. It is known to work with [Strauss](https://github.com/BrianHenryIE/strauss) 0.32 and [PHP-Scoper](https://github.com/humbug/php-scoper) 0.19:

-   **Strauss:** use `psr-discovery/discovery` 1.4 or later, because with an older release Strauss 0.31 and later make every discovery method throw `SupportPackageNotFoundException`. Load `vendor-prefixed/autoload.php`. Strauss leaves the class names of two candidates unprefixed in the support libraries, `joomla/http` and `neos/http-factories`, so those two are not discovered. Pass an instance to `use()` for them.
-   **PHP-Scoper:** run `composer dump-autoload` in the build directory and load `vendor/scoper-autoload.php`. With `vendor/autoload.php` every discovery method returns `null`.

Neither tool runs in this library's test suite, so check what the discovery methods return in your own build. Do the same with any other tool, and fall back on `use()` where discovery does not survive it.

---

This library is not produced or endorsed by, or otherwise affiliated with, the PHP-FIG.
