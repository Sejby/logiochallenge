<?php

declare(strict_types=1);

namespace App\Controller;

use App\Service\ProductService;

final class ProductController
{
    public function __construct(
        private readonly ProductService $productService,
    ) {
    }

    public function detail(string $id): string
    {
        return json_encode(
            $this->productService->getProduct($id)
        );
    }
}
