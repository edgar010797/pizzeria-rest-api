<?php

namespace App\Http\Controllers\Api\V1\Admin;


use App\Http\Controllers\Controller;
use \Illuminate\Http\Response as StatusCode;
use Symfony\Component\HttpFoundation\JsonResponse;
use App\Services\Interfaces\AttributesServiceInterface;
use App\Http\Requests\Api\V1\Admin\CreateAttributeGroupsRequest;
use App\Http\Requests\Api\V1\Admin\UpdateAttributeGroupsRequest;

class AdminAttributeGroupsController extends Controller
{
    public function __construct(
        private AttributesServiceInterface $attributesService
    ) {}

    public function index(): JsonResponse
    {
        $data = $this->attributesService->getAllAttributeGroups();
        return response()->json([
            'data' => $data,
            'meta' => [
                'total' => $data->count(),
            ],
        ]);
    }

    public function store(CreateAttributeGroupsRequest $request): JsonResponse
    {
        return response()->json([
            'message' => 'Группа атрибутов успешно создана!',
            'data' => $this->attributesService->createAttributeGroup($request),
        ], StatusCode::HTTP_CREATED);
    }

    public function show(string|int $id): JsonResponse
    {
        return response()->json([
            'data' => $this->attributesService->getAttributeGroup($id),
        ]);
    }

    public function update(UpdateAttributeGroupsRequest $request, string|int $id): JsonResponse
    {
        return response()->json([
            'message' => 'Группа атрибутов успешно обновлена!',
            'data' => $this->attributesService->updateAttributeGroup($request, $id),
        ], StatusCode::HTTP_ACCEPTED);
    }

    public function destroy(string|int $id): JsonResponse
    {
        $this->attributesService->deleteAttributeGroup($id);
        return response()->json([
            'message' => 'Группа атрибутов успешно удалена!',
        ]);
    }
}
