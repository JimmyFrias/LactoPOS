<?php

namespace App\Exports;

use App\Models\Product;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class InventoryExport implements FromCollection, WithHeadings, WithMapping, WithStyles
{
    public function collection()
    {
        return Product::with('category')->where('is_active', true)->get();
    }

    public function headings(): array
    {
        return ['Categoria', 'Producto', 'Codigo de Barras', 'Precio', 'Costo', 'Piezas por Caja', 'Stock Cajas', 'Stock Piezas', 'Stock Total', 'Valor Total', 'Stock Bajo'];
    }

    public function map($product): array
    {
        return [
            $product->category->name,
            $product->name,
            $product->barcode ?? 'N/A',
            $product->price,
            $product->cost,
            $product->pieces_per_box,
            $product->stock_boxes,
            $product->stock_pieces,
            $product->getTotalStock(),
            $product->getTotalStock() * $product->price,
            $product->isLowStock() ? 'SI' : 'NO',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [1 => ['font' => ['bold' => true, 'size' => 12]]];
    }
}
