<?php

namespace App\Http\Controllers\Api\V1\User;

use App\Models\Products;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Cache;
use App\Http\Requests\StoreProductsRequest;
use \Illuminate\Http\Response as StatusCode;
use App\Http\Requests\UpdateProductsRequest;
use App\Http\Resources\Api\V1\User\ProductsResource;
use App\Services\Interfaces\ProductsServiceInterface;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class ProductsController extends Controller
{
    public function __construct(
        private ProductsServiceInterface $productsService
    ) {}

    public function index(): JsonResponse
    {
        $data = $this->productsService->getAllProductsForUsers();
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
            'data' => $this->productsService->getProductForUsers($id),
        ]);
    }
}
