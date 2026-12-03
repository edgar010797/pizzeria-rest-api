<?php

namespace App\Http\Controllers\Api\V1\User;

use \Illuminate\Http\Response as StatusCode;
use App\Services\Interfaces\CartServiceInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use App\Http\Requests\Api\V1\User\CreateCartRequest;
use App\Http\Requests\Api\V1\User\UpdateCartRequest;

class CartController extends \App\Http\Controllers\Controller
{
	public function __construct(
		private CartServiceInterface $cartService
	) {}

	public function index(): JsonResponse
	{
		$data = $this->cartService->getAllCartItems();
		return response()->json([
			'data' => $data,
			'meta' => [
				'total' => $data->count(),
			],
		]);
	}

	public function store(CreateCartRequest $request): JsonResponse
	{
		$product = $this->cartService->addCartItem($request);
		return response()->json([
			'message' => 'Товар успешно добавлен в корзину!',
			'data' => $product,
		], StatusCode::HTTP_CREATED);
	}

	public function update(UpdateCartRequest $request, string|int $id): JsonResponse
	{
		return response()->json([
			'message' => 'Товар в корзине успешно обновлен!',
			'data' => $this->cartService->updateCartItem($request, $id),
		], StatusCode::HTTP_ACCEPTED);
	}

	public function destroy(string|int $id): JsonResponse
	{
		$this->cartService->deleteCartItem($id);

		return response()->json([
			'message' => 'Товар из корзины успешно удален!',
		]);
	}
}
