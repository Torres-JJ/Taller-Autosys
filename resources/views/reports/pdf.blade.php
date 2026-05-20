<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: sans-serif; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        .total { font-weight: bold; font-size: 18px; color: #333; }
    </style>
</head>
<body>
    <h1>Reporte Mensual - {{ Carbon\Carbon::now()->format('F Y') }}</h1>
    
    <div class="total">
        <p>Ventas de Repuestos: ${{ number_format($ventasMes, 2) }}</p>
        <p>Ingresos por Servicios: ${{ number_format($ingresosServicio, 2) }}</p>
        <p>Ganancia Estimada: ${{ number_format($gananciaEstimada, 2) }}</p>
    </div>

    <h3>Detalle de Ventas</h3>
    <table>
        <tr><th>Fecha</th><th>Cliente</th><th>Total</th></tr>
        @foreach($sales as $s)
        <tr>
            <td>{{ $s->created_at->format('d/m/Y') }}</td>
            <td>{{ $s->customer->first_name }}</td>
            <td>${{ number_format($s->total, 2) }}</td>
        </tr>
        @endforeach
    </table>
</body>
</html>