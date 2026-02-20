<?php

namespace Infrastructure\Jobs;

use Application\Product\Dto\ProductData;
use Application\Product\SyncSingleProductUseCase;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Throwable;

class SyncSingleProductJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    public int $tries = 3;

    public function __construct(
        public string $shopifyId,
        public string $title,
        public string $price,
        public bool $active,
    ) {
        $this->onQueue('default');
    }

    public function handle(SyncSingleProductUseCase $useCase): void
    {
        try {
            $data = new ProductData(
                shopifyId: $this->shopifyId,
                title: $this->title,
                price: $this->price,
                active: $this->active,
            );
            $useCase->execute($data);
        } catch (Throwable $e) {
            Log::error('SyncSingleProductJob failed', [
                'shopify_id' => $this->shopifyId,
                'message' => $e->getMessage(),
                'exception' => $e,
            ]);
            throw $e; // so the job is retried
        }
    }
}
