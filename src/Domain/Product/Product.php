<?php

namespace Domain\Product;

use Domain\Product\Exceptions\InvalidPriceException;
use Domain\Product\Exceptions\InvalidProductStateException;

/**
 * Rich Product entity. Encapsulates state, invariants, and business rules.
 * No public setters; all mutations via intent-revealing methods.
 */
final class Product
{
    private function __construct(
        private ?int $id,
        private string $shopifyId,
        private string $title,
        private string $price,
        private bool $active,
    ) {
    }

    public function id(): ?int
    {
        return $this->id;
    }

    public function shopifyId(): string
    {
        return $this->shopifyId;
    }

    public function title(): string
    {
        return $this->title;
    }

    public function price(): string
    {
        return $this->price;
    }

    public function isActive(): bool
    {
        return $this->active;
    }

    /**
     * Create a new product (not yet persisted). Used when syncing a new product from Shopify.
     */
    public static function create(
        string $shopifyId,
        string $title,
        string $price,
        bool $active = true,
    ): self {
        self::assertValidPrice($price);
        self::assertValidTitle($title);

        return new self(null, $shopifyId, $title, $price, $active);
    }

    /**
     * Reconstitute from persistence. Used by repository when loading existing product.
     */
    public static function reconstitute(
        int $id,
        string $shopifyId,
        string $title,
        string $price,
        bool $active,
    ): self {
        self::assertValidPrice($price);
        self::assertValidTitle($title);

        return new self($id, $shopifyId, $title, $price, $active);
    }

    public function changePrice(string $newPrice): void
    {
        self::assertValidPrice($newPrice);
        if ($this->price === $newPrice) {
            return; // idempotent: no state change
        }
        $this->price = $newPrice;
    }

    public function rename(string $newTitle): void
    {
        self::assertValidTitle($newTitle);
        if ($this->title === $newTitle) {
            return; // idempotent
        }
        $this->title = $newTitle;
    }

    public function activate(): void
    {
        if ($this->active) {
            return; // idempotent
        }
        $this->active = true;
    }

    public function deactivate(): void
    {
        if (! $this->active) {
            return; // idempotent
        }
        $this->active = false;
    }

    /**
     * Apply active state from external source. Idempotent.
     */
    public function setActiveState(bool $active): void
    {
        if ($this->active === $active) {
            return;
        }
        $this->active = $active;
    }

    private static function assertValidPrice(string $price): void
    {
        if ($price === '') {
            throw InvalidPriceException::negative();
        }
        $numeric = ltrim($price, '0');
        if ($numeric === '' || $numeric === '.') {
            return; // "0" or "0.00" is valid
        }
        if ((float) $price < 0) {
            throw InvalidPriceException::negative();
        }
    }

    private static function assertValidTitle(string $title): void
    {
        if (trim($title) === '') {
            throw InvalidProductStateException::emptyTitle();
        }
    }
}
