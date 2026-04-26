<?php

declare(strict_types=1);

namespace App\Domain\Catalog\ValueObjects;

final readonly class ProductId
{
    public function __construct(public string $value)
    {
        if ($value === '') {
            throw new \InvalidArgumentException('ProductId không được để trống.');
        }
    }
}
