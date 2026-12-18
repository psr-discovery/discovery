<?php

declare(strict_types=1);

namespace PsrDiscovery\Internal\Providers;

use Psr\SimpleCache\CacheInterface;
use PsrDiscovery\Internal\Hint;

#[Hint(CacheInterface::class, package: 'laravel/framework', constraint: '^12.0 || ^13.0')]
#[Hint(CacheInterface::class, package: 'illuminate/cache', constraint: '^12.0 || ^13.0')]
#[Hint(CacheInterface::class, package: 'symfony/cache', constraint: '^3.3 || ^4.0 || ^5.0 || ^6.0 || ^7.0 || ^8.0')]
#[Hint(CacheInterface::class, package: 'symfony/symfony', constraint: '^3.3 || ^4.0 || ^5.0 || ^6.0 || ^7.0 || ^8.0')]
#[Hint(CacheInterface::class, package: 'cakephp/cakephp', constraint: '^4.0 || ^5.0')]
#[Hint(CacheInterface::class, package: 'cakephp/cache', constraint: '^4.0 || ^5.0')]
#[Hint(CacheInterface::class, package: 'laminas/laminas-cache', constraint: '^3.0 || ^4.0')]
#[Hint(CacheInterface::class, package: 'neos/cache', constraint: '^7.0 || ^8.0 || ^9.0')]
#[Hint(CacheInterface::class, package: 'nette/caching', constraint: '^3.3.1 || ^4.0')]
#[Hint(CacheInterface::class, package: 'spiral/cache', constraint: '^3.0')]
#[Hint(CacheInterface::class, package: 'hyperf/cache', constraint: '^2.0 || ^3.0')]
#[Hint(CacheInterface::class, package: 'yiisoft/cache', constraint: '^1.0 || ^2.0 || ^3.0')]
#[Hint(CacheInterface::class, package: 'yiisoft/cache-file', constraint: '^1.0 || ^2.0 || ^3.0')]
#[Hint(CacheInterface::class, package: 'yiisoft/cache-redis', constraint: '^1.0 || ^2.0')]
#[Hint(CacheInterface::class, package: 'yiisoft/cache-db', constraint: '^1.0')]
#[Hint(CacheInterface::class, package: 'yiisoft/cache-apcu', constraint: '^1.0')]
#[Hint(CacheInterface::class, package: 'yiisoft/cache-memcached', constraint: '^1.0 || ^2.0')]
#[Hint(CacheInterface::class, package: 'cache/filesystem-adapter', constraint: '^1.0 || ^2.0 || ^3.0')]
#[Hint(CacheInterface::class, package: 'cache/redis-adapter', constraint: '^1.0 || ^2.0 || ^3.0')]
#[Hint(CacheInterface::class, package: 'cache/predis-adapter', constraint: '^1.0 || ^2.0 || ^3.0')]
#[Hint(CacheInterface::class, package: 'cache/memcached-adapter', constraint: '^1.0 || ^2.0 || ^3.0')]
#[Hint(CacheInterface::class, package: 'cache/memcache-adapter', constraint: '^1.0 || ^2.0 || ^3.0')]
#[Hint(CacheInterface::class, package: 'cache/doctrine-adapter', constraint: '^1.0 || ^2.0 || ^3.0')]
#[Hint(CacheInterface::class, package: 'cache/mongodb-adapter', constraint: '^1.0 || ^2.0 || ^3.0')]
#[Hint(CacheInterface::class, package: 'cache/illuminate-adapter', constraint: '^0.4 || ^1.0 || ^2.0')]
#[Hint(CacheInterface::class, package: 'cache/chain-adapter', constraint: '^2.0')]
#[Hint(CacheInterface::class, package: 'phpfastcache/phpfastcache', constraint: '^9.0')]
#[Hint(CacheInterface::class, package: 'matthiasmullie/scrapbook', constraint: '^1.4')]
#[Hint(CacheInterface::class, package: 'voku/simple-cache', constraint: '^4.0 || ^5.0 || ^6.0')]
#[Hint(CacheInterface::class, package: 'sabre/cache', constraint: '^1.0 || ^2.0')]
#[Hint(CacheInterface::class, package: 'chillerlan/php-cache', constraint: '^4.0 || ^5.0')]
#[Hint(CacheInterface::class, package: 'desarrolla2/cache', constraint: '^3.0')]
#[Hint(CacheInterface::class, package: 'kodus/file-cache', constraint: '^1.0 || ^2.0')]
#[Hint(CacheInterface::class, package: 'cache/simple-cache-bridge', constraint: '^1.0 || ^2.0')]
#[Hint(CacheInterface::class, package: 'topthink/framework', constraint: '^6.0 || ^8.0')]
#[Hint(CacheInterface::class, package: 'spiral/roadrunner-kv', constraint: '^2.0 || ^3.0 || ^4.0')]
#[Hint(CacheInterface::class, package: 'roadrunner/kv', constraint: '^4.5')]
final class Psr16 {}
