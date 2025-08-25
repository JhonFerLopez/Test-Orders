<?php

namespace App\DTOs\Orders;

use App\DTOs\Orders\BaseOrderDTO;

class CreateOrderDTO
{
  public function __construct(
    public string $customer_email,
    public string $customer_first_name,
    public string $customer_last_name,
    public string $shipping_method,
    public string $shipping_title,
    public float $shipping_amount,
    public float $discount_amount,
    public float $tax_amount,
    public float $grand_total,
    public float $sub_total,
    public string $description,
    public int $customer_id,
    public int $cart_id,
  ) {}
}
