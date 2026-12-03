<?php

namespace App\Services;

use App\Models\Cart;
use RuntimeException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use PHPUnit\Framework\Constraint\IsFalse;
use App\Http\Resources\Api\V1\User\CartResource;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Services\Interfaces\CartServiceInterface;
use App\Http\Requests\Api\V1\Auth\LoginUserRequest;
use App\Http\Requests\Api\V1\User\CreateCartRequest;
use App\Http\Requests\Api\V1\User\UpdateCartRequest;
use App\Traits\WithCurrentUser;

class CartService implements CartServiceInterface
{
	use WithCurrentUser;

	public function getAllCartItems(): JsonResource
	{
		return CartResource::collection(
			Cart::where('user_id', $this->currentUser()->id)
				->with(
					[
						'product',
						'product.category',
						'product.images',
						'product.active_discounts',
						'product.variations',
						'product.variations.attribute',
						'product.variations.attribute.group',
					]
				)
				->get()
		);
	}

	public function addCartItem(CreateCartRequest $request): JsonResource
	{
		$data = $request->all();
		$data['user_id'] = $this->currentUser()->id;

		$cart = Cart::create($data);

		return CartResource::make(
			$cart->load(
				[
					'product',
					'product.category',
					'product.images',
					'product.active_discounts',
					'product.variations',
					'product.variations.attribute',
					'product.variations.attribute.group',
				]
			)
		);
	}

	public function updateCartItem(UpdateCartRequest $request, string|int $id): JsonResource
	{
		$cart = Cart::findOrFail($id);
		$cart->update($request->all());

		return CartResource::make(
			$cart->load(
				[
					'product',
					'product.category',
					'product.images',
					'product.active_discounts',
					'product.variations',
					'product.variations.attribute',
					'product.variations.attribute.group',
				]
			)
		);
	}

	public function deleteCartItem(string|int $id): void
	{
		DB::transaction(function () use ($id) {
			Cart::findOrFail($id)->forceDelete();
		});
	}

	public function mergeCookieCartToDatabase(LoginUserRequest $request): void
	{
		$user = $this->currentUser();

		if (!$cookieCart = $request->cookie('cart')) {
			return;
		}

		$cartItems = json_decode($cookieCart, true);

		if (!is_array($cartItems)) {
			return;
		}

		$validator = Validator::make(
			['products' => $cartItems],
			[
				'products' => 'required|array',
				'products.*.product_id' => 'required|integer',
				'products.*.variation_id' => 'required|integer',
				'products.*.quantity' => 'required|integer|min:1',
			]
		);

		if ($validator->fails()) {
			return;
		}

		$validItems = $validator->validated()['products'];

		$insertData = array_map(fn($item) => [
			'user_id' => $user->id,
			'product_id' => $item['product_id'],
			'variation_id' => $item['variation_id'],
			'quantity' => $item['quantity'],
			'created_at' => now(),
			'updated_at' => now(),
		], $validItems);

		DB::transaction(function () use ($insertData, $user) {
			Cart::where('user_id', $user->id)->delete();
			Cart::insert($insertData);
		});
	}
}
