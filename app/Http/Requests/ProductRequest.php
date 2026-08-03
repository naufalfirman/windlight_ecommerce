<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->role === 'admin';
    }

    public function rules(): array
    {
        $productId = $this->route('product')?->id;

        return [
            'name'        => 'required|string|max:255',
            'slug'        => 'required|string|max:255|unique:products,slug,' . $productId,
            'category_id' => 'required|exists:categories,id',
            'description' => 'nullable|string',
            'price'       => 'required|numeric|min:0',
            'stock'       => 'required|integer|min:0',
            'weight'      => 'nullable|integer|min:0',
            'status'      => 'boolean',
            'images'      => 'nullable|array',
            'images.*'    => 'image|mimes:jpg,jpeg,png,webp|max:2048',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'        => 'Product name is required.',
            'slug.required'        => 'Slug is required.',
            'slug.unique'          => 'This slug is already taken. Please choose another.',
            'category_id.required' => 'Please select a category.',
            'category_id.exists'   => 'Selected category does not exist.',
            'price.required'       => 'Price is required.',
            'price.min'            => 'Price cannot be negative.',
            'stock.required'       => 'Stock quantity is required.',
            'stock.min'            => 'Stock cannot be negative.',
            'images.*.image'       => 'Each file must be an image.',
            'images.*.max'         => 'Each image may not exceed 2MB.',
        ];
    }
}
