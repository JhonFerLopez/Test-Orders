<?php

namespace App\Services;

use App\Contracts\OrderInterface;
use App\DTOs\Orders\CreateOrderDTO;
use App\DTOs\Orders\UpdateOrderStatusDTO;
use App\Models\Orders;

class OrderService implements OrderInterface
{
  public function __construct(
    private OrderInterface $orderRepository,
  ) {}

  public function findAll(): array
  {
    return $this->orderRepository->findAll();
  }

  public function createOrder(CreateOrderDTO $dto): Orders
  {
    return $this->orderRepository->createOrder($dto);
  }

  public function findById(int $id): Orders
  {
    return $this->orderRepository->findById($id);
  }

  public function updateOrderDelivered(Orders $order, UpdateOrderStatusDTO $data): Orders
  {
    return $this->orderRepository->updateOrderDelivered($order, $data);
  }
}