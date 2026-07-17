<?php

declare(strict_types=1);

namespace App\Counter;

interface HitCounterInterface
{
    public function increment(string $productId): void;
}
