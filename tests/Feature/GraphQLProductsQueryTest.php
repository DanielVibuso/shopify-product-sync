<?php

use Application\Product\ProductRepositoryInterface;
use Domain\Product\Product;

beforeEach(function () {
    $this->repository = app(ProductRepositoryInterface::class);
});

it('returns products via GraphQL products query', function () {
    $this->repository->save(Product::create('gid-1', 'GraphQL Product', '29.99', true));
    $this->repository->save(Product::create('gid-2', 'Second Item', '0', false));

    $response = $this->postJson('/api/graphql', [
        'query' => 'query { products { id shopifyId title price active } }',
    ]);

    $response->assertOk();
    $response->assertJsonStructure([
        'data' => [
            'products' => [
                '*' => ['id', 'shopifyId', 'title', 'price', 'active'],
            ],
        ],
    ]);

    $products = $response->json('data.products');
    expect($products)->toHaveCount(2);

    $first = collect($products)->firstWhere('shopifyId', 'gid-1');
    expect($first)->not->toBeNull()
        ->and($first['title'])->toBe('GraphQL Product')
        ->and($first['price'])->toBe('29.99')
        ->and($first['active'])->toBeTrue();

    $second = collect($products)->firstWhere('shopifyId', 'gid-2');
    expect($second)->not->toBeNull()
        ->and($second['title'])->toBe('Second Item')
        ->and($second['active'])->toBeFalse();
});

it('returns empty products list when no products exist', function () {
    $response = $this->postJson('/api/graphql', [
        'query' => 'query { products { id shopifyId title price active } }',
    ]);

    $response->assertOk();
    $response->assertJsonPath('data.products', []);
});
