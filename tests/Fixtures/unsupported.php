<?php

declare(strict_types=1);

use PsrDiscovery\Contracts\DiscoverContract;
use PsrDiscovery\Discover;

require __DIR__ . '/../../vendor/autoload.php';

$thrown = [];

foreach (get_class_methods(DiscoverContract::class) as $method) {
    try {
        Discover::{$method}();
        $thrown[$method] = null;
    } catch (Throwable $throwable) {
        $thrown[$method] = $throwable::class;
    }
}

echo json_encode($thrown);
