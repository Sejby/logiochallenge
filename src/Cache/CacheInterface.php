<?php

declare(strict_types=1);

namespace App\Cache;

interface CacheInterface
{
    /**
     * @return array<string, mixed>|null
     */
    public function get(string $key): ?array;

    /**
     * @param array<string, mixed> $data
     */
    public function set(string $key, array $data): void;
}
