<?php

declare(strict_types=1);

namespace PsrDiscovery;

enum Outcome
{
    case Selected;
    case Missing;
    case NotInstalled;
    case Unsatisfied;
    case Failed;
    case WrongType;
    case TestingOnly;
    case NeedsConfiguration;
}
