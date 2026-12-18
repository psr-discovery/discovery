<?php

declare(strict_types=1);

use Psr\Clock\ClockInterface;
use Psr\Log\LoggerInterface;
use Psr\Log\NullLogger;
use PsrDiscovery\Discover;
use PsrDiscovery\Source;
use Yiisoft\Di\Container;
use Yiisoft\Di\ContainerConfig;

afterEach(function (): void {
    Discover::reset();
});

function bootYii(array $definitions): Container
{
    $container = new Container(ContainerConfig::create()->withDefinitions($definitions));

    foreach (require dirname(__DIR__, 2) . '/config/yii.php' as $bootstrap) {
        $bootstrap($container);
    }

    return $container;
}

it('is a bootstrap the Yii config plugin merges for web and console', function (): void {
    $manifest = json_decode((string) file_get_contents(dirname(__DIR__, 2) . '/composer.json'), true);

    expect($manifest)->not->toHaveKey('type')
        ->and($manifest['extra']['config-plugin-options'])->toBe(['source-directory' => 'config'])
        ->and($manifest['extra']['config-plugin'])->toBe(['bootstrap-console' => 'yii.php', 'bootstrap-web' => 'yii.php']);
});

it('gives the services the Yii container defines', function (): void {
    $container = bootYii([LoggerInterface::class => NullLogger::class]);

    expect(Discover::logger())->toBe($container->get(LoggerInterface::class))
        ->and(Discover::explain(LoggerInterface::class)->source)->toBe(Source::Container)
        ->and(Discover::container())->toBe($container);
});

it('leaves what the Yii container does not define to the providers', function (): void {
    bootYii([]);

    expect(Discover::explain(ClockInterface::class)->source)->toBe(Source::Provider);
});
