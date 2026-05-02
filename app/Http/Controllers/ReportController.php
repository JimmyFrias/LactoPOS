<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\Product;
use App\Models\CashRegister;
use App\Models\Movement;
use App\Exports\SalesExport;
use App\Exports\InventoryExport;
use App\Exports\CashRegisterExport;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade as PDF;
use Maatwebsite\Excel\Facades\Excel;

class ReportController extends Controller
{
    public function index()
    {
        return view('reports.index');
    }

    public function sales(Request $request)
    {
        $dateFrom = $request->get('date_from', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $dateTo = $request->get('date_to', Carbon::now()->format('Y-m-d'));
        $sales = Sale::with(['user', 'details.product'])
            ->whereBetween('created_at', [$dateFrom, $dateTo . ' 23:59:59'])
            ->where('status', 'completed')
            ->latest()
            ->get();
        $totalSales = $sales->count();
        $totalAmount = $sales->sum('total');
        $totalTax = $sales->sum('tax');
        $avgTicket = $totalSales > 0 ? $totalAmount / $totalSales : 0;
        return view('reports.sales', compact('sales', 'dateFrom', 'dateTo', 'totalSales', 'totalAmount', 'totalTax', 'avgTicket'));
    }

    public function inventory()
    {
        $products = Product::with('category')
            ->where('is_active', true)
            ->get()
            ->map(function ($product) {
                $product->total_pieces = $product->getTotalStock();
                $product->total_value = $product->getTotalStock() * $product->price;
                $product->is_low_stock = $product->isLowStock();
                return $product;
            });
        $totalValue = $products->sum('total_value');
        $lowStockCount = $products->filter->is_low_stock->count();
        return view('reports.inventory', compact('products', 'totalValue', 'lowStockCount'));
    }

    public function cashRegisters(Request $request)
    {
        $dateFrom = $request->get('date_from', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $dateTo = $request->get('date_to', Carbon::now()->format('Y-m-d'));
        $cashRegisters = CashRegister::with('user')
            ->whereBetween('date', [$dateFrom, $dateTo])
            ->latest()
            ->get();
        $totalDifference = $cashRegisters->sum('difference');
        return view('reports.cash-registers', compact('cashRegisters', 'dateFrom', 'dateTo', 'totalDifference'));
    }

    public function exportSalesExcel(Request $request)
    {
        $dateFrom = $request->get('date_from', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $dateTo = $request->get('date_to', Carbon::now()->format('Y-m-d'));
        return Excel::download(new SalesExport($dateFrom, $dateTo), 'ventas_' . $dateFrom . '_' . $dateTo . '.xlsx');
    }

    public function exportInventoryExcel()
    {
        return Excel::download(new InventoryExport, 'inventario_' . now()->format('Y-m-d') . '.xlsx');
    }

    public function exportCashRegisterExcel(Request $request)
    {
        $dateFrom = $request->get('date_from', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $dateTo = $request->get('date_to', Carbon::now()->format('Y-m-d'));
        return Excel::download(new CashRegisterExport($dateFrom, $dateTo), 'arqueo_' . $dateFrom . '_' . $dateTo . '.xlsx');
    }

    public function exportSalesPdf(Request $request)
    {
        $dateFrom = $request->get('date_from', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $dateTo = $request->get('date_to', Carbon::now()->format('Y-m-d'));
        $sales = Sale::with(['user', 'details.product'])
            ->whereBetween('created_at', [$dateFrom, $dateTo . ' 23:59:59'])
            ->where('status', 'completed')
            ->latest()
            ->get();
        $totalAmount = $sales->sum('total');
        $pdf = PDF::loadView('reports.pdf.sales', compact('sales', 'dateFrom', 'dateTo', 'totalAmount'));
        return $pdf->download('ventas_' . $dateFrom . '_' . $dateTo . '.pdf');
    }
}
