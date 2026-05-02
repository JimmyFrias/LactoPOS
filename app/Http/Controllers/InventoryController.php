<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Movement;
use App\Models\Category;
use Illuminate\Http\Request;

class InventoryController extends Controller
{
    public function index()
    {
        $products = Product::with('category')
            ->where('is_active', true)
            ->get()
            ->map(function ($product) {
                $product->total_pieces = $product->getTotalStock();
                $product->is_low_stock = $product->isLowStock();
                return $product;
            });
        $categories = Category::where('is_active', true)->get();
        $lowStockCount = $products->filter->is_low_stock->count();
        return view('inventory.index', compact('products', 'categories', 'lowStockCount'));
    }

    public function kardex(Product $product)
    {
        $movements = Movement::with(['product', 'user'])
            ->where('product_id', $product->id)
            ->latest()
            ->paginate(20);
        return view('inventory.kardex', compact('product', 'movements'));
    }

    public function adjust(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity_type' => 'required|in:box,piece',
            'quantity' => 'required|integer|min:0',
            'reason' => 'nullable|string|max:500',
        ]);
        $product = Product::findOrFail($request->product_id);
        $oldBoxes = $product->stock_boxes;
        $oldPieces = $product->stock_pieces;
        if ($request->quantity_type === 'box') {
            $product->stock_boxes = $request->quantity;
        } else {
            $product->stock_pieces = $request->quantity;
        }
        $product->save();
        Movement::create([
            'product_id' => $product->id,
            'user_id' => auth()->id(),
            'type' => 'adjustment',
            'quantity_type' => $request->quantity_type,
            'quantity' => abs($request->quantity - ($request->quantity_type === 'box' ? $oldBoxes : $oldPieces)),
            'stock_boxes_before' => $oldBoxes,
            'stock_pieces_before' => $oldPieces,
            'stock_boxes_after' => $product->stock_boxes,
            'stock_pieces_after' => $product->stock_pieces,
            'reason' => $request->reason,
        ]);
        return redirect()->route('inventory.index')->with('success', 'Inventario ajustado correctamente.');
    }
}
