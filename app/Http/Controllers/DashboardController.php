<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\Product;
use App\Models\CashRegister;
use App\Models\Movement;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today();
        $todaySales = Sale::whereDate('created_at', $today)->where('status', 'completed')->sum('total');
        $todaySalesCount = Sale::whereDate('created_at', $today)->where('status', 'completed')->count();
        $lowStockProducts = Product::where('is_active', true)->get()->filter->isLowStock();
        $activeCashRegister = CashRegister::where('status', 'open')
            ->whereDate('date', $today)
            ->first();
        $recentSales = Sale::with('user', 'details.product')
            ->latest()
            ->take(10)
            ->get();
        $weeklySales = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $weeklySales[] = [
                'date' => $date->format('d/m'),
                'total' => Sale::whereDate('created_at', $date)->where('status', 'completed')->sum('total'),
                'count' => Sale::whereDate('created_at', $date)->where('status', 'completed')->count(),
            ];
        }
        $totalProducts = Product::where('is_active', true)->count();
        $monthSales = Sale::whereMonth('created_at', Carbon::now()->month)
            ->whereYear('created_at', Carbon::now()->year)
            ->where('status', 'completed')
            ->sum('total');

        return view('dashboard.index', compact(
            'todaySales', 'todaySalesCount', 'lowStockProducts',
            'activeCashRegister', 'recentSales', 'weeklySales',
            'totalProducts', 'monthSales'
        ));
    }
}
