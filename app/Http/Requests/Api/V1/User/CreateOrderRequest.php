<?php

namespace App\Http\Requests\Api\V1\User;

use Illuminate\Foundation\Http\FormRequest;

class CreateOrderRequest extends FormRequest
{
	/**
	 * Determine if the user is authorized to make this request.
	 */
	public function authorize(): bool
	{
		return true;
	}

	/**
	 * Get the validation rules that apply to the request.
	 *
	 * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
	 */
	public function rules(): array
	{
		return [
			'home' => ['required', 'numeric', 'min:1'],
			'apartment' => ['required', 'numeric', 'min:1'],
			'entrance' => ['sometimes', 'numeric', 'min:1'],
			'floor' => ['sometimes', 'numeric', 'min:1'],
			'street' => ['required', 'string', 'max:255'],
			'city' => ['required', 'string', 'max:255'],
			'name' => ['required', 'string', 'max:255'],
			'phone' => ['required', 'regex:/\+7[0-9]{10}/'],
			'comment' => ['sometimes', 'string', 'max:255'],
			'prepare_in_time' => ['sometimes', 'date'],
			'paymentType' => ['required', 'string', 'exists:payment_types,name'],
			'deliveryType' => ['required', 'string', 'exists:delivery_types,name'],
			'products' => ['required', 'array'],
			'products.*' => ['required', 'array', 'min:1'],
			'products.*.product_id' => ['required', 'numeric', 'min:1', 'exists:products,id'],
			'products.*.variation_id' => ['required', 'numeric', 'min:1', 'exists:product_attributes,variation_id'],
			'products.*.quantity' => ['required', 'numeric', 'min:1'],
			'products.*.price' => ['required', 'numeric', 'min:1'],
		];
	}

	/**
	 * Get custom messages for validator errors.
	 *
	 * @return array<string, string>
	 */
	public function messages(): array
	{
		return [
			// Общие сообщения для полей адреса
			'home.required' => 'Поле "Дом" обязательно для заполнения.',
			'home.numeric' => 'Поле "Дом" должно быть числом.',
			'home.min' => 'Значение поля "Дом" должно быть не менее :min.',

			'apartment.required' => 'Поле "Квартира" обязательно для заполнения.',
			'apartment.numeric' => 'Поле "Квартира" должно быть числом.',
			'apartment.min' => 'Значение поля "Квартира" должно быть не менее :min.',

			'entrance.numeric' => 'Поле "Подъезд" должно быть числом.',
			'entrance.min' => 'Значение поля "Подъезд" должно быть не менее :min.',

			'floor.numeric' => 'Поле "Этаж" должно быть числом.',
			'floor.min' => 'Значение поля "Этаж" должно быть не менее :min.',

			'street.required' => 'Поле "Улица" обязательно для заполнения.',
			'street.string' => 'Поле "Улица" должно быть строкой.',
			'street.max' => 'Длина поля "Улица" не должна превышать :max символов.',

			'city.required' => 'Поле "Город" обязательно для заполнения.',
			'city.string' => 'Поле "Город" должно быть строкой.',
			'city.max' => 'Длина поля "Город" не должна превышать :max символов.',

			// Контактная информация
			'name.required' => 'Поле "Имя" обязательно для заполнения.',
			'name.string' => 'Поле "Имя" должно быть строкой.',
			'name.max' => 'Длина поля "Имя" не должна превышать :max символов.',

			'phone.required' => 'Поле "Телефон" обязательно для заполнения.',
			'phone.regex' => 'Неверный формат телефона. Используйте формат: +7XXXXXXXXXX.',

			'comment.string' => 'Поле "Комментарий" должно быть строкой.',
			'comment.max' => 'Длина поля "Комментарий" не должна превышать :max символов.',

			'prepare_in_time.date' => 'Поле "Время приготовления" должно быть корректной датой.',

			// Типы оплаты и доставки
			'paymentType.required' => 'Поле "Тип оплаты" обязательно для заполнения.',
			'paymentType.string' => 'Поле "Тип оплаты" должно быть строкой.',
			'paymentType.exists' => 'Выбранный тип оплаты не существует.',

			'deliveryType.required' => 'Поле "Тип доставки" обязательно для заполнения.',
			'deliveryType.string' => 'Поле "Тип доставки" должно быть строкой.',
			'deliveryType.exists' => 'Выбранный тип доставки не существует.',

			// Товары
			'products.required' => 'Список товаров обязателен.',
			'products.array' => 'Поле "Товары" должно быть массивом.',

			'products.*.required' => 'Каждый элемент товара должен быть массивом.',
			'products.*.array' => 'Каждый элемент товара должен быть массивом.',
			'products.*.min' => 'Каждый товар должен содержать информацию.',

			'products.*.product_id.required' => 'ID товара обязательно для заполнения.',
			'products.*.product_id.numeric' => 'ID товара должен быть числом.',
			'products.*.product_id.min' => 'ID товара должен быть не менее :min.',
			'products.*.product_id.exists' => 'Выбранный товар не существует.',

			'products.*.variation_id.required' => 'ID вариации товара обязательно для заполнения.',
			'products.*.variation_id.numeric' => 'ID вариации товара должен быть числом.',
			'products.*.variation_id.min' => 'ID вариации товара должен быть не менее :min.',
			'products.*.variation_id.exists' => 'Выбранная вариация товара не существует.',

			'products.*.quantity.required' => 'Количество товара обязательно для заполнения.',
			'products.*.quantity.numeric' => 'Количество товара должно быть числом.',
			'products.*.quantity.min' => 'Количество товара должно быть не менее :min.',

			'products.*.price.required' => 'Цена товара обязательно для заполнения.',
			'products.*.price.numeric' => 'Цена товара должна быть числом.',
			'products.*.price.min' => 'Цена товара должна быть не менее :min.',
		];
	}

	/**
	 * Get custom attributes for validator errors.
	 *
	 * @return array<string, string>
	 */
	public function attributes(): array
	{
		return [
			'home' => 'Дом',
			'apartment' => 'Квартира',
			'entrance' => 'Подъезд',
			'floor' => 'Этаж',
			'street' => 'Улица',
			'city' => 'Город',
			'name' => 'Имя',
			'phone' => 'Телефон',
			'comment' => 'Комментарий',
			'prepare_in_time' => 'Время приготовления',
			'paymentType' => 'Тип оплаты',
			'deliveryType' => 'Тип доставки',
			'products' => 'Товары',
			'products.*.id' => 'ID товара',
			'products.*.variation_id' => 'ID вариации товара',
			'products.*.quantity' => 'Количество товара',
			'products.*.price' => 'Цена товара',
		];
	}
}
