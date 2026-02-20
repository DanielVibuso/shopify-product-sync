<?php

namespace Infrastructure\Product;

use Application\Product\Dto\ProductData;
use Application\Product\ProductSyncJobDispatcherInterface;
use Illuminate\Contracts\Bus\Dispatcher;
use Infrastructure\Jobs\SyncSingleProductJob;

/**
 * Concrete implementation of product sync job dispatcher using Laravel's Bus dispatcher.
 */
final class LaravelProductSyncJobDispatcher implements ProductSyncJobDispatcherInterface
{
    public function __construct(
        private Dispatcher $dispatcher,
    ) {
    }

    public function dispatchSyncJob(ProductData $productData): void
    {
        $this->dispatcher->dispatch(new SyncSingleProductJob(
            shopifyId: $productData->shopifyId,
            title: $productData->title,
            price: $productData->price,
            active: $productData->active,
        ));
    }
}
