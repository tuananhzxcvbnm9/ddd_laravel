<?php

declare(strict_types=1);

namespace App\Application\Catalog\DTOs;

final readonly class CreateProductInput
{
    public function __construct(
        public string $id,
        public string $name,
        public int $price
    ) {
    }
}
