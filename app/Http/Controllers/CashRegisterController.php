<?php

namespace App\Http\Controllers;

use App\Models\CashRegister;
use App\Models\Sale;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Carbon\Carbon;

class CashRegisterController extends Controller
{
    public function index()
    {
        $cashRegisters = CashRegister::with('user')
            ->latest()
            ->paginate(15);
        return view('cash-registers.index', compact('cashRegisters'));
    }

    public function create()
    {
        $today = Carbon::today();
        $existingOpen = CashRegister::where('user_id', auth()->id())
            ->where('status', 'open')
            ->first();
        return view('cash-registers.create', compact('existingOpen'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'opening_amount' => 'required|numeric|min:0',
            'date' => 'required|date',
        ]);

        $cashRegister = CashRegister::create([
            'user_id' => auth()->id(),
            'date' => $request->date,
            'opening_amount' => $request->opening_amount,
            'expected_cash' => $request->opening_amount,
            'status' => 'open',
            'opened_at' => now(),
        ]);

        ActivityLog::log('cash_register_opened', $cashRegister, null, ['opening_amount' => $cashRegister->opening_amount]);
        return redirect()->route('dashboard')->with('success', 'Caja abierta exitosamente.');
    }

    public function close(CashRegister $cashRegister)
    {
        $todaySales = Sale::whereDate('created_at', $cashRegister->date)
            ->where('status', 'completed')
            ->sum('total');
        $cashRegister->expected_cash = $cashRegister->opening_amount + $todaySales;
        $cashRegister->status = 'closed';
        $cashRegister->closed_at = now();
        $cashRegister->save();

        ActivityLog::log('cash_register_closed', $cashRegister, ['status' => 'open'], ['status' => 'closed', 'expected_cash' => $cashRegister->expected_cash]);
        return redirect()->route('cash-registers.index')->with('success', 'Caja cerrada exitosamente.');
    }

    public function edit(CashRegister $cashRegister)
    {
        $todaySales = Sale::whereDate('created_at', $cashRegister->date)
            ->where('status', 'completed')
            ->sum('total');
        return view('cash-registers.edit', compact('cashRegister', 'todaySales'));
    }

    public function update(Request $request, CashRegister $cashRegister)
    {
        $request->validate([
            'actual_bills_1000' => 'nullable|numeric|min:0',
            'actual_bills_500' => 'nullable|numeric|min:0',
            'actual_bills_200' => 'nullable|numeric|min:0',
            'actual_bills_100' => 'nullable|numeric|min:0',
            'actual_bills_50' => 'nullable|numeric|min:0',
            'actual_bills_20' => 'nullable|numeric|min:0',
            'actual_coins_10' => 'nullable|numeric|min:0',
            'actual_coins_5' => 'nullable|numeric|min:0',
            'actual_coins_2' => 'nullable|numeric|min:0',
            'actual_coins_1' => 'nullable|numeric|min:0',
            'actual_coins_050' => 'nullable|numeric|min:0',
            'observations' => 'nullable|string|max:500',
        ]);

        $cashRegister->fill($request->only([
            'actual_bills_1000', 'actual_bills_500', 'actual_bills_200',
            'actual_bills_100', 'actual_bills_50', 'actual_bills_20',
            'actual_coins_10', 'actual_coins_5', 'actual_coins_2',
            'actual_coins_1', 'actual_coins_050', 'observations',
        ]));
        $cashRegister->actual_total = $cashRegister->calculateActualTotal();
        $cashRegister->difference = $cashRegister->actual_total - $cashRegister->expected_cash;
        $cashRegister->save();

        ActivityLog::log('cash_register_updated', $cashRegister);
        return redirect()->route('cash-registers.index')->with('success', 'Arqueo de caja actualizado.');
    }
}
