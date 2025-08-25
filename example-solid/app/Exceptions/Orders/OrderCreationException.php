<?php

namespace App\Exceptions\Orders;

use Exception;

class OrderCreationException extends Exception
{
  public function __construct($message = 'Order creation failed', $code = 500)
  {
    parent::__construct($message, $code);
  }
}