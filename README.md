# DDD Laravel Starter

Dự án này cung cấp **mô hình Domain-Driven Design (DDD)** cho Laravel theo kiến trúc phân lớp:

- `Domain`: business rules thuần, không phụ thuộc framework.
- `Application`: điều phối use-case, gọi domain/repository.
- `Infrastructure`: triển khai kỹ thuật (DB, queue, external API...).
- `Interfaces`: adapter phía ngoài (HTTP, CLI, message bus...).

## Cấu trúc thư mục

```text
app/
├── Domain/
│   ├── Catalog/
│   ├── Order/
│   └── Inventory/
├── Application/
│   ├── Catalog/
│   ├── Order/
│   └── Inventory/
├── Infrastructure/
│   └── Persistence/
│       └── InMemory/
└── Interfaces/
    └── Http/
        └── Controllers/
```

## Các module DDD mẫu

### 1) Catalog

- `Product` entity.
- `ProductId` value object.
- `ProductRepository` interface ở tầng Domain.
- `CreateProductUseCase` ở tầng Application.
- `InMemoryProductRepository` ở tầng Infrastructure.
- `ProductController` + route `POST /products`.

### 2) Order

- `Order` entity quản lý thông tin đặt hàng.
- `OrderId` value object.
- `OrderRepository` interface ở tầng Domain.
- `CreateOrderUseCase` xử lý use case tạo đơn hàng.
- `InMemoryOrderRepository` ở tầng Infrastructure.

### 3) Inventory

- `StockItem` entity quản lý tồn kho và rule không cho âm kho.
- `Sku` value object.
- `StockRepository` interface ở tầng Domain.
- `AdjustStockUseCase` xử lý tăng/giảm tồn kho.
- `InMemoryStockRepository` ở tầng Infrastructure.
- `App\Providers\AppServiceProvider` bind các interface repository sang implementation in-memory để DI resolve được trong controller/use-case.

## Cách khởi tạo Laravel đầy đủ

Môi trường hiện tại không truy cập được Packagist, nên chưa thể cài dependency tự động.
Khi có internet, chạy:

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan serve
```

Sau đó gọi endpoint đã khai báo sẵn:

```bash
curl -X POST http://127.0.0.1:8000/products \
  -H "Content-Type: application/json" \
  -d '{"id":"P001","name":"iPhone","price":25000000}'
```

## Gợi ý mở rộng DDD

1. Mỗi bounded context có service provider riêng để bind repository interface với implementation thật (Eloquent/Doctrine).
2. Tách command/query trong Application nếu áp dụng CQRS.
3. Thêm Domain Events để đồng bộ dữ liệu giữa `Order` và `Inventory`.
4. Viết test riêng cho từng use case ở `tests/Unit`.
