<?php

namespace App\Http\Requests\Api\V1\Admin;

use Illuminate\Foundation\Http\FormRequest;

class CreateProductRequest extends FormRequest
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
            'name' => ['required', 'string', 'max:255', 'unique:products,name'],
            'pagetitle' => ['required', 'string', 'max:255'],
            'description' => 'required',
            'category_id' => ['required', 'exists:categories,id'],
            'price' => ['sometimes', 'numeric', 'min:0'],
            'meta_title' => ['sometimes', 'string', 'max:255'],
            'meta_description' => ['sometimes', 'string', 'max:255'],
            'meta_keyword' => ['sometimes', 'string', 'max:255'],
            'published' => ['required', 'boolean'],
            'images' => ['sometimes', 'array', 'max:5'],
            'images.*' => ['sometimes', 'image', 'mimes:jpeg,jpg,png'],
            'variations' => ['sometimes', 'array'],
            'variations.*' => ['sometimes', 'array', 'min:1'],
            'variations.*.*' => ['sometimes', 'numeric', 'min:1', 'exists:attributes,id'],
            'discounts' => ['sometimes', 'array'],
            'discounts.*' => ['sometimes', 'numeric', 'min:1', 'exists:discounts,id'],
        ];
    }

    public function messages(): array
    {
        return [
            // Сообщения для name
            'name.required' => 'Название товара обязательно для заполнения.',
            'name.string' => 'Название товара должно быть строкой.',
            'name.max' => 'Название товара не должно превышать :max символов.',
            'name.unique' => 'Товар с таким названием уже существует.',

            // Сообщения для pagetitle
            'pagetitle.required' => 'Заголовок страницы обязателен для заполнения.',
            'pagetitle.string' => 'Заголовок страницы должен быть строкой.',
            'pagetitle.max' => 'Заголовок страницы не должен превышать :max символов.',

            // Сообщения для description
            'description.required' => 'Описание товара обязательно для заполнения.',

            // Сообщения для category_id
            'category_id.required' => 'Категория товара обязательна для заполнения.',
            'category_id.exists' => 'Выбранная категория не существует.',

            // Сообщения для price
            'price.numeric' => 'Цена должна быть числом.',
            'price.min' => 'Цена не может быть отрицательной.',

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

            // Сообщения для images
            'images.array' => 'Изображения должны быть переданы в виде массива.',
            'images.max' => 'Максимальное количество изображений: :max.',

            // Сообщения для images.*
            'images.*.image' => 'Файл должен быть изображением.',
            'images.*.mimes' => 'Изображение должно быть в формате: :values.',

            // Сообщения для variations
            'variations.array' => 'Вариации должны быть переданы в виде массива.',

            // Сообщения для variations.*
            'variations.*.array' => 'Каждая вариация должна быть массивом.',
            'variations.*.min' => 'Каждая вариация должна содержать хотя бы один элемент.',

            // Сообщения для variations.*.*
            'variations.*.*.numeric' => 'ID атрибута должно быть числом.',
            'variations.*.*.min' => 'ID атрибута должно быть не менее :min.',
            'variations.*.*.exists' => 'Один из выбранных атрибутов не существует.',

            // Сообщения для discounts
            'discounts.array' => 'Скидки должны быть переданы в виде массива.',

            // Сообщения для discounts.*
            'discounts.*.numeric' => 'ID скидки должно быть числом.',
            'discounts.*.min' => 'ID скидки должно быть не менее :min.',
            'discounts.*.exists' => 'Одна из выбранных скидок не существует.',
        ];
    }
}
