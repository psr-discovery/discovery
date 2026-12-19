<?php

declare(strict_types=1);

use PsrDiscovery\Internal\Bootstrap;

echo 'Half a page.';

$GLOBALS['psrDiscoveryInterrupted'] = [Bootstrap::interrupted(), Bootstrap::interrupted()];
