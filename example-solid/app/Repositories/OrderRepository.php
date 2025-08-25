<?php

namespace App\Repositories;

use App\Contracts\OrderRepositoryInterface as OrderRepositoryInterface;
use App\Models\Orders as Orders;

class OrderRepository implements OrderRepositoryInterface
{
  public function create(array $data): Orders
  {
    $incrementId = $this->generateIncrementId();
    $data['increment_id'] = $incrementId;
    return Orders::create($data);
  }

  public function findById(int $id): ?Orders
  {
    return Orders::find($id);
  }

  public function findAllNotDelivered()
  {
    return Orders::notDelivered()
      ->orderBy('created_at', 'desc');
  }

  public function updateStatusDelivered(int $id, string $status = Orders::STATUS_DELIVERED): bool
  {
    return Orders::where('id', $id)->update(['status' => $status]) > 0;
  }

  public function generateIncrementId()
  {
    $lastOrder = Orders::query()->orderBy('id', 'desc')->limit(1)->count();
    print_r($lastOrder);

    return $lastOrder ? $lastOrder + 1 : 1;
  }
}
