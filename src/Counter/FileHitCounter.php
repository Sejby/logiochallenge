<?php

declare(strict_types=1);

namespace App\Counter;

final class FileHitCounter implements HitCounterInterface
{
    public function __construct(
        private readonly string $filePath,
    ) {
    }

    public function increment(string $productId): void
    {
        $handle = fopen($this->filePath, 'c+');
        if ($handle === false) {
            throw new \RuntimeException(\sprintf('Cannot open counter file "%s".', $this->filePath));
        }

        try {
            flock($handle, LOCK_EX);

            $counts = $this->parse(stream_get_contents($handle) ?: '');
            $counts[$productId] = ($counts[$productId] ?? 0) + 1;

            ftruncate($handle, 0);
            rewind($handle);
            fwrite($handle, $this->serialize($counts));
        } finally {
            flock($handle, LOCK_UN);
            fclose($handle);
        }
    }

    /**
     * @return array<string, int>
     */
    private function parse(string $content): array
    {
        $counts = [];

        foreach (explode("\n", trim($content)) as $line) {
            if ($line === '') {
                continue;
            }
            [$id, $count] = explode(':', $line, 2);
            $counts[$id] = (int) $count;
        }

        return $counts;
    }

    /**
     * @param array<string, int> $counts
     */
    private function serialize(array $counts): string
    {
        $lines = [];
        foreach ($counts as $id => $count) {
            $lines[] = (string) $id . ':' . $count;
        }

        return implode("\n", $lines) . "\n";
    }
}
