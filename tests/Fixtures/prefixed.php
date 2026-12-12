<?php

declare(strict_types=1);

require __DIR__ . '/../../vendor/autoload.php';

$prefixed = static fn (string $file): string => substr((string) preg_replace('/^(\s*)(namespace|use) PsrDiscovery\b/m', '$1$2 Prefixed\\\PsrDiscovery', (string) file_get_contents($file)), 5);

spl_autoload_register(static function (string $class) use ($prefixed): void {
    if (! str_starts_with($class, 'Prefixed\PsrDiscovery\\')) {
        return;
    }

    $name = substr($class, \strlen('Prefixed\PsrDiscovery\\'));
    $file = str_starts_with($name, 'Tests\\')
        ? __DIR__ . '/../' . str_replace('\\', '/', substr($name, \strlen('Tests\\'))) . '.php'
        : __DIR__ . '/../../src/' . str_replace('\\', '/', $name) . '.php';

    if (is_file($file)) {
        eval($prefixed($file));
    }
});

eval($prefixed(__DIR__ . '/registries.php'));

$thrown = [];

foreach (get_class_methods('Prefixed\PsrDiscovery\Contracts\DiscoverContract') as $method) {
    try {
        ('Prefixed\PsrDiscovery\Discover')::{$method}();
        $thrown[$method] = null;
    } catch (Throwable $throwable) {
        $thrown[$method] = $throwable::class;
    }
}

echo json_encode($thrown);
