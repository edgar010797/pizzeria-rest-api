<?php

namespace App\Http\Controllers\Api\V1\Admin;

use \Illuminate\Http\Response as StatusCode;
use Symfony\Component\HttpFoundation\JsonResponse;
use App\Services\Interfaces\DiscountsServiceInterface;
use App\Http\Requests\Api\V1\Admin\CreateDiscountRequest;
use App\Http\Requests\Api\V1\Admin\UpdateDiscountsRequest;

class AdminDiscountsController extends \App\Http\Controllers\Controller
{
    public function __construct(
        private DiscountsServiceInterface $discountsService
    ) {}

    public function index(): JsonResponse
    {
        $data = $this->discountsService->getAllDiscounts();
        return response()->json([
            'data' => $data,
            'meta' => [
                'total' => $data->count(),
            ],
        ]);
    }

    public function store(CreateDiscountRequest $request): JsonResponse
    {
        return response()->json([
            'message' => 'Скидка успешно создана!',
            'data' => $this->discountsService->createDiscount($request),
        ], StatusCode::HTTP_CREATED);
    }

    public function show(string|int $id): JsonResponse
    {
        return response()->json([
            'data' => $this->discountsService->getDiscount($id),
        ]);
    }

    public function update(UpdateDiscountsRequest $request, string|int $id): JsonResponse
    {
        return response()->json([
            'message' => 'Скидка успешно обновлена!',
            'data' => $this->discountsService->updateDiscount($request, $id),
        ], StatusCode::HTTP_ACCEPTED);
    }

    public function destroy(string|int $id): JsonResponse
    {
        $this->discountsService->deleteDiscount($id);
        return response()->json([
            'message' => 'Скидка успешно удалена!',
        ]);
    }
}
