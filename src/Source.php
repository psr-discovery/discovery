<?php

declare(strict_types=1);

namespace PsrDiscovery;

enum Source
{
    case Binding;
    case Container;
    case Provider;
}
