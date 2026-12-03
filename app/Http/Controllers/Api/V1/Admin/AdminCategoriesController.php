<?php

namespace App\Http\Controllers\Api\V1\Admin;


use App\Http\Controllers\Controller;
use \Illuminate\Http\Response as StatusCode;
use Symfony\Component\HttpFoundation\JsonResponse;
use App\Services\Interfaces\CategoriesServiceInterface;
use App\Http\Requests\Api\V1\Admin\CreateCategoryRequest;
use App\Http\Requests\Api\V1\Admin\UpdateCategoriesRequest;
use App\Http\Resources\Api\V1\Admin\AdminCategoriesResource;

class AdminCategoriesController extends Controller
{
    public function __construct(
        private CategoriesServiceInterface $categoriesService
    ) {}

    public function index(): JsonResponse
    {
        $data = $this->categoriesService->getAllCategories();
        return response()->json([
            'data' => $data,
            'meta' => [
                'total' => $data->count(),
            ],
        ]);
    }

    public function store(CreateCategoryRequest $request): JsonResponse
    {
        return response()->json([
            'message' => 'Категория успешно создана!',
            'data' => $this->categoriesService->createCategory($request),
        ], StatusCode::HTTP_CREATED);
    }

    public function show(string|int $id): JsonResponse
    {
        return response()->json([
            'data' => $this->categoriesService->getCategory($id),
        ]);
    }

    public function update(UpdateCategoriesRequest $request, string|int $id): JsonResponse
    {
        return response()->json([
            'message' => 'Категория успешно обновлена!',
            'data' => $this->categoriesService->updateCategory($request, $id),
        ], StatusCode::HTTP_ACCEPTED);
    }

    public function destroy(string|int $id): JsonResponse
    {
        $this->categoriesService->deleteCategory($id);

        return response()->json([
            'message' => 'Категория успешно удалена!',
        ]);
    }
}
