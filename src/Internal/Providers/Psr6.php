<?php

declare(strict_types=1);

namespace PsrDiscovery\Internal\Providers;

use Psr\Cache\CacheItemPoolInterface;
use Psr\SimpleCache\CacheInterface;
use PsrDiscovery\Internal\Builds;
use PsrDiscovery\Internal\Hint;
use RuntimeException;

#[Hint(CacheItemPoolInterface::class, package: 'symfony/cache', constraint: '^3.1 || ^4.0 || ^5.0 || ^6.0 || ^7.0 || ^8.0')]
#[Hint(CacheItemPoolInterface::class, package: 'symfony/symfony', constraint: '^3.1.4 || ^4.0 || ^5.0 || ^6.0 || ^7.0 || ^8.0')]
#[Hint(CacheItemPoolInterface::class, package: 'laminas/laminas-cache', constraint: '^3.0 || ^4.0')]
#[Hint(CacheItemPoolInterface::class, package: 'cache/filesystem-adapter', constraint: '^1.0 || ^2.0 || ^3.0')]
#[Hint(CacheItemPoolInterface::class, package: 'cache/redis-adapter', constraint: '^1.0 || ^2.0 || ^3.0')]
#[Hint(CacheItemPoolInterface::class, package: 'cache/predis-adapter', constraint: '^1.0 || ^2.0 || ^3.0')]
#[Hint(CacheItemPoolInterface::class, package: 'cache/memcached-adapter', constraint: '^1.0 || ^2.0 || ^3.0')]
#[Hint(CacheItemPoolInterface::class, package: 'matthiasmullie/scrapbook', constraint: '^1.0')]
#[Hint(CacheItemPoolInterface::class, package: 'neos/cache', constraint: '^7.0 || ^8.0 || ^9.0')]
#[Hint(CacheItemPoolInterface::class, package: 'apix/cache', constraint: '^1.2')]
#[Hint(CacheItemPoolInterface::class, package: 'cache/chain-adapter', constraint: '^1.0 || ^2.0')]
#[Hint(CacheItemPoolInterface::class, package: 'cache/doctrine-adapter', constraint: '^1.0 || ^2.0 || ^3.0')]
#[Hint(CacheItemPoolInterface::class, package: 'cache/memcache-adapter', constraint: '^1.0 || ^2.0 || ^3.0')]
#[Hint(CacheItemPoolInterface::class, package: 'psx/cache', constraint: '^1.0')]
#[Hint(CacheItemPoolInterface::class, package: 'cache/mongodb-adapter', constraint: '^1.0 || ^2.0 || ^3.0')]
#[Hint(CacheItemPoolInterface::class, package: 'phpfastcache/phpfastcache', constraint: '^9.0')]
final class Psr6
{
    #[Builds([CacheItemPoolInterface::class, CacheInterface::class], package: 'cache/array-adapter', constraint: '^1.0 || ^2.0 || ^3.0')]
    public static function arrayAdapter(): CacheItemPoolInterface&CacheInterface
    {
        return new \Cache\Adapter\PHPArray\ArrayCachePool();
    }

    #[Builds(CacheItemPoolInterface::class, package: 'tedivm/stash', constraint: '^0.16 || ^0.17 || ^0.18 || ^1.0')]
    public static function stash(): CacheItemPoolInterface
    {
        return new \Stash\Pool();
    }

    #[Builds([CacheItemPoolInterface::class, CacheInterface::class], package: 'cache/apcu-adapter', constraint: '^1.0 || ^2.0 || ^3.0')]
    public static function apcuAdapter(): CacheItemPoolInterface&CacheInterface
    {
        return extension_loaded('apcu') ? new \Cache\Adapter\Apcu\ApcuCachePool() : throw new RuntimeException('cache/apcu-adapter needs the APCu extension.');
    }

    #[Builds([CacheItemPoolInterface::class, CacheInterface::class], package: 'cache/void-adapter', constraint: '^1.0 || ^2.0 || ^3.0')]
    public static function voidAdapter(): CacheItemPoolInterface&CacheInterface
    {
        return new \Cache\Adapter\Void\VoidCachePool();
    }

    #[Builds(CacheItemPoolInterface::class, package: 'beste/in-memory-cache', constraint: '^1.1')]
    public static function besteInMemory(): CacheItemPoolInterface
    {
        return new \Beste\Cache\InMemoryCache();
    }
}
