<?php

namespace App\Http\Controllers\Api\V1\Admin;


use App\Http\Controllers\Controller;
use \Illuminate\Http\Response as StatusCode;
use Symfony\Component\HttpFoundation\JsonResponse;
use App\Services\Interfaces\OrdersServiceInterface;
use App\Http\Requests\Api\V1\Admin\UpdateOrderRequest;

class AdminOrdersController extends Controller
{
    public function __construct(
        private OrdersServiceInterface $ordersService
    ) {}

    public function index(): JsonResponse
    {
        $data = $this->ordersService->getAllOrders();
        return response()->json([
            'data' => $data,
            'meta' => [
                'total' => $data->count(),
            ],
        ]);
    }

    public function show($id): JsonResponse
    {
        return response()->json([
            'data' => $this->ordersService->getOrder($id),
        ]);
    }

    public function update(UpdateOrderRequest $request, $id): JsonResponse
    {
        return response()->json([
            'message' => 'Статус заказа успешно изменен!',
            'data' => $this->ordersService->updateOrder($request, $id),
        ], StatusCode::HTTP_ACCEPTED);
    }

    public function destroy($id): JsonResponse
    {
        $this->ordersService->deleteOrder($id);
        return response()->json([
            'message' => 'Заказ успешно удален!',
        ]);
    }
}
