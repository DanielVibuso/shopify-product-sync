<?php

namespace App\Providers;

use Application\Product\ProductRepositoryInterface;
use Application\Product\ProductSyncJobDispatcherInterface;
use Application\Product\TransactionManagerInterface;
use Application\Shopify\ShopifyGatewayInterface;
use Faker\Factory;
use Faker\Generator;
use Illuminate\Support\ServiceProvider;
use Infrastructure\Persistence\EloquentProductRepository;
use Infrastructure\Persistence\LaravelTransactionManager;
use Infrastructure\Product\LaravelProductSyncJobDispatcher;
use Infrastructure\Shopify\MockShopifyGateway;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(
            ProductRepositoryInterface::class,
            EloquentProductRepository::class
        );

        $this->app->bind(
            TransactionManagerInterface::class,
            LaravelTransactionManager::class
        );

        $this->app->bind(Generator::class, fn () => Factory::create());

        $this->app->bind(
            ShopifyGatewayInterface::class,
            MockShopifyGateway::class
        );

        $this->app->bind(
            ProductSyncJobDispatcherInterface::class,
            LaravelProductSyncJobDispatcher::class
        );
    }

    public function boot(): void
    {
        //
    }
}

