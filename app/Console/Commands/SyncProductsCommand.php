<?php

namespace App\Console\Commands;

use Application\Product\SyncProductsUseCase;
use Illuminate\Console\Command;

class SyncProductsCommand extends Command
{
    protected $signature = 'products:sync';

    protected $description = 'Fetch products from Shopify and dispatch one job per product for sync';

    public function handle(SyncProductsUseCase $useCase): int
    {
        $useCase->execute();
        $this->info('Sync jobs dispatched. Process with queue:work.');

        return self::SUCCESS;
    }
}
