<?php

namespace App\Exports;

use App\Models\CashRegister;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class CashRegisterExport implements FromCollection, WithHeadings, WithMapping, WithStyles
{
    protected $dateFrom;
    protected $dateTo;

    public function __construct($dateFrom, $dateTo)
    {
        $this->dateFrom = $dateFrom;
        $this->dateTo = $dateTo;
    }

    public function collection()
    {
        return CashRegister::with('user')
            ->whereBetween('date', [$this->dateFrom, $this->dateTo])
            ->latest()
            ->get();
    }

    public function headings(): array
    {
        return ['Fecha', 'Usuario', 'Fondo de Caja', 'Efectivo Esperado', 'Efectivo Real', 'Diferencia', 'Estado', 'Apertura', 'Cierre'];
    }

    public function map($register): array
    {
        return [
            $register->date,
            $register->user->name,
            $register->opening_amount,
            $register->expected_cash,
            $register->actual_total,
            $register->difference,
            $register->status,
            $register->opened_at?->format('d/m/Y H:i'),
            $register->closed_at?->format('d/m/Y H:i'),
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [1 => ['font' => ['bold' => true, 'size' => 12]]];
    }
}
