<?php

namespace Application\Product;

use Application\Product\Dto\ProductReadDto;
use Domain\Product\Product;

interface ProductRepositoryInterface
{
    public function findByShopifyId(string $shopifyId): ?Product;

    /**
     * Persist product. Create or update. Uses locking when updating for consistency.
     */
    public function save(Product $product): void;

    /**
     * @return list<ProductReadDto>
     */
    public function listAll(): array;
}
