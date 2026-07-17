<?php

declare(strict_types=1);

namespace App\Bootstrap;

use App\Cache\CacheInterface;
use App\Cache\FileCache;
use App\Cache\RedisCache;
use App\Config\CacheBackend;
use App\Config\CounterBackend;
use App\Config\DatabaseBackend;
use App\Controller\ProductController;
use App\Counter\FileHitCounter;
use App\Counter\HitCounterInterface;
use App\Counter\RedisHitCounter;
use App\Database\DatabaseDriverInterface;
use App\Database\ElasticSearchDriver;
use App\Database\MySqlDriver;
use App\Service\ProductService;

final class ServiceFactory
{
    /**
     * @param array<string, mixed> $config
     */
    public function __construct(
        private readonly array $config,
    ) {
    }

    public function createProductController(): ProductController
    {
        return new ProductController(
            new ProductService(
                $this->createDatabaseDriver(),
                $this->createCache(),
                $this->createHitCounter(),
            ),
        );
    }

    private function createDatabaseDriver(): DatabaseDriverInterface
    {
        return match (DatabaseBackend::from($this->config['database'])) {
            DatabaseBackend::ElasticSearch => new ElasticSearchDriver(),
            DatabaseBackend::MySql => new MySqlDriver(),
        };
    }

    private function createCache(): CacheInterface
    {
        return match (CacheBackend::from($this->config['cache'])) {
            CacheBackend::File => new FileCache($this->config['file_cache']['directory']),
            CacheBackend::Redis => new RedisCache($this->createRedisConnection()),
        };
    }

    private function createHitCounter(): HitCounterInterface
    {
        return match (CounterBackend::from($this->config['counter'])) {
            CounterBackend::Redis => new RedisHitCounter($this->createRedisConnection()),
            CounterBackend::File => new FileHitCounter($this->config['file_counter']['path']),
        };
    }

    private function createRedisConnection(): \Redis
    {
        $redis = new \Redis();
        $redis->connect($this->config['redis']['host'], $this->config['redis']['port']);

        return $redis;
    }
}
