<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Exception;

abstract class BaseController extends Controller
{
  public function __construct(
    protected Request $request,
  ) {}

  protected function response(array|object $data, bool $success = true, int $status = 200): JsonResponse
  {
    return response()->json([
      'success' => $success,
      'data' => $data,
    ], $status);
  }

  protected function error(string $message, int $status = 400): JsonResponse
  {
    return response()->json([
      'success' => false,
      'message' => $message
    ], $status);
  }

  protected function errorException(Exception $e): JsonResponse
  {
    return response()->json([
      'success' => false,
      'message' => $e->getMessage()
    ], 500);
  }
}