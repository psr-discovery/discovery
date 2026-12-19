<?php

declare(strict_types=1);

use Psr\Clock\ClockInterface;
use Psr\Log\LoggerInterface;
use Psr\Log\NullLogger;
use PsrDiscovery\Discover;
use PsrDiscovery\Internal\ExplainCommand;
use PsrDiscovery\Source;
use Symfony\Component\Console\Attribute\AsCommand;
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

it('is a bootstrap the Yii config plugin merges for web and console, and a command for the console', function (): void {
    $manifest = json_decode((string) file_get_contents(dirname(__DIR__, 2) . '/composer.json'), true);

    expect($manifest)->not->toHaveKey('type')
        ->and($manifest['extra']['config-plugin-options'])->toBe(['source-directory' => 'config'])
        ->and($manifest['extra']['config-plugin'])->toBe(['bootstrap-console' => 'yii.php', 'bootstrap-web' => 'yii.php', 'params-console' => 'yii-console.php']);
});

it('adds the explain command to the map of the Yii console, under the name the command has', function (): void {
    $params = require dirname(__DIR__, 2) . '/config/yii-console.php';
    $name = new ReflectionClass(ExplainCommand::class)->getAttributes(AsCommand::class)[0]->newInstance()->name;

    expect($params)->toBe(['yiisoft/yii-console' => ['commands' => ['psr-discovery:explain' => ExplainCommand::class]]])
        ->and($name)->toBe('psr-discovery:explain');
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
