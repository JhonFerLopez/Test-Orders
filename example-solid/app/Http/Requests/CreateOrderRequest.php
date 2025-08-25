<?php

namespace App\Http\Requests;

use App\Http\Requests\ValidationRequest;

class CreateOrderRequest extends ValidationRequest
{
  /**
   * Determine if the user is authorized to make this request.
   *
   * @return bool
   */
  public function authorize()
  {
    return true;
  }

  /**
   * Get the validation rules that apply to the request.
   *
   * @return array
   */
  public function rules()
  {
    return [
      'customer_email' => 'required|email|max:255',
      'customer_first_name' => 'required|string|max:255',
      'customer_last_name' => 'required|string|max:255',
      'shipping_method' => 'required|string|max:255',
      'shipping_title' => 'required|string|max:255',
      'shipping_amount' => 'required|numeric|min:0',
      'discount_amount' => 'required|numeric|min:0',
      'tax_amount' => 'required|numeric|min:0',
      'grand_total' => 'required|numeric|min:0',
      'sub_total' => 'required|numeric|min:0',
      'description' => 'nullable|string|max:255',
      'customer_id' => 'nullable|integer',
      'cart_id' => 'nullable|integer',
    ];
  }
}
