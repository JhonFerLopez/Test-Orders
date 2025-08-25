<?php

namespace App\DTOs\Orders;

class UpdateOrderStatusDTO
{
  public function __construct(
    public string $status = 'delivered',
  ) {}
}