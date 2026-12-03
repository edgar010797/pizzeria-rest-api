<?php

namespace App\Services\Interfaces;

use Illuminate\Support\Collection;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Requests\Api\V1\User\CreateOrderRequest;
use App\Http\Requests\Api\V1\Admin\UpdateOrderRequest;

interface OrdersServiceInterface
{
    public function getAllOrders(): JsonResource;
    public function getAllOrdersForUsers(): Collection;
    public function getOrder(string|int $id): JsonResource;
    public function getOrderForUsers(string|int $id): JsonResource;
    public function createOrderForUsers(CreateOrderRequest $request): int;
    public function updateOrder(UpdateOrderRequest $request, string|int $id): JsonResource;
    public function deleteOrder(string|int $id): void;
}
