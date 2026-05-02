<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Sale;
use App\Models\SaleDetail;
use App\Models\Product;
use App\Models\Movement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SaleApiController extends Controller
{
    public function index()
    {
        $sales = Sale::with('user')
            ->where('user_id', auth()->id())
            ->latest()
            ->limit(50)
            ->get();
        return response()->json($sales);
    }

    public function show(Sale $sale)
    {
        $sale->load(['details.product', 'user']);
        return response()->json($sale);
    }

    public function store(Request $request)
    {
        $request->validate([
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity_type' => 'required|in:box,piece',
            'items.*.quantity' => 'required|integer|min:1',
            'customer_name' => 'nullable|string|max:255',
            'subtotal' => 'required|numeric|min:0',
            'tax' => 'required|numeric|min:0',
            'total' => 'required|numeric|min:0',
            'amount_paid' => 'required|numeric|min:0',
            'payment_method' => 'required|string',
        ]);

        DB::beginTransaction();
        try {
            $sale = Sale::create([
                'folio' => 'M-' . str_pad(Sale::withTrashed()->max('id') + 1, 6, '0', STR_PAD_LEFT),
                'user_id' => auth()->id(),
                'customer_name' => $request->customer_name,
                'subtotal' => $request->subtotal,
                'tax' => $request->tax,
                'total' => $request->total,
                'amount_paid' => $request->amount_paid,
                'change_amount' => $request->amount_paid - $request->total,
                'payment_method' => $request->payment_method,
                'synced' => true,
                'synced_at' => now(),
            ]);

            foreach ($request->items as $item) {
                $product = Product::findOrFail($item['product_id']);
                $oldBoxes = $product->stock_boxes;
                $oldPieces = $product->stock_pieces;

                SaleDetail::create([
                    'sale_id' => $sale->id,
                    'product_id' => $product->id,
                    'quantity_type' => $item['quantity_type'],
                    'quantity' => $item['quantity'],
                    'unit_price' => $product->price,
                    'total' => $item['quantity'] * $product->price,
                ]);

                if ($item['quantity_type'] === 'box') {
                    $product->stock_boxes -= $item['quantity'];
                } else {
                    $product->stock_pieces -= $item['quantity'];
                }
                $product->save();

                Movement::create([
                    'product_id' => $product->id,
                    'user_id' => auth()->id(),
                    'type' => 'sale',
                    'quantity_type' => $item['quantity_type'],
                    'quantity' => $item['quantity'],
                    'stock_boxes_before' => $oldBoxes,
                    'stock_pieces_before' => $oldPieces,
                    'stock_boxes_after' => $product->stock_boxes,
                    'stock_pieces_after' => $product->stock_pieces,
                    'reference_id' => $sale->id,
                    'reference_type' => 'Sale',
                ]);
            }

            DB::commit();
            return response()->json(['success' => true, 'sale' => $sale], 201);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }
}
