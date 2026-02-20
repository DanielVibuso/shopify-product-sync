<?php

use Application\Product\Dto\ProductData;
use Application\Product\ProductRepositoryInterface;
use Application\Product\SyncSingleProductUseCase;
use Domain\Product\Product;

beforeEach(function () {
    $this->useCase = app(SyncSingleProductUseCase::class);
    $this->repository = app(ProductRepositoryInterface::class);
});

it('creates product when not exists', function () {
    $data = new ProductData('shopify-1', 'Test Product', '19.99', true);
    $this->useCase->execute($data);

    $product = $this->repository->findByShopifyId('shopify-1');
    expect($product)->not->toBeNull()
        ->and($product->title())->toBe('Test Product')
        ->and($product->price())->toBe('19.99')
        ->and($product->isActive())->toBeTrue();
});

it('updates product when exists (idempotent second run)', function () {
    $data1 = new ProductData('shopify-1', 'Original', '10.00', true);
    $this->useCase->execute($data1);

    $data2 = new ProductData('shopify-1', 'Updated Title', '15.00', false);
    $this->useCase->execute($data2);

    $product = $this->repository->findByShopifyId('shopify-1');
    expect($product->title())->toBe('Updated Title')
        ->and($product->price())->toBe('15.00')
        ->and($product->isActive())->toBeFalse();
});

it('multiple executions produce same state (idempotency)', function () {
    $data = new ProductData('shopify-1', 'Same', '99.00', true);
    $this->useCase->execute($data);
    $this->useCase->execute($data);
    $this->useCase->execute($data);

    $all = $this->repository->listAll();
    expect($all)->toHaveCount(1)
        ->and($all[0]->title)->toBe('Same')
        ->and($all[0]->price)->toBe('99.00');
});
