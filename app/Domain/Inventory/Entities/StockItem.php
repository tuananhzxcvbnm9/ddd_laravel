<?php

declare(strict_types=1);

namespace App\Domain\Inventory\Entities;

use App\Domain\Inventory\ValueObjects\Sku;

final class StockItem
{
    public function __construct(
        private Sku $sku,
        private int $availableQuantity
    ) {
        if ($availableQuantity < 0) {
            throw new \InvalidArgumentException('Tồn kho không được âm.');
        }
    }

    public function sku(): Sku
    {
        return $this->sku;
    }

    public function availableQuantity(): int
    {
        return $this->availableQuantity;
    }

    public function adjust(int $delta): void
    {
        $newQuantity = $this->availableQuantity + $delta;

        if ($newQuantity < 0) {
            throw new \DomainException('Không đủ tồn kho để trừ.');
        }

        $this->availableQuantity = $newQuantity;
    }
}
