<?php

declare(strict_types=1);

return [
    'database' => 'elasticsearch',
    'cache' => 'file',
    'counter' => 'redis',

    'file_cache' => [
        'directory' => __DIR__ . '/../var/cache/products',
    ],
    'file_counter' => [
        'path' => __DIR__ . '/../var/product-hits.txt',
    ],
    'redis' => [
        'host' => '127.0.0.1',
        'port' => 6379,
    ],
];
