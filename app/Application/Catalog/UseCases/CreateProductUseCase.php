<?php

declare(strict_types=1);

namespace App\Application\Catalog\UseCases;

use App\Application\Catalog\DTOs\CreateProductInput;
use App\Domain\Catalog\Entities\Product;
use App\Domain\Catalog\Repositories\ProductRepository;
use App\Domain\Catalog\ValueObjects\ProductId;

final readonly class CreateProductUseCase
{
    public function __construct(private ProductRepository $productRepository)
    {
    }

    public function execute(CreateProductInput $input): void
    {
        $product = new Product(
            new ProductId($input->id),
            $input->name,
            $input->price,
        );

        $this->productRepository->save($product);
    }
}
