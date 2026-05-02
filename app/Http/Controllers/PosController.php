<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleDetail;
use App\Models\Movement;
use App\Models\CashRegister;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PosController extends Controller
{
    public function index()
    {
        $categories = \App\Models\Category::where('is_active', true)->get();
        $products = Product::with('category')
            ->where('is_active', true)
            ->get()
            ->map(function ($product) {
                return [
                    'id' => (int) $product->id,
                    'name' => $product->name,
                    'barcode' => $product->barcode,
                    'price' => (float) $product->price,
                    'stock_boxes' => (int) $product->stock_boxes,
                    'stock_pieces' => (int) $product->stock_pieces,
                    'pieces_per_box' => (int) $product->pieces_per_box,
                    'category_id' => (int) $product->category_id,
                    'category_name' => $product->category->name,
                    'isLowStock' => $product->isLowStock(),
                ];
            });
        $activeCashRegister = CashRegister::where('status', 'open')
            ->whereDate('date', now())
            ->first();
        return view('pos.index', compact('categories', 'products', 'activeCashRegister'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_name' => 'nullable|string|max:255',
            'customer_rfc' => 'nullable|string|max:20',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity_type' => 'required|in:box,piece',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.unit_price' => 'required|numeric|min:0',
            'items.*.total' => 'required|numeric|min:0',
            'subtotal' => 'required|numeric|min:0',
            'tax' => 'required|numeric|min:0',
            'discount' => 'nullable|numeric|min:0',
            'total' => 'required|numeric|min:0',
            'amount_paid' => 'required|numeric|min:0',
            'payment_method' => 'required|string|in:cash,card,transfer',
        ]);

        DB::beginTransaction();
        try {
            $sale = Sale::create([
                'folio' => $this->generateFolio(),
                'user_id' => auth()->id(),
                'customer_name' => $request->customer_name,
                'customer_rfc' => $request->customer_rfc,
                'subtotal' => $request->subtotal,
                'tax' => $request->tax,
                'discount' => $request->discount ?? 0,
                'total' => $request->total,
                'amount_paid' => $request->amount_paid,
                'change_amount' => $request->amount_paid - $request->total,
                'payment_method' => $request->payment_method,
                'status' => 'completed',
                'notes' => $request->notes,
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
                    'unit_price' => $item['unit_price'],
                    'total' => $item['total'],
                ]);

                if ($item['quantity_type'] === 'box') {
                    $product->stock_boxes -= $item['quantity'];
                } else {
                    $product->stock_pieces -= $item['quantity'];
                    while ($product->stock_pieces < 0 && $product->stock_boxes > 0) {
                        $product->stock_boxes--;
                        $product->stock_pieces += $product->pieces_per_box;
                    }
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

            ActivityLog::log('sale_created', $sale, null, ['total' => $sale->total, 'folio' => $sale->folio]);
            DB::commit();

            return response()->json([
                'success' => true,
                'sale' => $sale->load('details.product'),
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }

    public function show(Sale $sale)
    {
        $sale->load(['details.product', 'user']);
        return view('pos.ticket', compact('sale'));
    }

    public function print(Sale $sale)
    {
        $sale->load(['details.product', 'user']);
        return view('pos.print', compact('sale'));
    }

    private function generateFolio()
    {
        $last = Sale::withTrashed()->latest('id')->first();
        $number = $last ? $last->id + 1 : 1;
        return 'V-' . str_pad($number, 6, '0', STR_PAD_LEFT);
    }

    public function sync(Request $request)
    {
        return (new \App\Http\Controllers\Api\SyncApiController)->sync($request);
    }
}
