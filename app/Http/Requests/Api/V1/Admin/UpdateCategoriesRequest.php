<?php

namespace App\Http\Requests\Api\V1\Admin;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateCategoriesRequest extends FormRequest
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
			'name' => ['sometimes', 'string', 'max:255', 'unique:categories,name'],
			'pagetitle' => ['sometimes', 'string', 'max:255'],
			'description' => 'sometimes',
			'parent_id' => ['sometimes',  Rule::when($this->input('parent_id') != 0, ['exists:categories,id'])],
			'meta_title' => ['sometimes', 'string', 'max:255'],
			'meta_description' => ['sometimes', 'string', 'max:255'],
			'meta_keyword' => ['sometimes', 'string', 'max:255'],
			'published' => ['sometimes', 'boolean'],
		];
	}

	public function messages(): array
	{
		return [
			// Сообщения для name
			'name.string' => 'Название категории должно быть строкой.',
			'name.max' => 'Название категории не должно превышать :max символов.',
			'name.unique' => 'Категория с таким названием уже существует.',

			// Сообщения для pagetitle
			'pagetitle.string' => 'Заголовок страницы должен быть строкой.',
			'pagetitle.max' => 'Заголовок страницы не должен превышать :max символов.',

			// Сообщения для description
			// Нет сообщений, так как нет правил валидации

			// Сообщения для parent_id
			'parent_id.exists' => 'Выбранная родительская категория не существует.',

			// Сообщения для meta_title
			'meta_title.string' => 'Мета-заголовок должен быть строкой.',
			'meta_title.max' => 'Мета-заголовок не должен превышать :max символов.',

			// Сообщения для meta_description
			'meta_description.string' => 'Мета-описание должно быть строкой.',
			'meta_description.max' => 'Мета-описание не должно превышать :max символов.',

			// Сообщения для meta_keyword
			'meta_keyword.string' => 'Мета-ключевые слова должны быть строкой.',
			'meta_keyword.max' => 'Мета-ключевые слова не должны превышать :max символов.',

			// Сообщения для published
			'published.boolean' => 'Статус публикации должен быть логическим значением (true/false).',
		];
	}
}
