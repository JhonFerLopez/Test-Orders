<?php

namespace App\Exceptions\Orders;

use Exception;

class InvalidOrderStatusException extends Exception
{
  public function __construct($message = 'Invalid order status', $code = 400)
  {
    parent::__construct($message, $code);
  }
}