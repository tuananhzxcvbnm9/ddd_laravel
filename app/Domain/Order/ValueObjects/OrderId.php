<?php

declare(strict_types=1);

namespace App\Domain\Order\ValueObjects;

final readonly class OrderId
{
    public function __construct(public string $value)
    {
        if ($value === '') {
            throw new \InvalidArgumentException('OrderId không được để trống.');
        }
    }
}
