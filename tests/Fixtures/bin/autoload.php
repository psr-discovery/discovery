<?php

declare(strict_types=1);

require dirname(__DIR__, 5) . '/vendor/autoload.php';

trigger_error('A dependency is deprecated.', E_USER_DEPRECATED);
