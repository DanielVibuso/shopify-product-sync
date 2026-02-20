<?php

namespace Application\Product\Dto;

/**
 * Read DTO for exposing product to interface adapters (e.g. GraphQL).
 * Domain entity is not leaked.
 */
final readonly class ProductReadDto
{
    public function __construct(
        public int $id,
        public string $shopifyId,
        public string $title,
        public string $price,
        public bool $active,
    ) {
    }
}
