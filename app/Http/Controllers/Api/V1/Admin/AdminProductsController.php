<?php

namespace App\Http\Controllers\Api\V1\Admin;

use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use \Illuminate\Http\Response as StatusCode;
use App\Services\Interfaces\ProductsServiceInterface;
use App\Http\Requests\Api\V1\Admin\CreateProductRequest;
use App\Http\Requests\Api\V1\Admin\UpdateProductsRequest;

class AdminProductsController extends Controller
{
    public function __construct(
        private ProductsServiceInterface $productsService
    ) {}

    public function index(): JsonResponse
    {
        $data = $this->productsService->getAllProducts();
        return response()->json([
            'data' => $data,
            'meta' => [
                'total' => $data->count(),
            ],
        ]);
    }

    public function store(CreateProductRequest $request): JsonResponse
    {
        return response()->json([
            'message' => 'Товар успешно создан!',
            'data' => $this->productsService->createProduct($request),
        ], StatusCode::HTTP_CREATED);
    }

    public function show(string|int $id): JsonResponse
    {
        return response()->json([
            'data' => $this->productsService->getProduct($id),
        ]);
    }

    public function update(UpdateProductsRequest $request, string|int $id): JsonResponse
    {
        return response()->json([
            'message' => 'Товар успешно обновлен!',
            'data' => $this->productsService->updateProduct($request, $id),
        ], StatusCode::HTTP_ACCEPTED);
    }

    public function destroy(string|int $id): JsonResponse
    {
        $this->productsService->deleteProduct($id);

        return response()->json([
            'message' => 'Товар успешно удален!',
        ]);
    }
}
