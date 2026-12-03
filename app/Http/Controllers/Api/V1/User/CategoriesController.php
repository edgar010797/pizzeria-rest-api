<?php

namespace App\Http\Controllers\Api\V1\User;

use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use App\Services\Interfaces\CategoriesServiceInterface;

class CategoriesController extends Controller
{
    public function __construct(
        private CategoriesServiceInterface $categoriesService
    ) {}

    public function index(): JsonResponse
    {
        $data = $this->categoriesService->getAllCategoriesForUsers();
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
            'data' => $this->categoriesService->getCategoryForUsers($id)
        ]);
    }
}
