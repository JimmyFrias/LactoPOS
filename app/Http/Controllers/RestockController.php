<?php

namespace App\Http\Controllers;

use App\Models\Restock;
use App\Models\RestockDetail;
use App\Models\Product;
use App\Models\Movement;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RestockController extends Controller
{
    public function index()
    {
        $restocks = Restock::with(['user', 'details.product'])
            ->latest()
            ->paginate(15);
        return view('restocks.index', compact('restocks'));
    }

    public function create()
    {
        $products = Product::where('is_active', true)->get();
        return view('restocks.create', compact('products'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'type' => 'required|string|in:reabastecimiento,devolucion,otro',
            'notes' => 'nullable|string|max:500',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity_type' => 'required|in:box,piece',
            'items.*.quantity' => 'required|integer|min:1',
        ]);

        DB::beginTransaction();
        try {
            $restock = Restock::create([
                'folio' => $this->generateFolio(),
                'user_id' => auth()->id(),
                'type' => $request->type,
                'notes' => $request->notes,
                'status' => 'completed',
            ]);

            foreach ($request->items as $item) {
                $product = Product::findOrFail($item['product_id']);
                $oldBoxes = $product->stock_boxes;
                $oldPieces = $product->stock_pieces;

                RestockDetail::create([
                    'restock_id' => $restock->id,
                    'product_id' => $product->id,
                    'quantity_type' => $item['quantity_type'],
                    'quantity' => $item['quantity'],
                ]);

                if ($item['quantity_type'] === 'box') {
                    $product->stock_boxes += $item['quantity'];
                } else {
                    $product->stock_pieces += $item['quantity'];
                }
                $product->save();

                Movement::create([
                    'product_id' => $product->id,
                    'user_id' => auth()->id(),
                    'type' => 'restock',
                    'quantity_type' => $item['quantity_type'],
                    'quantity' => $item['quantity'],
                    'stock_boxes_before' => $oldBoxes,
                    'stock_pieces_before' => $oldPieces,
                    'stock_boxes_after' => $product->stock_boxes,
                    'stock_pieces_after' => $product->stock_pieces,
                    'reason' => $request->type === 'reabastecimiento' ? 'Alta por Reabastecimiento' : $request->notes,
                    'reference_id' => $restock->id,
                    'reference_type' => 'Restock',
                ]);
            }

            ActivityLog::log('restock_created', $restock, null, ['folio' => $restock->folio]);
            DB::commit();
            return redirect()->route('restocks.index')->with('success', 'Reabastecimiento registrado exitosamente.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Error al registrar reabastecimiento: ' . $e->getMessage());
        }
    }

    public function show(Restock $restock)
    {
        $restock->load(['user', 'details.product']);
        return view('restocks.show', compact('restock'));
    }

    private function generateFolio()
    {
        $last = Restock::latest('id')->first();
        $number = $last ? $last->id + 1 : 1;
        return 'R-' . str_pad($number, 6, '0', STR_PAD_LEFT);
    }
}
