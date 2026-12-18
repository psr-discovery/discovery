<?php

declare(strict_types=1);

namespace PsrDiscovery\Exceptions;

use InvalidArgumentException;
use Psr\Container\ContainerExceptionInterface;

final class InvalidBinding extends InvalidArgumentException implements ContainerExceptionInterface
{
    public function __construct(
        public readonly string $id,
        public readonly string $type,
        bool $returned = false,
    ) {
        parent::__construct('The binding for ' . $id . ($returned ? ' returned ' : ' is ') . $type . ', which does not implement it.');
    }
}
