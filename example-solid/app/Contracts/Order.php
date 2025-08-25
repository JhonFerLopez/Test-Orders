<?php

namespace App\Contracts;

use App\DTOs\Orders\CreateOrderDTO;
use App\DTOs\Orders\UpdateOrderStatusDTO;
use App\Models\Orders;


interface OrderInterface
{
  public function findAll();
  public function createOrder(CreateOrderDTO $dto): Orders;
  public function findById(int $id): Orders;
  public function updateOrderDelivered(Orders $order, UpdateOrderStatusDTO $data): Orders;
}