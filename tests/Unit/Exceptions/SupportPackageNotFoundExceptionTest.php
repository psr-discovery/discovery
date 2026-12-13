<?php

declare(strict_types=1);

use PsrDiscovery\Contracts\DiscoverContract;
use PsrDiscovery\Discover;
use PsrDiscovery\Exceptions\SupportPackageNotFoundException;

it('names the interface and the package in its message', function (): void {
    $exception = new SupportPackageNotFoundException('Psr\Log\LoggerInterface', 'psr-discovery/log-implementations');

    expect($exception->getMessage())->toBe('Discovery of Psr\Log\LoggerInterface implementations requires the psr-discovery/log-implementations package');
});

it('is thrown by every Discover method when no support package is installed', function (): void {
    $command = escapeshellarg(PHP_BINARY) . ' -d display_errors=0 ' . escapeshellarg(__DIR__ . '/../../Fixtures/unsupported.php');
    $thrown = json_decode((string) shell_exec($command), true);

    expect(array_keys($thrown))->toBe(get_class_methods(DiscoverContract::class));
    expect(array_unique(array_values($thrown)))->toBe([SupportPackageNotFoundException::class]);
});

it('is thrown by every Discover method when the class at a registry name is not a registry', function (): void {
    $command = escapeshellarg(PHP_BINARY) . ' -d display_errors=0 ' . escapeshellarg(__DIR__ . '/../../Fixtures/foreign.php');
    $thrown = json_decode((string) shell_exec($command), true);

    expect(array_keys($thrown))->toBe(get_class_methods(DiscoverContract::class));
    expect(array_unique(array_values($thrown)))->toBe([SupportPackageNotFoundException::class]);
});

it('is thrown for a registry name that no registry answers to', function (string $method, array $arguments): void {
    (new ReflectionMethod(Discover::class, $method))->invoke(null, ...$arguments);
})->with([
    'one implementation' => ['implementation', ['psr.missing', 'Psr0\Missing', 'PSR-0 Autoloader', 'vendor/package', false]],
    'every implementation' => ['implementations', ['psr.missing', 'Psr0\Missing', 'PSR-0 Autoloader', 'vendor/package']],
])->throws(SupportPackageNotFoundException::class, 'Discovery of PSR-0 Autoloader implementations requires the vendor/package package');
