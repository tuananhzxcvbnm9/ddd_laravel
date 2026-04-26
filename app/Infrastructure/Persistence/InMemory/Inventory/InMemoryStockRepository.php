<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\InMemory\Inventory;

use App\Domain\Inventory\Entities\StockItem;
use App\Domain\Inventory\Repositories\StockRepository;
use App\Domain\Inventory\ValueObjects\Sku;

final class InMemoryStockRepository implements StockRepository
{
    /**
     * @var array<string, StockItem>
     */
    private array $items = [];

    public function save(StockItem $item): void
    {
        $this->items[$item->sku()->value] = $item;
    }

    public function findBySku(Sku $sku): ?StockItem
    {
        return $this->items[$sku->value] ?? null;
    }
}
