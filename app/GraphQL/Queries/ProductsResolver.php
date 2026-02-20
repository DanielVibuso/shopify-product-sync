<?php

namespace App\GraphQL\Queries;

use Application\Product\Query\ListProductsQuery;

/**
 * Thin resolver: delegates to Application layer. No DB or Domain leakage.
 */
final class ProductsResolver
{
    public function __construct(
        private ListProductsQuery $listProductsQuery,
    ) {
    }

    /**
     * @return list<array{id: int, shopifyId: string, title: string, price: string, active: bool}>
     */
    public function __invoke(): array
    {
        $dtos = $this->listProductsQuery->execute();

        return array_map(
            fn ($dto) => [
                'id' => $dto->id,
                'shopifyId' => $dto->shopifyId,
                'title' => $dto->title,
                'price' => $dto->price,
                'active' => $dto->active,
            ],
            $dtos
        );
    }
}
