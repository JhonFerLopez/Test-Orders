<?php

namespace App\Contracts;

use App\DTOs\Orders\CreateOrderDTO;
use App\DTOs\Orders\UpdateOrderStatusDTO;
use App\Models\Orders;
use Illuminate\Support\Collection;

interface OrderServiceInterface
{
  public function findAll(): Collection;
  public function createOrder(CreateOrderDTO $dto): Orders;
  public function findById(int $id): Orders;
  public function updateOrderDelivered(int $id , UpdateOrderStatusDTO $data): Orders;
}