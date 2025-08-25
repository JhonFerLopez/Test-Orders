<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class OrderResource extends JsonResource
{
  public function toArray($request): array
  {
    return [
      'id' => $this->id,
      'increment_id' => $this->increment_id,
      'status' => $this->status,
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
    ];
  }
}