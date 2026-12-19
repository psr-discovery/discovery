<?php

declare(strict_types=1);

use GuzzleHttp\Client;
use GuzzleHttp\Psr7\HttpFactory;
use Psr\Cache\CacheItemPoolInterface;
use Psr\Clock\ClockInterface;
use Psr\Container\ContainerInterface;
use Psr\EventDispatcher\EventDispatcherInterface;
use Psr\Http\Client\ClientInterface;
use Psr\Http\Message\ResponseFactoryInterface;
use Psr\Http\Message\StreamFactoryInterface;
use Psr\Log\LoggerInterface;
use Psr\SimpleCache\CacheInterface;
use PsrDiscovery\Discover;
use PsrDiscovery\Source;
use PsrDiscovery\Tests\Fixtures\HostContainer;
use PsrDiscovery\Tests\Fixtures\SymfonyKernel;
use Symfony\Component\Cache\Psr16Cache;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Reference;
use Symfony\Component\HttpClient\Psr18Client;
use Symfony\Component\HttpKernel\Bundle\AbstractBundle;

/**
 * @param (Closure(ContainerBuilder): void)|null $services
 */
function bootSymfony(?Closure $services = null, array $framework = []): SymfonyKernel
{
    $kernel = new SymfonyKernel($framework, $services);
    $kernel->boot();
    $GLOBALS['symfonyKernels'][] = $kernel;

    return $kernel;
}

function symfonyService(SymfonyKernel $kernel, string $id): object
{
    $service = $kernel->getContainer()->get('test.service_container')->get($id);
    assert(is_object($service));

    return $service;
}

afterEach(function (): void {
    foreach ($GLOBALS['symfonyKernels'] ?? [] as $kernel) {
        $kernel->remove();
    }

    $GLOBALS['symfonyKernels'] = [];
    Discover::reset();
});

it('is the bundle Symfony Flex derives from the package namespace', function (): void {
    $manifest = json_decode((string) file_get_contents(dirname(__DIR__, 2) . '/composer.json'), true);

    expect($manifest)->not->toHaveKey('type')
        ->and($manifest['autoload']['psr-4'])->toBe(['PsrDiscovery\\' => 'src/'])
        ->and(is_subclass_of('PsrDiscovery\\PsrDiscoveryBundle', AbstractBundle::class))->toBeTrue();
});

it('gives the services the application configured', function (string $interface, string $id): void {
    $kernel = bootSymfony();

    expect(Discover::get($interface))->toBe(symfonyService($kernel, $id))
        ->and(Discover::explain($interface)->source)->toBe(Source::Container);
})->with([
    'PSR-3' => [LoggerInterface::class, 'logger'],
    'PSR-6' => [CacheItemPoolInterface::class, 'cache.app'],
    'PSR-14' => [EventDispatcherInterface::class, 'event_dispatcher'],
    'PSR-20' => [ClockInterface::class, 'clock'],
]);

it('gives the container of the kernel as the PSR-11 container', function (): void {
    $kernel = bootSymfony();

    expect(Discover::get(ContainerInterface::class))->toBe($kernel->getContainer())
        ->and(Discover::explain(ContainerInterface::class)->source)->toBe(Source::Container);
});

it('prefers the container the application registers for the PSR-11 interface', function (): void {
    $kernel = bootSymfony(static function (ContainerBuilder $container): void {
        $container->register('app.container', HostContainer::class);
        $container->setAlias(ContainerInterface::class, 'app.container');
    });

    expect(Discover::get(ContainerInterface::class))->toBe(symfonyService($kernel, 'app.container'))
        ->not->toBe($kernel->getContainer());
});

it('gives a PSR-16 cache the application aliased', function (): void {
    $kernel = bootSymfony(static function (ContainerBuilder $container): void {
        $container->register('app.psr16', Psr16Cache::class)->setArguments([new Reference('cache.app')]);
        $container->setAlias(CacheInterface::class, 'app.psr16');
    });

    expect(Discover::get(CacheInterface::class))->toBe(symfonyService($kernel, 'app.psr16'));
});

it('does not take a service from a deprecated alias', function (): void {
    bootSymfony(static function (ContainerBuilder $container): void {
        $container->register('app.psr16', Psr16Cache::class)->setArguments([new Reference('cache.app')]);
        $container->setAlias(CacheInterface::class, 'app.psr16')->setDeprecated('acme/app', '1.0', 'The "%alias_id%" alias is deprecated.');
    });

    expect(Discover::find(CacheInterface::class))->toBeNull();
});

it('builds the PSR-18 client from the built-in providers while Symfony has no PSR-17 factories for its own', function (): void {
    bootSymfony();

    expect(Discover::get(ClientInterface::class))->toBeInstanceOf(Client::class)
        ->and(Discover::explain(ClientInterface::class)->source)->toBe(Source::Provider);
});

it('gives the PSR-18 client of the application once it has PSR-17 factories', function (): void {
    $kernel = bootSymfony(static function (ContainerBuilder $container): void {
        $container->register('app.psr17', HttpFactory::class);
        $container->setAlias(ResponseFactoryInterface::class, 'app.psr17');
        $container->setAlias(StreamFactoryInterface::class, 'app.psr17');
    });

    expect(Discover::get(ClientInterface::class))->toBeInstanceOf(Psr18Client::class)
        ->toBe(symfonyService($kernel, 'psr18.http_client'));
});

it('detaches the container when the kernel shuts down', function (): void {
    $kernel = bootSymfony();
    $kernel->shutdown();

    expect(Discover::find(LoggerInterface::class))->toBeNull()
        ->and(Discover::find(ContainerInterface::class))->toBeNull();
});

it('leaves a container attached after it alone when the kernel shuts down', function (): void {
    $kernel = bootSymfony();
    $logger = new Psr\Log\NullLogger();
    Discover::attach(new HostContainer([LoggerInterface::class => static fn(): Psr\Log\NullLogger => $logger]));
    $kernel->shutdown();

    expect(Discover::get(LoggerInterface::class))->toBe($logger);
});

it('follows the container of a rebooted kernel', function (): void {
    $kernel = bootSymfony();
    $before = Discover::get(LoggerInterface::class);
    $kernel->reboot(null);

    expect(Discover::get(LoggerInterface::class))->toBe(symfonyService($kernel, 'logger'))
        ->not->toBe($before)
        ->and(Discover::get(ContainerInterface::class))->toBe($kernel->getContainer());
});
