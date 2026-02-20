<?php

namespace Application\Product\Query;

use Application\Product\ProductRepositoryInterface;

/**
 * Application service for listing products (e.g. for GraphQL).
 * Returns DTOs, not Domain entities.
 */
final class ListProductsQuery
{
    public function __construct(
        private ProductRepositoryInterface $repository,
    ) {
    }

    /**
     * @return list<ProductReadDto>
     */
    public function execute(): array
    {
        return $this->repository->listAll();
    }
}
