<?php

declare(strict_types=1);

namespace App\Config;

enum DatabaseBackend: string
{
    case ElasticSearch = 'elasticsearch';
    case MySql = 'mysql';
}
