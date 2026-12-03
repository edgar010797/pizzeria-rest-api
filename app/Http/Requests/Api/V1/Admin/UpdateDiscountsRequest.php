<?php

namespace App\Http\Requests\Api\V1\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateDiscountsRequest extends FormRequest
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
			'discount_amount' => ['sometimes', 'numeric', 'min:1', 'prohibits:discount_percentage', 'required_without_all:discount_percentage'],
			'discount_percentage' => ['sometimes', 'numeric', 'min:1', 'max:100', 'prohibits:discount_amount', 'required_without_all:discount_amount'],
			'date_start' => ['sometimes', 'date'],
			'date_end' => ['sometimes', 'date', 'after:date_start', 'after_or_equal:today'],
			'published' => ['sometimes', 'boolean'],
		];
	}

	public function messages(): array
	{
		return [
			// Сообщения для discount_amount
			'discount_amount.numeric' => 'Сумма скидки должна быть числом.',
			'discount_amount.min' => 'Сумма скидки должна быть не менее :min.',
			'discount_amount.prohibits' => 'Нельзя указывать одновременно сумму скидки и процент скидки.',
			'discount_amount.required_without_all' => 'При обновлении необходимо указать либо сумму скидки, либо процент скидки.',

			// Сообщения для discount_percentage
			'discount_percentage.numeric' => 'Процент скидки должен быть числом.',
			'discount_percentage.min' => 'Процент скидки должен быть не менее :min%.',
			'discount_percentage.max' => 'Процент скидки не может превышать :max%.',
			'discount_percentage.prohibits' => 'Нельзя указывать одновременно процент скидки и сумму скидки.',
			'discount_percentage.required_without_all' => 'При обновлении необходимо указать либо процент скидки, либо сумму скидки.',

			// Сообщения для date_start
			'date_start.date' => 'Дата начала должна быть в формате даты.',

			// Сообщения для date_end
			'date_end.date' => 'Дата окончания должна быть в формате даты.',
			'date_end.after' => 'Дата окончания должна быть позже даты начала.',
			'date_end.after_or_equal' => 'Дата окончания не может быть в прошлом.',

			// Сообщения для published
			'published.boolean' => 'Статус публикации должен быть логическим значением (true/false).',
		];
	}
}
