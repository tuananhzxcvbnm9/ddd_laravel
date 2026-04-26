<?php

declare(strict_types=1);

namespace App\Domain\Catalog\Entities;

use App\Domain\Catalog\ValueObjects\ProductId;

final class Product
{
    public function __construct(
        private ProductId $id,
        private string $name,
        private int $price
    ) {
        if ($name === '') {
            throw new \InvalidArgumentException('Tên sản phẩm không được để trống.');
        }

        if ($price < 0) {
            throw new \InvalidArgumentException('Giá sản phẩm phải lớn hơn hoặc bằng 0.');
        }
    }

    public function id(): ProductId
    {
        return $this->id;
    }

    public function name(): string
    {
        return $this->name;
    }

    public function price(): int
    {
        return $this->price;
    }
}
