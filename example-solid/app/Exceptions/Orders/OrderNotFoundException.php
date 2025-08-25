<?php

namespace App\Exceptions\Orders;

use Exception;

class OrderNotFoundException extends Exception
{
  public function __construct($message = 'Order not found', $code = 404)
  {
    parent::__construct($message, $code);
  }
}