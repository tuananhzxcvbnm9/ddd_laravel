<?php

declare(strict_types=1);

namespace App\Application\Order\UseCases;

use App\Application\Order\DTOs\CreateOrderInput;
use App\Domain\Order\Entities\Order;
use App\Domain\Order\Repositories\OrderRepository;
use App\Domain\Order\ValueObjects\OrderId;

final readonly class CreateOrderUseCase
{
    public function __construct(private OrderRepository $orderRepository)
    {
    }

    public function execute(CreateOrderInput $input): void
    {
        $order = new Order(
            new OrderId($input->id),
            $input->productId,
            $input->quantity,
        );

        $this->orderRepository->save($order);
    }
}
