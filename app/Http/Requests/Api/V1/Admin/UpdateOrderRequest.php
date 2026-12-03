<?php

namespace App\Http\Requests\Api\V1\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateOrderRequest extends FormRequest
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
			'order_status_id' => ['required', 'numeric', 'exists:order_statuses,id'],
		];
	}

	public function messages(): array
	{
		return [
			'order_status_id.required' => 'Cтатус заказа обязателен для заполнения.',
			'order_status_id.numeric' => 'ID статуса заказа должен быть числом.',
			'order_status_id.exists' => 'Выбранный статус заказа не существует.',
		];
	}
}
