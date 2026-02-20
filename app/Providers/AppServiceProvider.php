<?php

namespace App\Providers;

use Application\Product\ProductRepositoryInterface;
use Application\Shopify\ShopifyGatewayInterface;
use Faker\Factory;
use Faker\Generator;
use Illuminate\Support\ServiceProvider;
use Infrastructure\Persistence\EloquentProductRepository;
use Infrastructure\Shopify\MockShopifyGateway;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(
            ProductRepositoryInterface::class,
            EloquentProductRepository::class
        );

        $this->app->bind(Generator::class, fn () => Factory::create());

        $this->app->bind(
            ShopifyGatewayInterface::class,
            MockShopifyGateway::class
        );
    }

    public function boot(): void
    {
        //
    }
}
