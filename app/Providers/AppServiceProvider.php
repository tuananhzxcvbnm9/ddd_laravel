<?php

declare(strict_types=1);

namespace App\Providers;

use App\Domain\Catalog\Repositories\ProductRepository;
use App\Domain\Inventory\Repositories\StockRepository;
use App\Domain\Order\Repositories\OrderRepository;
use App\Infrastructure\Persistence\InMemory\Catalog\InMemoryProductRepository;
use App\Infrastructure\Persistence\InMemory\Inventory\InMemoryStockRepository;
use App\Infrastructure\Persistence\InMemory\Order\InMemoryOrderRepository;
use Illuminate\Support\ServiceProvider;

final class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(ProductRepository::class, InMemoryProductRepository::class);
        $this->app->singleton(OrderRepository::class, InMemoryOrderRepository::class);
        $this->app->singleton(StockRepository::class, InMemoryStockRepository::class);
    }
}
