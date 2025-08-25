<?php

namespace App\Http\Controllers\Api;

use App\DTOs\Orders\CreateOrderItemDTO;
use App\DTOs\Orders\CreateOrderDTO;
use App\DTOs\Orders\UpdateOrderStatusDTO;
use App\Http\Requests\CreateOrderRequest;
use App\Http\Requests\UpdateOrderStatusRequest;
use App\Http\Resources\OrderResource;
use App\Services\OrderService;
use Illuminate\Http\JsonResponse;
use Exception;
use App\Http\Controllers\Api\BaseController;

class OrderController extends BaseController
{
  public function __construct(
    private OrderService $orderService,
  ) {}

  public function index(): JsonResponse
  {
    try {
      $orders = $this->orderService->findAll();
      return $this->response($orders);
    } catch (Exception $e) {
      return $this->errorException($e);
    }
  }

  public function store(CreateOrderRequest $request): JsonResponse
  {
    try {
      $dto = new CreateOrderDTO(
        $request->customer_email,
        $request->customer_first_name,
        $request->customer_last_name,
        $request->shipping_method,
        $request->shipping_title,
        $request->shipping_amount,
        $request->discount_amount,
        $request->tax_amount,
        $request->grand_total,
        $request->sub_total,
        $request->description,
        $request->customer_id,
        $request->cart_id,
      );

      $order = $this->orderService->createOrder($dto);

      return $this->response($order, true, 201);
    } catch (Exception $e) {
      return $this->errorException($e, 400);
    }
  }

  public function show(int $id): JsonResponse
  {
    try {
      $order = $this->orderService->findById($id);
      return $this->response($order, true, 200);
    } catch (Exception $e) {
      return $this->errorException($e, 404);
    }
  }

  public function update(int $id, UpdateOrderStatusRequest $request): JsonResponse
  {
    try {
      $dto = new UpdateOrderStatusDTO(
        $request->status,
      );      
      $order = $this->orderService->updateOrderDelivered($id, $dto);

      return $this->response($order, true, 200);
    } catch (Exception $e) {
      return $this->errorException($e, 400);
    }
  }
}
