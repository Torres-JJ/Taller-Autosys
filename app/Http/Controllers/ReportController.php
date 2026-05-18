<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    /**
     * Muestra el dashboard de reportes con gráficos.
     */
    public function index()
    {
        // Totales del mes actual para las tarjetas
     $ventasMes = Order::whereMonth('created_at', now()->month)
                  ->whereYear('created_at', now()->year)
                  ->sum('total_price'); // <--- Nombre corregido
        // Calculamos la inversión basada en el stock actual y su precio de compra
        $comprasMes = Product::sum(DB::raw('purchase_price * stock')); 
        
        // Ganancia Neta estimada
        $ganancia = $ventasMes - $comprasMes;

        // Datos para un gráfico de barras (Últimos 6 meses)
        // Esto le da el toque "pro" que buscas para ver la tendencia
        $dataGrafico = Order::select(
    DB::raw('SUM(total_price) as total'), // <--- Suma total_price
    DB::raw("DATE_FORMAT(created_at, '%M') as mes")
)
->groupBy('mes')
->get();
        

        return view('reports.index', compact('ventasMes', 'comprasMes', 'ganancia', 'dataGrafico'));
    }

    /**
     * Genera el reporte profesional en PDF.
     */
   public function generatePDF()
{
    // 1. Sumamos las ventas usando el nombre real de la columna
    $ventasMes = Order::whereMonth('created_at', now()->month)->sum('total_price');

    // 2. Calculamos inversión
    $comprasMes = Product::sum(DB::raw('purchase_price * stock'));
    $ganancia = $ventasMes - $comprasMes;
    
    // 3. Obtenemos alertas (esto ya no fallará tras la migración del paso 1)
   // Cambia la línea 54 por esta:
$stockBajo = Product::where('stock', '<=', 5)->get();

    $data = [
        'titulo' => 'REPORTE ADMINISTRATIVO - AUTOSYS',
        'fecha' => now()->format('d/m/Y H:i'),
        'ventas' => $ventasMes,
        'compras' => $comprasMes,
        'ganancia' => $ganancia,
        'stockBajo' => $stockBajo
    ];

    return Pdf::loadView('reports.pdf', $data)->download('Reporte_Mensual.pdf');
}
}