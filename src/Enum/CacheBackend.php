<?php

declare(strict_types=1);

namespace App\Enum;

enum CacheBackend: string
{
    case File = 'file';
    case Redis = 'redis';
}
