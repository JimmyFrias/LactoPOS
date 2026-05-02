<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProductRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        $productId = $this->route('product')?->id;
        return [
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'barcode' => 'nullable|string|max:50|unique:products,barcode,' . $productId,
            'description' => 'nullable|string|max:500',
            'price' => 'required|numeric|min:0',
            'cost' => 'nullable|numeric|min:0',
            'pieces_per_box' => 'required|integer|min:1',
            'stock_boxes' => 'nullable|integer|min:0',
            'stock_pieces' => 'nullable|integer|min:0',
            'min_stock_boxes' => 'nullable|integer|min:0',
            'min_stock_pieces' => 'nullable|integer|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'is_active' => 'boolean',
        ];
    }

    public function messages()
    {
        return [
            'category_id.required' => 'La categoria es obligatoria.',
            'name.required' => 'El nombre del producto es obligatorio.',
            'price.required' => 'El precio es obligatorio.',
            'price.numeric' => 'El precio debe ser un valor numerico.',
            'pieces_per_box.required' => 'Piezas por caja es obligatorio.',
            'image.image' => 'El archivo debe ser una imagen.',
            'image.max' => 'La imagen no debe superar los 2MB.',
        ];
    }
}
