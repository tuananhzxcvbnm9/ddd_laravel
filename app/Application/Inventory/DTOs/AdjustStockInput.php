<?php

declare(strict_types=1);

namespace App\Application\Inventory\DTOs;

final readonly class AdjustStockInput
{
    public function __construct(
        public string $sku,
        public int $delta
    ) {
    }
}
