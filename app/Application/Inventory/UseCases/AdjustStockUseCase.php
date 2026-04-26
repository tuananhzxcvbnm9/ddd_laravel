<?php

declare(strict_types=1);

namespace App\Application\Inventory\UseCases;

use App\Application\Inventory\DTOs\AdjustStockInput;
use App\Domain\Inventory\Entities\StockItem;
use App\Domain\Inventory\Repositories\StockRepository;
use App\Domain\Inventory\ValueObjects\Sku;

final readonly class AdjustStockUseCase
{
    public function __construct(private StockRepository $stockRepository)
    {
    }

    public function execute(AdjustStockInput $input): void
    {
        $sku = new Sku($input->sku);
        $stock = $this->stockRepository->findBySku($sku);

        if ($stock === null) {
            $initialQuantity = max(0, $input->delta);
            $stock = new StockItem($sku, $initialQuantity);
        } else {
            $stock->adjust($input->delta);
        }

        $this->stockRepository->save($stock);
    }
}
