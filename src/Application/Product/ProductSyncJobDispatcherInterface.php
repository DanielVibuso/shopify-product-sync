<?php

namespace Application\Product;

use Application\Product\Dto\ProductData;

/**
 * Port for dispatching product synchronization jobs.
 * Implementation is in Infrastructure layer.
 */
interface ProductSyncJobDispatcherInterface
{
    /**
     * Dispatch a job to synchronize a single product.
     */
    public function dispatchSyncJob(ProductData $productData): void;
}
