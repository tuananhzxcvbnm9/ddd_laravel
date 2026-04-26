<?php

declare(strict_types=1);

namespace App\Domain\Order\Entities;

use App\Domain\Order\ValueObjects\OrderId;

final class Order
{
    public function __construct(
        private OrderId $id,
        private string $productId,
        private int $quantity
    ) {
        if ($productId === '') {
            throw new \InvalidArgumentException('ProductId không được để trống.');
        }

        if ($quantity <= 0) {
            throw new \InvalidArgumentException('Số lượng phải lớn hơn 0.');
        }
    }

    public function id(): OrderId
    {
        return $this->id;
    }

    public function productId(): string
    {
        return $this->productId;
    }

    public function quantity(): int
    {
        return $this->quantity;
    }
}
