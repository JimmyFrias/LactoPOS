<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Reporte de Ventas</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 11px; }
        h2 { text-align: center; color: #2c3e50; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #ddd; padding: 6px; text-align: left; }
        th { background-color: #2c3e50; color: white; }
        .text-right { text-align: right; }
        .total-row { background-color: #f0f0f0; font-weight: bold; }
    </style>
</head>
<body>
    <h2>LactoPOS - Reporte de Ventas</h2>
    <p>Periodo: {{ $dateFrom }} al {{ $dateTo }} | Total: ${{ number_format($totalAmount, 2) }}</p>
    <table>
        <thead>
            <tr>
                <th>Folio</th>
                <th>Fecha</th>
                <th>Vendedor</th>
                <th>Cliente</th>
                <th>Subtotal</th>
                <th>IVA</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($sales as $sale)
            <tr>
                <td>{{ $sale->folio }}</td>
                <td>{{ $sale->created_at->format('d/m/Y H:i') }}</td>
                <td>{{ $sale->user->name }}</td>
                <td>{{ $sale->customer_name ?? 'Publico' }}</td>
                <td class="text-right">${{ number_format($sale->subtotal, 2) }}</td>
                <td class="text-right">${{ number_format($sale->tax, 2) }}</td>
                <td class="text-right">${{ number_format($sale->total, 2) }}</td>
            </tr>
            @endforeach
            <tr class="total-row">
                <td colspan="4">TOTAL</td>
                <td class="text-right">${{ number_format($sales->sum('subtotal'), 2) }}</td>
                <td class="text-right">${{ number_format($sales->sum('tax'), 2) }}</td>
                <td class="text-right">${{ number_format($totalAmount, 2) }}</td>
            </tr>
        </tbody>
    </table>
</body>
</html>
