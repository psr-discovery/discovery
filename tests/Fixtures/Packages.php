<?php

declare(strict_types=1);

namespace PsrDiscovery\Tests\Fixtures;

use Composer\InstalledVersions;
use Composer\Semver\VersionParser;

final class Packages
{
    /** @var array<array-key, mixed>|null */
    private static ?array $original = null;

    /**
     * @param array<string, string> $packages
     * @param array<string, string> $replaced
     */
    public static function install(array $packages, array $replaced = []): void
    {
        self::$original ??= InstalledVersions::getAllRawData()[0];
        $versions = [];

        foreach ($packages as $name => $version) {
            $versions[$name] = [
                'pretty_version' => $version,
                'version' => new VersionParser()->normalize($version),
                'reference' => null,
                'type' => 'library',
                'install_path' => __DIR__,
                'aliases' => [],
                'dev_requirement' => false,
            ];
        }

        foreach ($replaced as $name => $version) {
            $versions[$name] = ['dev_requirement' => false, 'replaced' => [$version]];
        }

        InstalledVersions::reload(['root' => self::$original['root'], 'versions' => $versions]);
    }

    public static function restore(): void
    {
        if (null !== self::$original) {
            InstalledVersions::reload(self::$original);
            self::$original = null;
        }
    }
}
