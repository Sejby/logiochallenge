<?php

declare(strict_types=1);

namespace App\Counter;

final class RedisHitCounter implements HitCounterInterface
{
    public function __construct(
        private readonly \Redis $redis,
        private readonly string $keyPrefix = 'product:hits:',
    ) {
    }

    public function increment(string $productId): void
    {
        $this->redis->incr((string) $this->keyPrefix . $productId);
    }
}
