<?php

declare(strict_types=1);

namespace App\Bootstrap;

use App\Cache\CacheInterface;
use App\Cache\FileCache;
use App\Cache\RedisCache;
use App\Enum\CacheBackend;
use App\Enum\CounterBackend;
use App\Enum\DatabaseBackend;
use App\Controller\ProductController;
use App\Counter\FileHitCounter;
use App\Counter\HitCounterInterface;
use App\Counter\RedisHitCounter;
use App\Database\IElasticSearchDriver;
use App\Database\IMySQLDriver;
use App\Service\ProductService;

final class ServiceFactory
{
    /**
     * @param array<string, mixed> $config
     */
    public function __construct(
        private readonly array $config,
        private readonly IElasticSearchDriver $elasticSearchDriver,
        private readonly IMySQLDriver $mySqlDriver,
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

    private function createDatabaseDriver(): IElasticSearchDriver|IMySQLDriver
    {
        return match (DatabaseBackend::from($this->config['database'])) {
            DatabaseBackend::ElasticSearch => $this->elasticSearchDriver,
            DatabaseBackend::MySql => $this->mySqlDriver,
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
