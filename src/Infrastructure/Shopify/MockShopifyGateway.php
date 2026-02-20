<?php

namespace Infrastructure\Shopify;

use Application\Shopify\ShopifyGatewayInterface;
use Faker\Generator;
use Illuminate\Contracts\Config\Repository as ConfigRepository;

/**
 * Mock Shopify adapter. Uses Faker to simulate variable product data.
 * For testing and development only; swap for real gateway in production.
 */
final class MockShopifyGateway implements ShopifyGatewayInterface
{
    public function __construct(
        private ConfigRepository $config,
        private Generator $faker,
    ) {
    }

    /**
     * @return list<array{id: string, title: string, price: string, status: string}>
     */
    public function fetchProducts(): array
    {
        $seed = $this->config->get('shopify.mock.seed');
        if ($seed !== null && $seed !== '') {
            $this->faker->seed((int) $seed);
        }

        $count = $this->config->get('shopify.mock.product_count', 10);
        $count = max(0, min($count, 500));

        $products = [];
        for ($i = 0; $i < $count; $i++) {
            $products[] = [
                'id' => 'gid://shopify/Product/'.(1000 + $i),
                'title' => $this->faker->words(3, true),
                'price' => (string) round($this->faker->randomFloat(2, 0.99, 999.99), 2),
                'status' => $this->faker->randomElement(['active', 'active', 'draft']), // bias to active
            ];
        }

        return $products;
    }
}
