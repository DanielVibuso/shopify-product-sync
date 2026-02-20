<?php

use Application\Product\ProductRepositoryInterface;
use Domain\Product\Product;

beforeEach(function () {
    $this->repository = app(ProductRepositoryInterface::class);
});

it('persists and finds by shopify_id', function () {
    $product = Product::create('ext-123', 'Repo Test', '42.00', true);
    $this->repository->save($product);

    $found = $this->repository->findByShopifyId('ext-123');
    expect($found)->not->toBeNull()
        ->and($found->title())->toBe('Repo Test')
        ->and($found->id())->not->toBeNull();
});

it('listAll returns ProductReadDto array', function () {
    $this->repository->save(Product::create('id-1', 'First', '1.00', true));
    $this->repository->save(Product::create('id-2', 'Second', '2.00', false));

    $list = $this->repository->listAll();
    expect($list)->toHaveCount(2)
        ->and($list[0]->shopifyId)->toBe('id-1')
        ->and($list[0]->title)->toBe('First')
        ->and($list[1]->active)->toBeFalse();
});

it('save updates existing product', function () {
    $product = Product::create('up-1', 'Before', '10.00', true);
    $this->repository->save($product);
    $loaded = $this->repository->findByShopifyId('up-1');
    $loaded->rename('After');
    $loaded->changePrice('20.00');
    $this->repository->save($loaded);

    $again = $this->repository->findByShopifyId('up-1');
    expect($again->title())->toBe('After')
        ->and($again->price())->toBe('20.00');
});
