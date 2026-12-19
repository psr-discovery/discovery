<?php

declare(strict_types=1);

use PsrDiscovery\Internal\ExplainCommand;

return [
    'yiisoft/yii-console' => [
        'commands' => [
            'psr-discovery:explain' => ExplainCommand::class,
        ],
    ],
];
