<?php

declare(strict_types=1);

namespace PsrDiscovery;

use Override;
use Psr\Container\ContainerInterface;
use Psr\Http\Client\ClientInterface;
use Psr\Http\Message\ResponseFactoryInterface;
use Psr\Http\Message\StreamFactoryInterface;
use PsrDiscovery\Internal\ExplainCommand;
use PsrDiscovery\Internal\Registry;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\DependencyInjection\Compiler\CompilerPassInterface;
use Symfony\Component\DependencyInjection\Compiler\PassConfig;
use Symfony\Component\DependencyInjection\Compiler\ServiceLocatorTagPass;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Reference;
use Symfony\Component\HttpKernel\Bundle\AbstractBundle;

final class PsrDiscoveryBundle extends AbstractBundle implements CompilerPassInterface
{
    private const string LOCATOR = 'psr_discovery.host';

    private ?Host $host = null;

    #[Override]
    public function build(ContainerBuilder $container): void
    {
        $container->addCompilerPass($this, PassConfig::TYPE_BEFORE_OPTIMIZATION, -1024);

        if (class_exists(Command::class)) {
            $container->register(ExplainCommand::class, ExplainCommand::class)->addTag('console.command');
        }
    }

    #[Override]
    public function process(ContainerBuilder $container): void
    {
        $services = [];

        foreach (array_keys(Registry::BUILDS + Registry::HINTS) as $id) {
            if ($container->has($id) && (!$container->hasAlias($id) || !$container->getAlias($id)->isDeprecated())) {
                $services[$id] = new Reference($id);
            }
        }

        $container->setAlias(self::LOCATOR, (string) ServiceLocatorTagPass::register($container, $services))->setPublic(true);
    }

    #[Override]
    public function boot(): void
    {
        $container = $this->container;
        $locator = $container?->get(self::LOCATOR);

        if ($container instanceof ContainerInterface && $locator instanceof ContainerInterface) {
            $this->host = Host::of($locator)
                ->with(ContainerInterface::class, static fn(ContainerInterface $locator): mixed => $locator->has(ContainerInterface::class) ? $locator->get(ContainerInterface::class) : $container)
                ->withCondition(ClientInterface::class, static fn(ContainerInterface $container): bool => $container->has(ClientInterface::class) && ($container->has(ResponseFactoryInterface::class) && $container->has(StreamFactoryInterface::class) || class_exists('Http\\Discovery\\Psr17Factory') || class_exists('Nyholm\\Psr7\\Factory\\Psr17Factory')));
            Discover::attach($this->host);
        }
    }

    #[Override]
    public function shutdown(): void
    {
        if ($this->host instanceof Host) {
            Discover::detach($this->host);
            $this->host = null;
        }
    }
}
