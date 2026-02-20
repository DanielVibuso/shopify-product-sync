<?php

namespace Application\Shopify;

/**
 * Port for fetching products from Shopify.
 * Implementation is in Infrastructure (mock or real API).
 */
interface ShopifyGatewayInterface
{
    /**
     * @return list<array{id: string, title: string, price: string, status: string}>
     */
    public function fetchProducts(): array;
}
