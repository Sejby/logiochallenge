<?php

declare(strict_types=1);

namespace App\Database;

final class MySqlDriver implements DatabaseDriverInterface
{
    public function findById(string $id): array
    {
        throw new \Exception('Mysql Driver');
    }
}
