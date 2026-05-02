<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\Movement;
use App\Models\ActivityLog;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SaleController extends Controller
{
    public function index()
    {
        $sales = Sale::with(['user', 'details.product'])
            ->when(request('date_from'), function ($q) {
                $q->whereDate('created_at', '>=', request('date_from'));
            })
            ->when(request('date_to'), function ($q) {
                $q->whereDate('created_at', '<=', request('date_to'));
            })
            ->when(request('user'), function ($q) {
                $q->where('user_id', request('user'));
            })
            ->when(request('search'), function ($q) {
                $q->where('folio', 'like', '%' . request('search') . '%')
                    ->orWhere('customer_name', 'like', '%' . request('search') . '%');
            })
            ->latest()
            ->paginate(15);
        $users = \App\Models\User::where('is_active', true)->get();
        return view('sales.index', compact('sales', 'users'));
    }

    public function show(Sale $sale)
    {
        $sale->load(['details.product', 'user']);
        return view('sales.show', compact('sale'));
    }

    public function cancel(Sale $sale)
    {
        DB::beginTransaction();
        try {
            foreach ($sale->details as $detail) {
                $product = $detail->product;
                $oldBoxes = $product->stock_boxes;
                $oldPieces = $product->stock_pieces;
                if ($detail->quantity_type === 'box') {
                    $product->stock_boxes += $detail->quantity;
                } else {
                    $product->stock_pieces += $detail->quantity;
                }
                $product->save();

                Movement::create([
                    'product_id' => $product->id,
                    'user_id' => auth()->id(),
                    'type' => 'entry',
                    'quantity_type' => $detail->quantity_type,
                    'quantity' => $detail->quantity,
                    'stock_boxes_before' => $oldBoxes,
                    'stock_pieces_before' => $oldPieces,
                    'stock_boxes_after' => $product->stock_boxes,
                    'stock_pieces_after' => $product->stock_pieces,
                    'reason' => 'Cancelacion de venta ' . $sale->folio,
                    'reference_id' => $sale->id,
                    'reference_type' => 'Sale',
                ]);
            }
            $sale->status = 'cancelled';
            $sale->save();
            ActivityLog::log('sale_cancelled', $sale, ['status' => 'completed'], ['status' => 'cancelled']);
            DB::commit();
            return redirect()->route('sales.index')->with('success', 'Venta cancelada correctamente.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Error al cancelar la venta: ' . $e->getMessage());
        }
    }
}
