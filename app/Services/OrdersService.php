<?php

namespace App\Services;


use App\Http\Requests\Api\V1\Admin\UpdateOrderRequest;
use App\Http\Requests\Api\V1\User\CreateOrderRequest;
use App\Http\Resources\Api\V1\Admin\OrdersResource;
use App\Models\Cart;
use App\Models\DeliveryTypes;
use App\Models\OrderProducts;
use App\Models\Orders;
use App\Models\PaymentTypes;
use App\Models\Products;
use App\Services\Interfaces\OrdersServiceInterface;
use App\Traits\WithCurrentUser;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class OrdersService implements OrdersServiceInterface
{
	use WithCurrentUser;

	public function getAllOrders(): JsonResource
	{
		return OrdersResource::collection(
			Orders::query()
				->with([
					'user',
					'paymentType',
					'status',
					'deliveryType',
					'orderProducts',
				])
				->get()
		);
	}

	public function getAllOrdersForUsers(): Collection
	{
		return Orders::query()
			->with([
				'paymentType',
				'status',
				'deliveryType',
				'orderProducts',
			])
			->where('user_id', $this->currentUser()->id)
			->get()
			->map(function ($order) {
				return Cache::remember("orders.{$order->id}", config('cache.cacheDuration'), fn() => new OrdersResource($order));
			});
	}

	public function getOrderForUsers(string|int $id): JsonResource
	{
		return Cache::remember('orders.' . $id, config('cache.cacheDuration'), function () use ($id) {
			return OrdersResource::make(
				Orders::query()
					->with([
						'paymentType',
						'status',
						'deliveryType',
						'orderProducts',
					])
					->where('id', $id)
					->where('user_id', $this->currentUser()->id)
					->firstOrFail()
			);
		});
	}

	public function createOrderForUsers(CreateOrderRequest $request): int
	{
		return DB::transaction(function () use ($request) {
			$paymentTypeId = Cache::remember("payment_type_{$request->paymentType}", config('cache.cacheDuration'), function () use ($request) {
				return PaymentTypes::query()
					->where('name', $request->paymentType)
					->firstOrFail()
					->id;
			});

			$deliveryTypeId = Cache::remember("delivery_type_{$request->deliveryType}", config('cache.cacheDuration'), function () use ($request) {
				return DeliveryTypes::query()
					->where('name', $request->deliveryType)
					->firstOrFail()
					->id;
			});

			$order = Orders::create([
				'home' => $request->home,
				'apartment' => $request->apartment,
				'entrance' => $request->entrance,
				'floor' => $request->floor,
				'street' => $request->street,
				'city' => $request->city,
				'name' => $request->name,
				'phone' => $request->phone,
				'comment' => $request->comment,
				'prepare_in_time' => $request->prepare_in_time,
				'delivery_type_id' => $deliveryTypeId,
				'order_status_id' => 1,
				'payment_type_id' => $paymentTypeId,
				'user_id' => $this->currentUser()->id,
			]);

			Cart::where('user_id', $this->currentUser()->id)->forceDelete();

			$productIds = collect($request->products)->pluck('product_id');

			$fetchData = Products::query()
				->select(['id', 'name', 'description', 'category_id'])
				->with([
					'category:id,name',
					'active_discounts:discount_amount,discount_percentage',
					'variations:id,product_id,attribute_id,variation_id',
					'variations.attribute:id,value,attribute_group_id',
					'variations.attribute.group:id,name'
				])
				->whereIn('id', $productIds)
				->get();

			$toInsert = [];
			foreach ($request->products as $product) {
				$fetchProduct = $fetchData->find($product['product_id']);

				$attributes_description = $fetchProduct->variations->map(function ($item) use ($product) {
					if ($product['variation_id'] == $item->variation_id && $item->attribute->attribute_group_id !== 5) {
						return $item->attribute->value;
					}
				})
					->filter()
					->implode(', ');

				$toInsert[] = [
					'order_id' => $order->id,
					'category' => $fetchProduct->category->name ?? null,
					'name' => $fetchProduct->name,
					'description' => $fetchProduct->description,
					'attributes_description' => $attributes_description,
					'price' => $product['price'],
					'quantity' => $product['quantity'],
					'discount_amount' => $fetchProduct->active_discounts->first()?->discount_amount ?? null,
					'discount_percentage' => $fetchProduct->active_discounts->first()?->discount_percentage ?? null,
					'deleted_at' => null,
					'created_at' => now(),
					'updated_at' => now(),
				];
			}

			if (!OrderProducts::insert($toInsert)) {
				throw new RuntimeException();
			}

			return $order->id;
		});
	}

	public function getOrder(string|int $id): JsonResource
	{
		return OrdersResource::make(
			Orders::query()
				->with([
					'user',
					'paymentType',
					'status',
					'deliveryType',
					'orderProducts',
				])
				->where('id', $id)
				->firstOrFail()
		);
	}

	public function updateOrder(UpdateOrderRequest $request, string|int $id): JsonResource
	{
		$order = Orders::findOrFail($id);

		$order->update($request->all());

		return OrdersResource::make($order->load([
			'user',
			'paymentType',
			'status',
			'deliveryType',
			'orderProducts',
		]));
	}

	public function deleteOrder(string|int $id): void
	{
		DB::transaction(function () use ($id) {
			Orders::findOrFail($id)->delete();
			OrderProducts::query()
				->where('order_id', $id)
				->delete();
		});
	}
}
