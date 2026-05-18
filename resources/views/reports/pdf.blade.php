<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte Mensual AutoSys</title>
    <style>
        body { font-family: 'Helvetica', sans-serif; color: #333; margin: 20px; }
        .header { text-align: center; border-bottom: 2px solid #4338ca; padding-bottom: 10px; margin-bottom: 30px; }
        .header h1 { color: #4338ca; margin: 0; text-transform: uppercase; font-size: 24px; }
        .header p { margin: 5px 0; color: #666; }
        
        .summary-box { width: 100%; margin-bottom: 30px; border-collapse: collapse; }
        .summary-box td { padding: 20px; border: 1px solid #eee; text-align: center; }
        .label { font-size: 12px; font-weight: bold; color: #666; display: block; margin-bottom: 5px; }
        .value { font-size: 18px; font-weight: bold; color: #333; }
        .gain { color: #10b981; }

        .section-title { background: #f8fafc; padding: 10px; font-size: 14px; font-weight: bold; border-left: 4px solid #4338ca; margin-bottom: 15px; }
        
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th { background: #4338ca; color: white; text-align: left; padding: 10px; font-size: 12px; }
        td { padding: 10px; border-bottom: 1px solid #eee; font-size: 12px; }
        .badge-danger { color: #dc3545; font-weight: bold; }
        
        .footer { position: fixed; bottom: 0; width: 100%; text-align: center; font-size: 10px; color: #999; }
    </style>
</head>
<body>
    <div class="header">
        <h1>{{ $titulo }}</h1>
        <p>Taller Johan - Gestión Administrativa</p>
        <p>Fecha de emisión: {{ $fecha }}</p>
    </div>

    <table class="summary-box">
        <tr>
            <td>
                <span class="label">TOTAL VENTAS</span>
                <span class="value">${{ number_format($ventas, 2) }}</span>
            </td>
            <td>
                <span class="label">INVERSIÓN STOCK</span>
                <span class="value">${{ number_format($compras, 2) }}</span>
            </td>
            <td>
                <span class="label">BALANCE NETO</span>
                <span class="value gain">${{ number_format($ganancia, 2) }}</span>
            </td>
        </tr>
    </table>

    <div class="section-title">ALERTAS DE INVENTARIO (STOCK BAJO)</div>
    <table>
        <thead>
            <tr>
                <th>CÓDIGO</th>
                <th>DESCRIPCIÓN</th>
                <th>STOCK ACTUAL</th>
                <th>ESTADO</th>
            </tr>
        </thead>
        <tbody>
            @foreach($stockBajo as $item)
            <tr>
                <td>{{ $item->code }}</td>
                <td>{{ $item->description }}</td>
                <td>{{ $item->stock }}</td>
                <td class="badge-danger">REPONER</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        AutoSys - Sistema de Control Mecánico © {{ date('Y') }}
    </div>
</body>
</html>