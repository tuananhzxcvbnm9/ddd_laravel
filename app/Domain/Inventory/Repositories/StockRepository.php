<?php

declare(strict_types=1);

namespace App\Domain\Inventory\Repositories;

use App\Domain\Inventory\Entities\StockItem;
use App\Domain\Inventory\ValueObjects\Sku;

interface StockRepository
{
    public function save(StockItem $item): void;

    public function findBySku(Sku $sku): ?StockItem;
}
