<?php

declare(strict_types=1);

namespace App\Config;

enum CounterBackend: string
{
    case Redis = 'redis';
    case File = 'file';
}
