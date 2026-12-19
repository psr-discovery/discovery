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

/**
 * @param array<string, mixed> $input
 *
 * @return array{int, string}
 */
function symfonyConsole(SymfonyKernel $kernel, array $input = []): array
{
    $application = new Symfony\Bundle\FrameworkBundle\Console\Application($kernel);
    $application->setAutoExit(false);
    $output = new Symfony\Component\Console\Output\BufferedOutput();

    return [$application->run(new Symfony\Component\Console\Input\ArrayInput(['command' => 'psr-discovery:explain', ...$input]), $output), $output->fetch()];
}

describe('psr-discovery:explain', function (): void {
    it('says what the application gets', function (): void {
        [$code, $output] = symfonyConsole(bootSymfony());

        expect($code)->toBe(0)
            ->and($output)->toMatch('/^logger +Symfony\\\\Component\\\\HttpKernel\\\\Log\\\\Logger +the container$/m')
            ->and($output)->toMatch('/^httpClient +GuzzleHttp\\\\Client +guzzlehttp\/guzzle \d/m')
            ->and($output)->toMatch('/^simpleCache +not discovered: /m')
            ->and($output)->not->toContain('outside your application');
    });

    it('lists what was tried with -v', function (): void {
        expect(symfonyConsole(bootSymfony(), ['name' => 'logger', '-v' => true])[1])->toContain("\n    - container: selected\n");
    });

    it('fails when the one it was asked for is not discovered', function (): void {
        $kernel = bootSymfony();

        expect(symfonyConsole($kernel, ['name' => 'simpleCache'])[0])->toBe(1)
            ->and(symfonyConsole($kernel, ['name' => LoggerInterface::class])[0])->toBe(0);
    });

    it('refuses a name it does not know', function (): void {
        [$code, $output] = symfonyConsole(bootSymfony(), ['name' => 'mailer']);

        expect($code)->toBe(2)->and($output)->toContain('"mailer" is not a shortcut, an interface or a class.');
    });

    it('prints JSON', function (): void {
        [, $output] = symfonyConsole(bootSymfony(), ['name' => 'logger', '--json' => true]);

        expect(json_decode($output, true, flags: JSON_THROW_ON_ERROR)[0])->toMatchArray([
            'shortcut' => 'logger',
            'class' => Symfony\Component\HttpKernel\Log\Logger::class,
            'origin' => 'the container',
        ]);
    });

    it('builds the command only when it runs', function (): void {
        $kernel = bootSymfony();

        $services = $kernel->getContainer()->get('test.service_container');

        expect($services->has(PsrDiscovery\Internal\ExplainCommand::class))->toBeTrue()
            ->and($services->initialized(PsrDiscovery\Internal\ExplainCommand::class))->toBeFalse();
    });
});
