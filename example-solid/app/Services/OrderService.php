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

  private const ALLOWED_STATUSES_FOR_DELIVERY = [ Orders::STATUS_INITIATED, Orders::STATUS_SEND, Orders::STATUS_DELIVERED ];
 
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

  public function updateOrder(int $id): Orders
  {
    $order = $this->orderRepository->findById($id);

    if (!$order) {
      throw new OrderNotFoundException($id);
    }
    if (!in_array($order->status, self::ALLOWED_STATUSES_FOR_DELIVERY)) {
      throw new InvalidOrderStatusException($order->status);
    }

    $data = $this->asignStatus($order); 

    try {
      return DB::transaction(function () use ($id, $order, $data) {
        $updated = $this->orderRepository->updateStatus($id, $data->status);

        if (!$updated) {
          throw new Exception('Failed to update order status');
        }
        $updateOrder = $this->orderRepository->findById($id);
        $this->orderDelete($updateOrder);

        return $updateOrder;
      });
    } catch (Exception $e) {
      throw $e;
    }    
  }

  private function asignStatus(Orders $order): UpdateOrderStatusDTO
  {
    $newStatus = $this->getNextStatus($order->status);
    return new UpdateOrderStatusDTO($newStatus);
  }

  private function getNextStatus(string $status): string
  {
    return match ($status) {
      Orders::STATUS_INITIATED => Orders::STATUS_SEND,
      Orders::STATUS_SEND => Orders::STATUS_DELIVERED,
      default => throw new InvalidOrderStatusException($status)
    };
  }

  private function orderDelete(Orders $order): void
  {
    if ($order->status === Orders::STATUS_DELIVERED) {
      $order->delete();
    }
  }
}
