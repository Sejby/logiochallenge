<?php

declare(strict_types=1);

namespace App\Cache;

final class RedisCache implements CacheInterface
{
    public function __construct(
        private readonly \Redis $redis,
        private readonly string $keyPrefix = 'product:cache:',
    ) {
    }

    public function get(string $key): ?array
    {
        $value = $this->redis->get((string) $this->keyPrefix . $key);

        if (!\is_string($value)) {
            return null;
        }

        $data = json_decode($value, true);

        return \is_array($data) ? $data : null;
    }

    public function set(string $key, array $data): void
    {
        $this->redis->set((string) $this->keyPrefix . $key, json_encode($data, JSON_THROW_ON_ERROR));
    }
}
