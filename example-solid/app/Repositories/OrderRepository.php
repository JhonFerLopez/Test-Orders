<?php

namespace App\Repositories;

use App\Contracts\OrderInterface;
use App\DTOs\Orders\CreateOrderDTO;
use App\DTOs\Orders\UpdateOrderStatusDTO;
use App\Models\Orders as Orders;

class OrderRepository implements OrderInterface
{
  public function findAll(): array
  {
    return Orders::select()
      ->where('status', '!=', Orders::STATUS_DELIVERED)
      ->get();
  }

  public function createOrder(CreateOrderDTO $dto): Orders
  {
    return Orders::create($dto);
  }

  public function findById(int $id): Orders
  {
    return Orders::find($id);
  }

  public function updateOrderDelivered(Orders $order, UpdateOrderStatusDTO $data): Orders
  {
    $order->status = Orders::STATUS_DELIVERED;
    $order->save();

    return $order;
  }
}
