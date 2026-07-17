<?php

declare(strict_types=1);

namespace App\Service;

use App\Cache\CacheInterface;
use App\Counter\HitCounterInterface;
use App\Database\DatabaseDriverInterface;

final class ProductService
{
    public function __construct(
        private readonly DatabaseDriverInterface $database,
        private readonly CacheInterface $cache,
        private readonly HitCounterInterface $hitCounter,
    ) {
    }

    /**
     * @return array<string, mixed>
     */
    public function getProduct(string $id): array
    {
        $product = $this->cache->get($id);

        if ($product === null) {
            $product = $this->database->findById($id);
            $this->cache->set($id, $product);
        }

        $this->hitCounter->increment($id);

        return $product;
    }
}
