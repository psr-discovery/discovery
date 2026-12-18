<?php

declare(strict_types=1);

namespace PsrDiscovery\Internal;

use Composer\InstalledVersions;
use Composer\Semver\VersionParser;

final class Packages
{
    private static ?VersionParser $parser = null;

    public static function satisfies(string $package, string $constraint): bool
    {
        return InstalledVersions::isInstalled($package)
            && InstalledVersions::satisfies(self::$parser ??= new VersionParser(), $package, $constraint);
    }

    public static function version(string $package): ?string
    {
        return InstalledVersions::isInstalled($package) ? InstalledVersions::getPrettyVersion($package) : null;
    }
}
