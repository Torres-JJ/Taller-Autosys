<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Sale;
use App\Models\Order; // Asegúrate de importar tu modelo Order
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf; // Esta es la importación estándar para DomPDF

class ReportController extends Controller
{
    public function index()
    {
        $startOfMonth = Carbon::now()->startOfMonth();
        $endOfMonth = Carbon::now()->endOfMonth();

        $ventasMes = Sale::whereBetween('created_at', [$startOfMonth, $endOfMonth])->sum('total');
        $ingresosServicio = Order::whereBetween('created_at', [$startOfMonth, $endOfMonth])->sum('total_price');
        $comprasMes = 0.00;
        $gananciaEstimada = ($ventasMes + $ingresosServicio) - $comprasMes;

        return view('reports.index', compact('ventasMes', 'ingresosServicio', 'comprasMes', 'gananciaEstimada'));
    }

    public function generatePDF()
    {
        $startOfMonth = Carbon::now()->startOfMonth();
        $endOfMonth = Carbon::now()->endOfMonth();

        $ventasMes = Sale::whereBetween('created_at', [$startOfMonth, $endOfMonth])->sum('total');
        $ingresosServicio = Order::whereBetween('created_at', [$startOfMonth, $endOfMonth])->sum('total_price');
        $comprasMes = 0.00;
        $gananciaEstimada = ($ventasMes + $ingresosServicio) - $comprasMes;

        $sales = Sale::with('customer')->whereBetween('created_at', [$startOfMonth, $endOfMonth])->get();
        $orders = Order::with('customer')->whereBetween('created_at', [$startOfMonth, $endOfMonth])->get();

        $pdf = Pdf::loadView('reports.pdf_template', compact('ventasMes', 'ingresosServicio', 'comprasMes', 'gananciaEstimada', 'sales', 'orders'));
        
        return $pdf->download('Reporte_Administrativo_' . Carbon::now()->format('m_Y') . '.pdf');
    }
}