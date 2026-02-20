<?php

namespace Application\Product\Dto;

/**
 * Internal DTO for product data. Used by Application layer only.
 * Not a Shopify shape; part of the Anti-Corruption Layer.
 */
final readonly class ProductData
{
    public function __construct(
        public string $shopifyId,
        public string $title,
        public string $price,
        public bool $active,
    ) {
    }
}
