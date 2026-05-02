<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Sale;
use App\Models\Movement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SyncApiController extends Controller
{
    public function status()
    {
        $unsyncedSales = Sale::where('synced', false)->count();
        return response()->json([
            'synced' => true,
            'pending_sales' => $unsyncedSales,
            'server_time' => now()->toIso8601String(),
        ]);
    }

    public function sync(Request $request)
    {
        $request->validate([
            'sales' => 'required|array',
        ]);

        DB::beginTransaction();
        try {
            $synced = [];
            foreach ($request->sales as $saleData) {
                if (isset($saleData['local_id'])) {
                    $existing = Sale::where('folio', $saleData['local_id'])->first();
                    if ($existing) {
                        $synced[] = $saleData['local_id'];
                        continue;
                    }
                }

                $sale = Sale::create([
                    'folio' => $saleData['local_id'] ?? ('O-' . str_pad(Sale::withTrashed()->max('id') + 1, 6, '0', STR_PAD_LEFT)),
                    'user_id' => auth()->id(),
                    'customer_name' => $saleData['customer_name'] ?? null,
                    'subtotal' => $saleData['subtotal'],
                    'tax' => $saleData['tax'] ?? 0,
                    'discount' => $saleData['discount'] ?? 0,
                    'total' => $saleData['total'],
                    'amount_paid' => $saleData['amount_paid'],
                    'change_amount' => $saleData['change_amount'] ?? 0,
                    'payment_method' => $saleData['payment_method'] ?? 'cash',
                    'status' => 'completed',
                    'synced' => true,
                    'synced_at' => now(),
                ]);

                foreach ($saleData['items'] as $item) {
                    $product = \App\Models\Product::findOrFail($item['product_id']);
                    $oldBoxes = $product->stock_boxes;
                    $oldPieces = $product->stock_pieces;

                    \App\Models\SaleDetail::create([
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

                $synced[] = $saleData['local_id'];
            }

            DB::commit();
            return response()->json(['success' => true, 'synced' => $synced]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }
}
