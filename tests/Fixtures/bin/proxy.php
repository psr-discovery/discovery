<?php

declare(strict_types=1);

$GLOBALS['_composer_autoload_path'] = __DIR__ . '/autoload.php';

return include dirname(__DIR__, 3) . '/bin/psr-discovery';
