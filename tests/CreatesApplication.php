<?php

namespace Tests;

use Application\Product\ProductRepositoryInterface;
use Application\Product\ProductSyncJobDispatcherInterface;
use Application\Product\TransactionManagerInterface;
use Application\Shopify\ShopifyGatewayInterface;
use Illuminate\Foundation\Application;
use Infrastructure\Persistence\EloquentProductRepository;
use Infrastructure\Persistence\LaravelTransactionManager;
use Infrastructure\Product\LaravelProductSyncJobDispatcher;
use Infrastructure\Shopify\MockShopifyGateway;

trait CreatesApplication
{
    public function createApplication(): Application
    {
        // Clear bootstrap cache so config/app.php and all providers (incl. AppServiceProvider) load fresh
        $cacheDir = __DIR__.'/../bootstrap/cache';
        foreach (['config.php', 'services.php', 'packages.php'] as $file) {
            $path = $cacheDir.'/'.$file;
            if (file_exists($path)) {
                @unlink($path);
            }
        }

        $app = require __DIR__.'/../bootstrap/app.php';
        $app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

        // Ensure bindings in case cache was already cleared but provider list still wrong
        if (! $app->bound(ProductRepositoryInterface::class)) {
            $app->bind(ProductRepositoryInterface::class, EloquentProductRepository::class);
            $app->bind(TransactionManagerInterface::class, LaravelTransactionManager::class);
            $app->bind(ShopifyGatewayInterface::class, MockShopifyGateway::class);
            $app->bind(ProductSyncJobDispatcherInterface::class, LaravelProductSyncJobDispatcher::class);
        }

        return $app;
    }
}
