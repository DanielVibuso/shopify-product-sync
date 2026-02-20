<?php

namespace Infrastructure\Persistence;

use Application\Product\Dto\ProductReadDto;
use Application\Product\ProductRepositoryInterface;
use Domain\Product\Product;
use Illuminate\Support\Facades\DB;
use Infrastructure\Persistence\Eloquent\ProductModel;
use Throwable;

class EloquentProductRepository implements ProductRepositoryInterface
{
    public function findByShopifyId(string $shopifyId): ?Product
    {
        $model = ProductModel::where('shopify_id', $shopifyId)->lockForUpdate()->first();

        return $model ? $this->toDomain($model) : null;
    }

    public function save(Product $product): void
    {
        DB::transaction(function () use ($product) {
            if ($product->id() !== null) {
                $this->update($product);
            } else {
                $this->insert($product);
            }
        });
    }

    public function listAll(): array
    {
        return ProductModel::orderBy('id')->get()->map(
            fn (ProductModel $m) => new ProductReadDto(
                id: $m->id,
                shopifyId: $m->shopify_id,
                title: $m->title,
                price: (string) $m->price,
                active: $m->active,
            )
        )->all();
    }

    private function update(Product $product): void
    {
        $model = ProductModel::where('id', $product->id())->lockForUpdate()->first();
        if (! $model) {
            return;
        }
        $model->shopify_id = $product->shopifyId();
        $model->title = $product->title();
        $model->price = $product->price();
        $model->active = $product->isActive();
        $model->save();
    }

    private function insert(Product $product): void
    {
        try {
            ProductModel::create([
                'shopify_id' => $product->shopifyId(),
                'title' => $product->title(),
                'price' => $product->price(),
                'active' => $product->isActive(),
            ]);
        } catch (Throwable $e) {
            // Unique constraint violation: concurrent insert of same shopify_id. Load and update instead.
            if ($this->isUniqueConstraintViolation($e)) {
                $existing = ProductModel::where('shopify_id', $product->shopifyId())->lockForUpdate()->first();
                if ($existing) {
                    $reconstituted = Product::reconstitute(
                        $existing->id,
                        $existing->shopify_id,
                        $existing->title,
                        (string) $existing->price,
                        $existing->active,
                    );
                    $reconstituted->rename($product->title());
                    $reconstituted->changePrice($product->price());
                    $reconstituted->setActiveState($product->isActive());
                    $this->update($reconstituted);
                }
                return;
            }
            throw $e;
        }
    }

    private function toDomain(ProductModel $model): Product
    {
        return Product::reconstitute(
            $model->id,
            $model->shopify_id,
            $model->title,
            (string) $model->price,
            $model->active,
        );
    }

    private function isUniqueConstraintViolation(Throwable $e): bool
    {
        $message = $e->getMessage();
        $code = $e->getCode();

        return $code === 23000
            || str_contains($message, 'Duplicate entry')
            || str_contains($message, 'unique')
            || str_contains($message, '1062');
    }
}
