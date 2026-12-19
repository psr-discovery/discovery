<?php

declare(strict_types=1);

namespace PsrDiscovery\Bridge\Laravel;

use Closure;
use Illuminate\Console\Application as Artisan;
use Illuminate\Container\Container;
use Illuminate\Support\ServiceProvider;
use Override;
use Psr\Cache\CacheItemPoolInterface;
use Psr\Container\ContainerInterface;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use PsrDiscovery\Discover;
use PsrDiscovery\Host;
use PsrDiscovery\Internal\ExplainCommand;
use Symfony\Component\Cache\Adapter\Psr16Adapter;

final class DiscoveryServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            Artisan::starting(static function (Artisan $artisan): void {
                $artisan->resolveCommands([ExplainCommand::class]);
            });
        }
    }

    #[Override]
    public function register(): void
    {
        $installed = static fn(string $id, string $class): Closure => static fn(ContainerInterface $container): bool => class_exists($class) && $container->has($id);

        Discover::attach(
            Host::of(static fn(): ContainerInterface => Container::getInstance())
                ->withCondition(CacheItemPoolInterface::class, $installed(CacheItemPoolInterface::class, Psr16Adapter::class))
                ->withCondition(ServerRequestInterface::class, $installed(ServerRequestInterface::class, 'Symfony\\Bridge\\PsrHttpMessage\\Factory\\PsrHttpFactory'))
                ->withCondition(ResponseInterface::class, $installed(ResponseInterface::class, 'Symfony\\Bridge\\PsrHttpMessage\\Factory\\PsrHttpFactory')),
        );
    }
}
