<?php

namespace App\Contracts;

use App\Models\Orders as Orders;

interface OrderRepositoryInterface
{
  public function create(array $data): Orders;
  public function findById(int $id): ? Orders;
  public function findAllNotDelivered();
  public function updateStatusDelivered(int $id, string $status = Orders::STATUS_DELIVERED): bool;
}