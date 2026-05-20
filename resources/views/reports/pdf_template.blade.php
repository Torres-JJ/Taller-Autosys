<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: 'Helvetica', sans-serif; color: #333; margin: 30px; }
        .header { border-bottom: 2px solid #4338ca; padding-bottom: 10px; margin-bottom: 20px; }
        .header h1 { color: #4338ca; margin: 0; }
        
        .summary-box { background-color: #f8fafc; padding: 15px; border-radius: 8px; border: 1px solid #e2e8f0; }
        .summary-item { display: flex; justify-content: space-between; margin-bottom: 5px; }
        
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th { background-color: #4338ca; color: white; padding: 10px; text-align: left; }
        td { border: 1px solid #e2e8f0; padding: 10px; }
        tr:nth-child(even) { background-color: #f9fafb; }
        
        .total-row { font-weight: bold; background-color: #eef2ff !important; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Reporte Administrativo</h1>
        <p>Fecha de emisión: {{ date('d/m/Y') }}</p>
    </div>

    <div class="summary-box">
        <div class="summary-item"><span>Ventas de Repuestos:</span> <b>${{ number_format($ventasMes, 2) }}</b></div>
        <div class="summary-item"><span>Ingresos por Servicios:</span> <b>${{ number_format($ingresosServicio, 2) }}</b></div>
        <hr>
        <div class="summary-item" style="color: #059669; font-size: 18px;"><span><b>Ganancia Total:</b></span> <b>${{ number_format($gananciaEstimada, 2) }}</b></div>
    </div>

    <h3>Detalle de Órdenes Realizadas</h3>
    <table>
        <thead>
            <tr>
                <th>ID Orden</th>
                <th>Fecha</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($orders as $order)
            <tr>
                <td>#{{ $order->id }}</td>
                <td>{{ $order->created_at->format('d/m/Y') }}</td>
                <td>${{ number_format($order->total_price, 2) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>