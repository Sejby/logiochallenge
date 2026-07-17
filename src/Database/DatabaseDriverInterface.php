<?php

declare(strict_types=1);

namespace App\Database;

interface DatabaseDriverInterface
{
    /**
     * @return array<string, mixed> Product data
     */
    public function findById(string $id): array;
}
