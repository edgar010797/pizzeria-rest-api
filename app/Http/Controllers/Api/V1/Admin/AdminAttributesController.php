<?php

namespace App\Http\Controllers\Api\V1\Admin;

use \Illuminate\Http\Response as StatusCode;
use Symfony\Component\HttpFoundation\JsonResponse;
use App\Services\Interfaces\AttributesServiceInterface;
use App\Http\Requests\Api\V1\Admin\CreateAttributeRequest;
use App\Http\Requests\Api\V1\Admin\UpdateAttributeRequest;

class AdminAttributesController extends \App\Http\Controllers\Controller
{
    public function __construct(
        private AttributesServiceInterface $attributesService
    ) {}

    public function index(): JsonResponse
    {
        $data = $this->attributesService->getAllAttributes();
        return response()->json([
            'data' => $data,
            'meta' => [
                'total' => $data->count(),
            ],
        ]);
    }

    public function store(CreateAttributeRequest $request): JsonResponse
    {
        return response()->json([
            'message' => 'Атрибут успешно создан!',
            'data' => $this->attributesService->createAttribute($request),
        ], StatusCode::HTTP_CREATED);
    }

    public function show($id): JsonResponse
    {
        return response()->json([
            'data' => $this->attributesService->getAttribute($id),
        ]);
    }

    public function update(UpdateAttributeRequest $request, $id): JsonResponse
    {
        return response()->json([
            'message' => 'Атрибут успешно обновлен!',
            'data' => $this->attributesService->updateAttribute($request, $id),
        ], StatusCode::HTTP_ACCEPTED);
    }

    public function destroy($id): JsonResponse
    {
        $this->attributesService->deleteAttribute($id);
        return response()->json([
            'message' => 'Атрибут успешно удален!',
        ]);
    }
}
