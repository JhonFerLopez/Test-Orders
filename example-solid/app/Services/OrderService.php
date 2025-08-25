<?php

namespace App\Services;

use App\Contracts\OrderServiceInterface;
use App\Repositories\OrderRepository;
use App\DTOs\Orders\CreateOrderDTO;
use App\DTOs\Orders\UpdateOrderStatusDTO;
use App\Exceptions\Orders\OrderCreationException;
use App\Exceptions\Orders\OrderNotFoundException;
use App\Exceptions\Orders\InvalidOrderStatusException;
use App\Models\Orders;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Exception;
use Illuminate\Support\Collection;

class OrderService implements OrderServiceInterface
{

  private const ALLOWED_STATUSES_FOR_DELIVERY = ['pending', 'delivered'];
 
  public function __construct(
    private OrderRepository $orderRepository,
  ) {}

  public function createOrder(CreateOrderDTO $dto): Orders
  {
    try {
      return DB::transaction(function () use ($dto) {
        $order = $this->orderRepository->create($dto->toArray());

        Log::info('Order created successfully', [
          'order_id' => $order->id,
          'increment_id' => $order->increment_id,
          'customer_email' => $order->customer_email
        ]);

        return $order;
      });
    } catch (Exception $e) {
      Log::error('Order creation failed', [
        'error' => $e->getMessage(),
        'customer_email' => $dto->customer_email,
      ]);

      throw new OrderCreationException($e->getMessage());
    }
  }

  public function findAll():Collection
  {
    return $this->orderRepository->findAllNotDelivered()->get();
  }

  public function findById(int $id): Orders
  {
    $order = $this->orderRepository->findById($id);

    if (!$order) {
      throw new OrderNotFoundException($id);
    }
    return $order;
  }

  public function updateOrderDelivered(int $id, UpdateOrderStatusDTO $data): Orders
  {
    $order = $this->orderRepository->findById($id);

    if (!$order) {
      throw new OrderNotFoundException($id);
    }
    if (!in_array($order->status, self::ALLOWED_STATUSES_FOR_DELIVERY)) {
      throw new InvalidOrderStatusException($order->status);
    }

    if ($data->status !== Orders::STATUS_DELIVERED) {
      throw new InvalidOrderStatusException($data->status);
    }

    try {
      return DB::transaction(function () use ($id, $order, $data) {
        $updated = $this->orderRepository->updateStatusDelivered($id, $data->status);

        if (!$updated) {
          throw new Exception('Failed to update order status');
        }

        Log::info('Order status updated to delivered', [
          'order_id' => $id,
          'increment_id' => $order->increment_id,
          'previous_status' => $order->status
        ]);

        return $this->orderRepository->findById($id);
      });
    } catch (Exception $e) {
      Log::error('Failed to update order to delivered', [
        'order_id' => $id,
        'error' => $e->getMessage()
      ]);

      throw $e;
    }
  }
}
