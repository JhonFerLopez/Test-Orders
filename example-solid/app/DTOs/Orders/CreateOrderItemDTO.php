<?php

namespace App\DTOs\Orders;

class CreateOrderItemDTO
{
  public function __construct(
    public string $sku,
    public string $name,
    public int $quantity,
    public float $unit_price,
    public float $base_price,
    public float $total,
    public float $base_total,
    public float $discount_percent,
    public float $discount_amount,
    public float $tax_percent,
    public float $tax_amount,
    public int $product_id,
    public int $order_id,
  ) {}
}