<?php

namespace App\Http\Requests\Api\V1\Admin;

use Illuminate\Foundation\Http\FormRequest;

class CreateCategoryRequest extends FormRequest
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
			'name' => ['required', 'string', 'max:255', 'unique:categories,name'],
			'pagetitle' => ['required', 'string', 'max:255'],
			'description' => 'required',
			'parent_id' => ['required', 'exists:categories,id'],
			'meta_title' => ['sometimes', 'string', 'max:255'],
			'meta_description' => ['sometimes', 'string', 'max:255'],
			'meta_keyword' => ['sometimes', 'string', 'max:255'],
			'published' => ['required', 'boolean'],
		];
	}

	public function messages(): array
	{
		return [
			// Сообщения для name
			'name.required' => 'Название категории обязательно для заполнения.',
			'name.string' => 'Название категории должно быть строкой.',
			'name.max' => 'Название категории не должно превышать :max символов.',
			'name.unique' => 'Категория с таким названием уже существует.',

			// Сообщения для pagetitle
			'pagetitle.required' => 'Заголовок страницы обязателен для заполнения.',
			'pagetitle.string' => 'Заголовок страницы должен быть строкой.',
			'pagetitle.max' => 'Заголовок страницы не должен превышать :max символов.',

			// Сообщения для description
			'description.required' => 'Описание категории обязательно для заполнения.',

			// Сообщения для parent_id
			'parent_id.required' => 'Родительская категория обязательна для заполнения.',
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
			'published.required' => 'Статус публикации обязателен для заполнения.',
			'published.boolean' => 'Статус публикации должен быть логическим значением (true/false).',
		];
	}
}
