<?php

namespace Application\Product;

use Application\Product\Dto\ProductData;
use Domain\Product\Product;
use Throwable;

/**
 * Syncs a single product from external data into the local system.
 * Wraps the operation in a transaction. Idempotent when run multiple times
 * with the same ProductData (same shopify_id).
 */
final class SyncSingleProductUseCase
{
    public function __construct(
        private ProductRepositoryInterface $repository,
        private TransactionManagerInterface $transactionManager,
    ) {
    }

    /**
     * Execute sync for one product. On domain or persistence failure, log and rethrow
     * so the job can retry. Caller is responsible for error continuation (e.g. job fails, others continue).
     */
    public function execute(ProductData $data): void
    {
        $this->transactionManager->transaction(function () use ($data) {
            $product = $this->repository->findByShopifyId($data->shopifyId);

            if ($product === null) {
                $product = Product::create(
                    $data->shopifyId,
                    $data->title,
                    $data->price,
                    $data->active,
                );
            } else {
                $product->rename($data->title);
                $product->changePrice($data->price);
                $product->setActiveState($data->active);
            }

            $this->repository->save($product);
        });
    }
}
