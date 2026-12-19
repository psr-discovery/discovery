# psr-discovery/discovery

Resolve PSR implementations for libraries and SDKs: the application's own services first, a tested default second, and an error that says what to install last.

> **Status:** 2.0 is in development. The engine and the `Discover` facade are complete. The registry of supported implementations and the Laravel, Symfony and Tempest bridges land before 2.0.0.

## Installation

```bash
composer require psr-discovery/discovery
```

It needs PHP 8.5 or newer. At runtime it requires only `psr/container` (1.1 or 2) and `composer/semver`; the PSR interfaces it resolves are yours to install.

## Quickstart

A library asks for what it needs and lets the application decide what that is:

```php
use Psr\Http\Client\ClientInterface;
use Psr\Log\LoggerInterface;
use Psr\Log\NullLogger;
use PsrDiscovery\Discover;

final class Sdk
{
    public function __construct(
        private ?ClientInterface $client = null,
        private ?LoggerInterface $logger = null,
    ) {
        $this->client ??= Discover::httpClient();
        $this->logger ??= Discover::find(LoggerInterface::class) ?? new NullLogger();
    }
}
```

`Discover::httpClient()` returns the client the application registered, or builds one from a package that is installed, or throws an exception that says which package to install. `Discover::find()` returns `null` instead of throwing, for dependencies that are optional.

## Core concepts

### Where an instance comes from

Every lookup tries three sources in order and stops at the first that answers:

1. **Bindings** set with `Discover::fake()` or `Discovery::withBinding()`.
2. **The host container.** Once an application attaches its PSR-11 container with `Discover::attach()`, every interface it has an entry for comes from there. Discovery never keeps what the container returns, so request scopes and worker resets behave as the container intends.
3. **Providers.** A `Provider` is one package with a version range (`$package`, `$constraint`) and the interfaces it can build (`$builds`, each a closure that receives the engine). The first provider whose package is installed in a version the range allows builds the instance. Discovery ships providers for the implementations it knows, and tries the providers you register before them.

When a source calls back into discovery for the interface it is resolving, the call continues with the next source. A container whose own factory calls `Discover::httpClient()` gets a built client and not an infinite loop, and a binding can decorate what the providers build.

### Frameworks

In a Laravel application (12 or 13, Octane and Acorn included) nothing needs to be done: Laravel's package discovery registers `PsrDiscovery\Bridge\Laravel\DiscoveryServiceProvider`, which attaches the application's container as soon as discovery is installed, even when only a library required it. A library that calls `Discover::logger()` gets the log channel the application configured and `Discover::simpleCache()` its default cache store. Each lookup asks the container Laravel holds at that moment, so Octane's per-request copy of the application is the one that answers. Laravel's PSR-6 pool needs `symfony/cache` and its PSR-7 request needs `symfony/psr-http-message-bridge`; until they are installed, discovery does not ask Laravel for them.

In a Symfony application (6.4, 7.4 or 8), Symfony Flex 2.2 or later registers `PsrDiscovery\PsrDiscoveryBundle` as soon as discovery is installed, even when only a library required it. Without Flex, add it to `config/bundles.php`. Symfony keeps its PSR services private, so the bundle's `build()` adds the bundle itself as a compiler pass, and its `process()` collects the PSR interfaces the application has a service for (the logger, the `cache.app` pool, the clock, the event dispatcher, and whatever else the application aliases to a PSR interface) into one service locator. `boot()` attaches that locator and `shutdown()` detaches it unless another container was attached since, so a rebooted kernel, a test that boots several kernels or FrankenPHP's kernel reset never leaves a stale container behind. The PSR-11 container is the kernel's container, unless the application aliases `Psr\Container\ContainerInterface` to a service of its own. It hands out public services only, as Symfony intends, so a library asks for a PSR service by its interface and not through the container. Symfony's PSR-18 client works only with PSR-17 factories, so discovery takes it from Symfony only once the application has PSR-17 factory services or `php-http/discovery` or `nyholm/psr7` is installed. Until then, the built-in providers build one.

In a Tempest application (3.10 or later), Tempest discovers `PsrDiscovery\Bridge\Tempest\DiscoveryHandler`, because the package opts in with `extra.tempest.can-discover`, and its `attach()` runs once the kernel has booted. Tempest's container reports only the services that were registered with it, so the bridge also asks Tempest's initializers whether they build an interface. The logger comes from `tempest/log`, the clock is Tempest's clock as a PSR-20 clock, and the PSR-6 pool is the one behind the default cache, unless `CACHE_ENABLED` turns caching off. Each lookup asks the container Tempest holds at that moment.

In a Yii 3 application, Yii's config plugin (`yiisoft/config` 1.1 or later) adds `PsrDiscovery\Bridge\Yii\DiscoveryBootstrap::attach()` to the `bootstrap-web` and `bootstrap-console` groups, so the runner attaches the application's container as soon as it has built it, even when only a library required discovery. Yii's container reports exactly what the application defined, so discovery takes those services from it and builds the rest. The plugin also adds `psr-discovery:explain` to the commands of `yiisoft/yii-console` (2.3 or later), through the `params-console` group.

In a CakePHP 5 application, install [`psr-discovery/cakephp`](https://github.com/psr-discovery/cakephp) and run `bin/cake plugin load PsrDiscovery/CakePHP`. The plugin attaches the application's container and also gives the configured loggers and the default cache.

In a Drupal site (10.6, 11 or 12), install [`psr-discovery/drupal`](https://github.com/psr-discovery/drupal). It attaches the site's container and gives the default logger channel, with no module to enable.

Elsewhere, attach the container yourself. `Host` wraps one when its `has()` cannot be trusted or when the application's services are not bound to the PSR interfaces:

```php
use PsrDiscovery\Discover;
use PsrDiscovery\Host;
use Psr\Cache\CacheItemPoolInterface;
use Psr\Log\LoggerInterface;

Discover::attach(
    Host::of(static fn () => $app->getContainer())
        ->with(LoggerInterface::class, static fn ($container) => $container->get('logger'))
        ->withCondition(CacheItemPoolInterface::class, static fn ($container) => class_exists(Pool::class)),
);
```

`Host::of()` takes a container, or a closure that returns the current one and is called on every lookup. `Host::with()` answers an interface from a closure that receives the container, and `Host::withCondition()` claims an interface, from the container or from a `with()` entry, only while the closure returns `true`. Each `with` method returns a new `Host`.

### Shared and fresh instances

`Discover::get()` and `Discovery::get()` keep what a provider or a binding closure built and return it again. A builder that serves several interfaces, such as Guzzle's `HttpFactory` for all six PSR-17 factories, builds one instance for all of them. `Discover::make()` and `Discovery::make()` build a new instance on every call. `Discover::has()` reports whether a lookup would find something, without building anything.

### Typed shortcuts

Each PSR interface has a shortcut with a native return type: `Discover::cache()`, `Discover::clock()`, `Discover::container()`, `Discover::eventDispatcher()`, `Discover::httpClient()`, `Discover::httpRequestFactory()`, `Discover::httpResponseFactory()`, `Discover::httpServerRequestFactory()`, `Discover::httpStreamFactory()`, `Discover::httpUploadedFileFactory()`, `Discover::httpUriFactory()`, `Discover::logger()` and `Discover::simpleCache()`. They throw like `get()`. `Discover::container()` and `Discover::eventDispatcher()` never build anything: an empty container or a dispatcher nobody listens to would only hide a missing configuration, so they come from a binding or the host container. Static analysers infer the type of `get()`, `find()` and `make()` from the class name you pass.

### The engine and the facade

`Discovery` is the engine: an immutable PSR-11 container. Each `with` method returns a new engine with its own shared instances:

```php
use PsrDiscovery\Discovery;
use PsrDiscovery\Provider;

$discovery = new Discovery(
    new Provider('acme/http', '^2.0', [ClientInterface::class => static fn(Discovery $d) => new Acme\Http\Client()]),
)
    ->withContainer($container)
    ->withPreferred('acme/http')
    ->withProvider($another)
    ->withTesting(false)
    ->withBinding(LoggerInterface::class, $logger);

$client = $discovery->get(ClientInterface::class);
$logger = $discovery->find(LoggerInterface::class);
$fresh = $discovery->make(ClientInterface::class);
$known = $discovery->has(ClientInterface::class);
```

`withoutContainer()` detaches the host container, or with an argument only that container, and returns the engine unchanged when another one is attached. `withPreferred()` moves the named packages ahead of the others, and `withProvider()` adds providers ahead of the ones the engine has. Because the engine is a PSR-11 container, any container that delegates lookups can use it as a fallback for the PSR interfaces it has no entry for.

`Discover` holds one engine for the process. `Discover::discovery()` returns it, `Discover::configure()` replaces it with what your closure returns, and `Discover::attach()`, `Discover::prefer()`, `Discover::register()`, `Discover::fake()` and `Discover::testing()` are shortcuts for the matching `with` methods. `Discover::detach()` is the shortcut for `withoutContainer()`. `Discover::reset()` discards the engine and everything configured on it.

### Explaining a result

`Discover::explain()` and `Discovery::explain()` return an `Explanation` of what was tried:

```php
echo Discover::explain(ClientInterface::class);
```

```text
Psr\Http\Client\ClientInterface: GuzzleHttp\Client from guzzlehttp/guzzle 7.10.0
  - container: not bound
  - symfony/http-client ^7.0: not installed
  - guzzlehttp/guzzle ^7.0: selected, 7.10.0 installed
```

`Explanation::$id` is the interface and `Explanation::$attempts` the list of `Attempt` values, in the order they were tried. `$found`, `$selected`, `$source`, `$package` and `$class` describe the attempt that answered, and are `null` (or `false`) when nothing did. Each `Attempt` has a `Source` (`Source::Binding`, `Source::Container` or `Source::Provider`), its `$outcome` (an `Outcome`), and where they apply the provider's `$package` and `$constraint`, the `$installed` version, the `$class` that was returned and the `$error` a builder threw. The outcomes are `Outcome::Selected`, `Outcome::Missing` (the container has no entry), `Outcome::NotInstalled`, `Outcome::Unsatisfied` (installed in a version outside the range), `Outcome::Failed` (the builder threw), `Outcome::WrongType`, `Outcome::TestingOnly` and `Outcome::NeedsConfiguration` (an installed package that only the application can configure, such as Tempest's HTTP client).

To see the same without writing code, run the command the package installs:

```text
$ vendor/bin/psr-discovery explain
cache                     not discovered: composer require cache/array-adapter
clock                     not discovered: composer require nesbot/carbon
container                 not discovered: bind an instance or attach a container that has one
eventDispatcher           not discovered: bind an instance or attach a container that has one
httpClient                Symfony\Component\HttpClient\Psr18Client  symfony/http-client v8.2.2
httpRequestFactory        Nyholm\Psr7\Factory\Psr17Factory          nyholm/psr7 1.8.3
httpResponseFactory       Nyholm\Psr7\Factory\Psr17Factory          nyholm/psr7 1.8.3
httpServerRequestFactory  Nyholm\Psr7\Factory\Psr17Factory          nyholm/psr7 1.8.3
httpStreamFactory         Nyholm\Psr7\Factory\Psr17Factory          nyholm/psr7 1.8.3
httpUploadedFileFactory   Nyholm\Psr7\Factory\Psr17Factory          nyholm/psr7 1.8.3
httpUriFactory            Nyholm\Psr7\Factory\Psr17Factory          nyholm/psr7 1.8.3
logger                    not discovered: bind an instance or attach a container that has one
simpleCache               not discovered: composer require cache/array-adapter
```

There is one line for each shortcut of `Discover`: the class it returns and where that comes from (a package and its version, `the container` or `a binding`). When nothing is discovered, the line says why an installed package did not answer (it failed to build, is outside the supported range or needs configuration), and otherwise what to install. `vendor/bin/psr-discovery` runs outside your application, so it shows what the installed packages provide, and names the command to run instead when it finds a framework that has one. Those commands run inside the booted application and show what its container gives:

- Laravel: `php artisan psr-discovery:explain`
- Symfony, with `symfony/console`: `bin/console psr-discovery:explain`
- Yii 3, with `yiisoft/yii-console`: `./yii psr-discovery:explain`
- CakePHP, with [`psr-discovery/cakephp`](https://github.com/psr-discovery/cakephp): `bin/cake psr-discovery explain`
- Drupal, with [`psr-discovery/drupal`](https://github.com/psr-discovery/drupal): `drush psr-discovery:explain`, or `dr psr-discovery:explain` from Drupal 11.4

Elsewhere, let `vendor/bin/psr-discovery` boot the application first. Name the PHP file that boots it with `--bootstrap`, or once in the `composer.json` of the application:

```json
{
    "extra": {
        "psr-discovery": {
            "bootstrap": "config/container.php"
        }
    }
}
```

The file is loaded after the autoloader, and the command then explains `Discover` as the file left it: with the container it attached, the packages it preferred and the providers it registered. The command attaches nothing itself. When the file returns a container that nothing attached, as the `config/container.php` of a Mezzio application does until it calls `Discover::attach($container)`, the command says so, because the libraries of the application would not get that container either. When the file returns a `Discovery`, that engine is explained instead. `--bootstrap` wins over the manifest and `--no-bootstrap` leaves the application alone. A path in the manifest is relative to the manifest, one on the command line to the working directory. What the file prints goes to stderr, and the exit code is 2 when the file does not exist, throws or ends the process.

All of them take one shortcut or interface, `-v` and `--json`:

```text
$ php artisan psr-discovery:explain logger -v
logger  Illuminate\Log\LogManager  the container
    - container: selected
```

With a name, the exit code is 1 when nothing is discovered for it, so `vendor/bin/psr-discovery explain httpClient` is a check a pipeline can run. `-v` adds what was tried, as `explain()` lists it, and `--json` prints the lines as data. `vendor/bin/psr-discovery` sends what PHP itself reports, such as a deprecation in a dependency, to stderr, so its output stays readable for a script. The command finds each instance the way your code would, so it builds what the first lookup in the application builds.

A console of your own prints the same lines from a `Report`:

```php
use PsrDiscovery\Discover;
use PsrDiscovery\Report;

$report = Report::of(Discover::discovery(), 'httpClient');

echo $report->text(verbose: true), PHP_EOL;

exit($report->code());
```

`Report::of()` takes an engine and, when one line is wanted, a name: a key of `Report::SHORTCUTS`, which maps each shortcut of `Discover` to its interface, or an interface or class. Any other name throws `InvalidArgumentException`. `text()` returns the lines, with what was tried when `verbose` is set, `json()` returns them as data, and `code()` is 1 only when a name was given and nothing is discovered for it.

## Testing

Replace any dependency for the rest of the process with `Discover::fake()`, and discard every change with `Discover::reset()`:

```php
beforeEach(fn() => Discover::fake(ClientInterface::class, new MockClient()));
afterEach(fn() => Discover::reset());
```

Providers whose `$testing` flag is set (`testing: true`) build fakes and mocks. They are never used unless testing is switched on, with `Discover::testing()` or by setting the environment variable `PSR_DISCOVERY_TESTING=1` (also read from `$_SERVER` and `$_ENV`, where dotenv loaders put it). While it is on, they are tried before every other provider. Discovery never guesses from the presence of PHPUnit or Pest, so a production install that kept its dev dependencies still gets real implementations.

## Errors

- `NotDiscovered` is thrown by `get()`, `make()` and the shortcuts when no source answers. Its message names the interface, any installed package that was outside its range, failed to build or needs configuration, and the `composer require` that fixes it. `NotDiscovered::$explanation` holds the full `Explanation`, `NotDiscovered::$packages` the packages that would provide the interface, `NotDiscovered::$suggestion` the one the message names, and `getPrevious()` the first exception a builder threw. The suggestion is the package that fits the application: one you registered a provider for or named with `prefer()`, then one that belongs beside what is installed (`symfony/http-client` and `symfony/clock` in a Symfony application, `nyholm/psr7` beside Symfony's HTTP client, `slim/psr7` beside Slim), and otherwise the first in the list. It implements PSR-11's `NotFoundExceptionInterface`.
- `InvalidBinding` is thrown when a binding is not an instance of its interface, or a binding closure returns something that is not. `InvalidBinding::$id` names the interface and `InvalidBinding::$type` what was given. It implements PSR-11's `ContainerExceptionInterface`.
- An exception thrown by the host container is not caught: the application said it has the service, so a failure to build it is the application's to see.

## Next steps

- [`psr-discovery/http`](https://github.com/psr-discovery/http): one object that is the discovered PSR-18 client and the six PSR-17 factories, for a library that wants a single HTTP dependency
- [CHANGELOG](https://github.com/psr-discovery/psr-discovery/blob/2.x/CHANGELOG.md)
- [Contributing](https://github.com/psr-discovery/psr-discovery/blob/2.x/CONTRIBUTING.md)
- [Version 1](https://github.com/psr-discovery/discovery/tree/1.x), which receives fixes and registry updates through 2027-12-31

### Coming from php-http/discovery

`php-http/discovery` finds the PSR-18 client and the PSR-17 factories an application has installed. This package does that too, covers PSR-3, PSR-6, PSR-11, PSR-14, PSR-16 and PSR-20 as well, and asks the application's container before it builds anything. The two install side by side, so a library can move one call at a time.

| `php-http/discovery` | Here |
|---|---|
| `Psr18ClientDiscovery::find()` | `Discover::httpClient()` |
| `Psr17FactoryDiscovery::findRequestFactory()` and its five siblings | `Discover::httpRequestFactory()`, `httpResponseFactory()`, `httpServerRequestFactory()`, `httpStreamFactory()`, `httpUploadedFileFactory()` and `httpUriFactory()` |
| `new Psr18Client()`, `new Psr17Factory()` | `new PsrDiscovery\Http\Client()` from [`psr-discovery/http`](https://github.com/psr-discovery/http) |
| A class pinned in `extra.discovery` of `composer.json` | The service the application has in its container, or `Discover::prefer('guzzlehttp/guzzle')`, which takes package names |
| `ClassDiscovery::prependStrategy(MockClientStrategy::class)` | `Discover::fake()`, or `PSR_DISCOVERY_TESTING=1` with a mock package installed |
| `NotFoundException` | `NotDiscovered`, or `null` from `Discover::find()` |

What works differently:

- The application answers first. In Laravel, Symfony, Tempest, Yii, CakePHP and Drupal a library gets the client and the factories the application configured, and installed packages are the fallback.
- Packages are matched by name and version range. A release outside the range that was tested is skipped and named in the error, where a class that merely exists would have been built.
- There is no Composer plugin. Nothing is installed for you, `composer.json` is never edited and there is no `allow-plugins` entry to set. A missing implementation is a `NotDiscovered` at the first call that names the `composer require`, and `vendor/bin/psr-discovery explain` shows the same before anything runs.
- Only PSR interfaces are discovered. `HttpClientDiscovery`, `HttpAsyncClientDiscovery` and the HTTPlug message factories have no counterpart.
- PHP 8.5 is the minimum.

A library that requires `psr/http-client-implementation` and `psr/http-factory-implementation` can keep both. `php-http/discovery` provides them itself, so they only start to mean something once it is gone: Composer then refuses to install the library into an application that has no implementation, and lists packages that provide one. Without them the library installs anywhere and `NotDiscovered` says what is missing at the first call.
