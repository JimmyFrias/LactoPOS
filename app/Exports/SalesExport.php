<?php

namespace App\Exports;

use App\Models\Sale;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class SalesExport implements FromCollection, WithHeadings, WithMapping, WithStyles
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
        return Sale::with(['user', 'details.product'])
            ->whereBetween('created_at', [$this->dateFrom, $this->dateTo . ' 23:59:59'])
            ->where('status', 'completed')
            ->latest()
            ->get();
    }

    public function headings(): array
    {
        return ['Folio', 'Fecha', 'Vendedor', 'Cliente', 'RFC', 'Subtotal', 'IVA', 'Descuento', 'Total', 'Metodo de Pago', 'Estado'];
    }

    public function map($sale): array
    {
        return [
            $sale->folio,
            $sale->created_at->format('d/m/Y H:i'),
            $sale->user->name,
            $sale->customer_name ?? 'N/A',
            $sale->customer_rfc ?? 'N/A',
            $sale->subtotal,
            $sale->tax,
            $sale->discount,
            $sale->total,
            $sale->payment_method,
            $sale->status,
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [1 => ['font' => ['bold' => true, 'size' => 12]]];
    }
}
