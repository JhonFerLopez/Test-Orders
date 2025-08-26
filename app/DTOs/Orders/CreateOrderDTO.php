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
    public ?float $shipping_amount = 0,
    public ?float $discount_amount = 0,
    public ?float $tax_amount = 0,
    public float $grand_total,
    public float $sub_total,
    public ?string $description = null,
    public ?int $customer_id = null,
    public ?int $cart_id = null,
  ) {}

  public function toArray(): array
  {
    return [
      'customer_email' => $this->customer_email,
      'customer_first_name' => $this->customer_first_name,
      'customer_last_name' => $this->customer_last_name,
      'shipping_method' => $this->shipping_method,
      'shipping_title' => $this->shipping_title,
      'shipping_amount' => $this->shipping_amount,
      'discount_amount' => $this->discount_amount,
      'tax_amount' => $this->tax_amount,
      'grand_total' => $this->grand_total,
      'sub_total' => $this->sub_total,
      'description' => $this->description,
      'customer_id' => $this->customer_id,
      'cart_id' => $this->cart_id,
      'status' => 'initiated',
    ];
  }
}
