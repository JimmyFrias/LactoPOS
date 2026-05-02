<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ticket {{ $sale->folio }}</title>
    <style>
        body { font-family: 'Courier New', monospace; width: 80mm; margin: 0 auto; font-size: 12px; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .bold { font-weight: bold; }
        .line { border-top: 1px dashed #000; margin: 5px 0; }
        .items td { padding: 2px 0; }
        @media print { body { width: 100%; } }
    </style>
</head>
<body onload="window.print()">
    <div class="text-center">
        <h3>LactoPOS</h3>
        <p>Sistema de Gestion de Ventas<br>
        {{ now()->format('d/m/Y H:i:s') }}</p>
    </div>
    <div class="line"></div>
    <p><strong>Folio:</strong> {{ $sale->folio }}<br>
    <strong>Cajero:</strong> {{ $sale->user->name }}<br>
    <strong>Cliente:</strong> {{ $sale->customer_name ?? 'Publico General' }}</p>
    <div class="line"></div>
    <table class="items" width="100%">
        <tr><td><strong>Cant</strong></td><td><strong>Concepto</strong></td><td class="text-right"><strong>Total</strong></td></tr>
        @foreach($sale->details as $detail)
        <tr>
            <td>{{ $detail->quantity }} {{ $detail->quantity_type === 'box' ? 'CAJ' : 'PZA' }}</td>
            <td>{{ $detail->product->name }}</td>
            <td class="text-right">${{ number_format($detail->total, 2) }}</td>
        </tr>
        @endforeach
    </table>
    <div class="line"></div>
    <table width="100%">
        <tr><td>Subtotal:</td><td class="text-right">${{ number_format($sale->subtotal, 2) }}</td></tr>
        <tr><td>IVA (16%):</td><td class="text-right">${{ number_format($sale->tax, 2) }}</td></tr>
        <tr class="bold"><td style="font-size:14px;">TOTAL:</td><td class="text-right" style="font-size:14px;">${{ number_format($sale->total, 2) }}</td></tr>
        <tr><td>Recibido:</td><td class="text-right">${{ number_format($sale->amount_paid, 2) }}</td></tr>
        <tr><td>Cambio:</td><td class="text-right">${{ number_format($sale->change_amount, 2) }}</td></tr>
    </table>
    <div class="line"></div>
    <p class="text-center">¡Gracias por su compra!<br>
    {{ config('app.name') }}</p>
</body>
</html>
