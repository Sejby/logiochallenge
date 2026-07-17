<?php

declare(strict_types=1);

namespace App\Enum;

enum CounterBackend: string
{
    case Redis = 'redis';
    case File = 'file';
}
