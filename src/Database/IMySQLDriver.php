<?php

declare(strict_types=1);

namespace App\Database;

interface IMySQLDriver
{
    /**
     * @param string $id
     * @return array
     */
    public function findById(string $id): array;
}
