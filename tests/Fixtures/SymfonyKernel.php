<?php

declare(strict_types=1);

namespace PsrDiscovery\Tests\Fixtures;

use Closure;
use Override;
use PsrDiscovery\Bridge\Symfony\DiscoveryBundle;
use Symfony\Bundle\FrameworkBundle\FrameworkBundle;
use Symfony\Component\Config\Loader\LoaderInterface;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\Filesystem\Filesystem;
use Symfony\Component\HttpKernel\Kernel;

final class SymfonyKernel extends Kernel
{
    private readonly string $id;

    /**
     * @param array<string, mixed> $framework
     * @param (Closure(ContainerBuilder): void)|null $services
     */
    public function __construct(private readonly array $framework = [], private readonly ?Closure $services = null)
    {
        $this->id = bin2hex(random_bytes(6));

        parent::__construct('test', false);
    }

    #[Override]
    public function registerBundles(): iterable
    {
        return [new FrameworkBundle(), new DiscoveryBundle()];
    }

    #[Override]
    public function registerContainerConfiguration(LoaderInterface $loader): void
    {
        $loader->load(function (ContainerBuilder $container): void {
            $container->loadFromExtension('framework', [
                'secret' => 'test',
                'test' => true,
                'http_method_override' => false,
                'handle_all_throwables' => true,
                'php_errors' => ['log' => true],
                ...$this->framework,
            ]);

            if ($this->services instanceof Closure) {
                ($this->services)($container);
            }
        });
    }

    #[Override]
    public function getCacheDir(): string
    {
        return $this->directory() . '/cache';
    }

    #[Override]
    public function getLogDir(): string
    {
        return $this->directory() . '/log';
    }

    public function remove(): void
    {
        $this->shutdown();
        new Filesystem()->remove($this->directory());
    }

    #[Override]
    protected function getContainerClass(): string
    {
        return 'SymfonyKernelContainer' . $this->id;
    }

    private function directory(): string
    {
        return sys_get_temp_dir() . '/psr-discovery-symfony-' . $this->id;
    }
}
