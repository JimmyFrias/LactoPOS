<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductApiController extends Controller
{
    public function index()
    {
        $products = Product::with('category')
            ->where('is_active', true)
            ->get()
            ->map(function ($product) {
                return [
                    'id' => $product->id,
                    'name' => $product->name,
                    'barcode' => $product->barcode,
                    'price' => $product->price,
                    'stock_boxes' => $product->stock_boxes,
                    'stock_pieces' => $product->stock_pieces,
                    'pieces_per_box' => $product->pieces_per_box,
                    'category' => $product->category->name,
                ];
            });
        return response()->json($products);
    }

    public function show(Product $product)
    {
        return response()->json([
            'id' => $product->id,
            'name' => $product->name,
            'barcode' => $product->barcode,
            'price' => $product->price,
            'stock_boxes' => $product->stock_boxes,
            'stock_pieces' => $product->stock_pieces,
            'pieces_per_box' => $product->pieces_per_box,
            'category' => $product->category->name,
        ]);
    }
}
