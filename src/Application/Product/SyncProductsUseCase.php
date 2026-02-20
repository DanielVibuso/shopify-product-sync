<?php

namespace Application\Product;

use Application\Product\Dto\ProductData;
use Application\Shopify\ShopifyGatewayInterface;
use Illuminate\Contracts\Bus\Dispatcher;
use Infrastructure\Jobs\SyncSingleProductJob;

/**
 * Orchestrates synchronization: fetch from Shopify, map to DTOs, dispatch one job per product.
 * Does not process in batch; each product is handled asynchronously in its own transaction.
 */
final class SyncProductsUseCase
{
    public function __construct(
        private ShopifyGatewayInterface $shopifyGateway,
        private Dispatcher $dispatcher,
    ) {
    }

    /**
     * Fetch products from Shopify, map to internal DTOs, dispatch a job per product.
     * Errors in individual products are handled by the job (log + retry); this method only
     * fails if fetching the list fails.
     */
    public function execute(): void
    {
        $rawList = $this->shopifyGateway->fetchProducts();

        foreach ($rawList as $raw) {
            $dto = $this->mapToProductData($raw);
            $this->dispatcher->dispatch(new SyncSingleProductJob(
                shopifyId: $dto->shopifyId,
                title: $dto->title,
                price: $dto->price,
                active: $dto->active,
            ));
        }
    }

    /**
     * Anti-Corruption Layer: map external Shopify-shaped array to internal ProductData.
     *
     * @param array{id: string, title: string, price: string, status: string} $raw
     */
    private function mapToProductData(array $raw): ProductData
    {
        $status = $raw['status'] ?? 'active';
        $active = strtolower($status) === 'active';

        return new ProductData(
            shopifyId: (string) $raw['id'],
            title: trim($raw['title'] ?? ''),
            price: $raw['price'] ?? '0',
            active: $active,
        );
    }
}
