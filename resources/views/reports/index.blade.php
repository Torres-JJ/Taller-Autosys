@extends('layouts.app')

@section('content')
<div class="container-fluid p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold text-dark mb-0">Reportes Administrativos</h2>
            <p class="text-secondary small">Análisis de rendimiento mensual</p>
        </div>
        <a href="{{ route('reports.pdf') }}" class="btn btn-danger px-4 shadow-sm d-flex align-items-center rounded-pill">
            <span class="material-symbols-outlined me-2">picture_as_pdf</span> Descargar PDF
        </a>
    </div>

    {{-- Tarjetas Informativas --}}
    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 p-3 border-start border-primary border-4">
                <p class="text-secondary small fw-bold mb-1">VENTAS MES</p>
                <h3 class="fw-bold text-dark">${{ number_format($ventasMes, 2) }}</h3>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 p-3 border-start border-info border-4">
                <p class="text-secondary small fw-bold mb-1">INGRESOS SERVICIO</p>
                <h3 class="fw-bold text-info">${{ number_format($ingresosServicio, 2) }}</h3>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 p-3 border-start border-warning border-4">
                <p class="text-secondary small fw-bold mb-1">INVERSIÓN</p>
                <h3 class="fw-bold text-dark">${{ number_format($comprasMes, 2) }}</h3>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 p-3 border-start border-success border-4">
                <p class="text-secondary small fw-bold mb-1">GANANCIA TOTAL</p>
                <h3 class="fw-bold text-success">${{ number_format($gananciaEstimada, 2) }}</h3>
            </div>
        </div>
    </div>

    {{-- Gráfica de Barras --}}
    <div class="card border-0 shadow-sm rounded-4 p-4">
        <h5 class="fw-bold text-dark mb-4">Comparativa de Flujo de Caja</h5>
        <canvas id="myChart" height="80"></canvas>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('myChart');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['Ventas', 'Servicios', 'Compras', 'Ganancias'],
            datasets: [{
                label: 'Resultados ($)',
                data: [{{ $ventasMes }}, {{ $ingresosServicio }}, {{ $comprasMes }}, {{ $gananciaEstimada }}],
                backgroundColor: ['#4338ca', '#06b6d4', '#f59e0b', '#10b981'],
                borderRadius: 8
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { display: false } }
        }
    });
</script>
@endsection