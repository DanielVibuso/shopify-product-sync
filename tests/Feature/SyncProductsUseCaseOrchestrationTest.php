<?php

use Application\Product\SyncProductsUseCase;
use Application\Shopify\ShopifyGatewayInterface;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Queue;

beforeEach(function () {
    Queue::fake();
    Config::set('shopify.mock.product_count', 3);
    Config::set('shopify.mock.seed', 1);
    $this->gateway = app(ShopifyGatewayInterface::class);
});

it('dispatches one job per product from gateway', function () {
    $useCase = app(SyncProductsUseCase::class);
    $useCase->execute();

    Queue::assertPushed(\Infrastructure\Jobs\SyncSingleProductJob::class, 3);
});

it('maps gateway data into job payload (ACL)', function () {
    $useCase = app(SyncProductsUseCase::class);
    $useCase->execute();

    Queue::assertPushed(\Infrastructure\Jobs\SyncSingleProductJob::class, function ($job) {
        return $job->shopifyId !== null
            && $job->title !== null
            && $job->price !== null
            && isset($job->active);
    });
});
