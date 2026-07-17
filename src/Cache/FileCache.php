<?php

declare(strict_types=1);

namespace App\Cache;

final class FileCache implements CacheInterface
{
    public function __construct(
        private readonly string $directory,
    ) {
    }

    public function get(string $key): ?array
    {
        $path = $this->pathFor($key);

        if (!is_file($path)) {
            return null;
        }

        $content = file_get_contents($path);
        if ($content === false) {
            return null;
        }

        $data = json_decode($content, true);

        return \is_array($data) ? $data : null;
    }

    public function set(string $key, array $data): void
    {
        if (!is_dir($this->directory)) {
            mkdir($this->directory, 0775, recursive: true);
        }

        file_put_contents(
            $this->pathFor($key),
            json_encode($data, JSON_THROW_ON_ERROR),
            LOCK_EX,
        );
    }

    private function pathFor(string $key): string
    {
        return (string) $this->directory . '/' . sha1($key) . '.json';
    }
}
