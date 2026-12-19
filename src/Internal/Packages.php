<?php

declare(strict_types=1);

namespace PsrDiscovery\Internal;

use Composer\InstalledVersions;
use Composer\Semver\VersionParser;

final class Packages
{
    private static ?VersionParser $parser = null;

    public static function replacement(string $package): ?string
    {
        if (1 !== preg_match('/^v?(\d{1,5}(?:\.\d+){0,3})$/iD', InstalledVersions::getVersionRanges($package), $parts)) {
            return null;
        }

        return $parts[1] . str_repeat('.0', 3 - substr_count($parts[1], '.'));
    }

    public static function satisfies(string $package, string $constraint): bool
    {
        return InstalledVersions::isInstalled($package)
            && InstalledVersions::satisfies(self::$parser ??= new VersionParser(), $package, $constraint);
    }

    public static function version(string $package): ?string
    {
        if (!InstalledVersions::isInstalled($package)) {
            return null;
        }

        return InstalledVersions::getPrettyVersion($package) ?? InstalledVersions::getVersionRanges($package);
    }
}
