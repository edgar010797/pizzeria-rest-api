<?php

namespace App\Http\Controllers\Api\V1\User;

use \Illuminate\Http\Response as StatusCode;
use Symfony\Component\HttpFoundation\JsonResponse;
use App\Services\Interfaces\OrdersServiceInterface;
use App\Http\Requests\Api\V1\User\CreateOrderRequest;

class OrdersController extends \App\Http\Controllers\Controller
{
    public function __construct(
        private OrdersServiceInterface $ordersService
    ) {}

    public function index(): JsonResponse
    {
        $data = $this->ordersService->getAllOrdersForUsers();
        return response()->json([
            'data' => $data,
            'meta' => [
                'total' => $data->count(),
            ],
        ]);
    }

    public function store(CreateOrderRequest $request): JsonResponse
    {
        $orderNumber = $this->ordersService->createOrderForUsers($request);
        return response()->json([
            'message' => 'Ваш заказ успешно создан!',
            'data' => [
                'order_number' => $orderNumber
            ],
        ], StatusCode::HTTP_CREATED);
    }

    public function show($id): JsonResponse
    {
        return response()->json([
            'data' => $this->ordersService->getOrderForUsers($id),
        ]);
    }
}
