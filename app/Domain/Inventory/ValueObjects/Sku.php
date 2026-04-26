<?php

declare(strict_types=1);

namespace App\Domain\Inventory\ValueObjects;

final readonly class Sku
{
    public function __construct(public string $value)
    {
        if ($value === '') {
            throw new \InvalidArgumentException('SKU không được để trống.');
        }
    }
}
