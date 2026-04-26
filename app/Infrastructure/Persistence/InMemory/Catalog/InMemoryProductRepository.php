<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\InMemory\Catalog;

use App\Domain\Catalog\Entities\Product;
use App\Domain\Catalog\Repositories\ProductRepository;
use App\Domain\Catalog\ValueObjects\ProductId;

final class InMemoryProductRepository implements ProductRepository
{
    /**
     * @var array<string, Product>
     */
    private array $products = [];

    public function save(Product $product): void
    {
        $this->products[$product->id()->value] = $product;
    }

    public function findById(ProductId $id): ?Product
    {
        return $this->products[$id->value] ?? null;
    }
}
