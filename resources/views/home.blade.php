@extends('layouts.app')

@section('page_title', 'Dashboard')

@section('content')
<div class="row g-4">
    <div class="col-md-3">
        <div class="card border-0 shadow-sm p-3">
            <div class="d-flex align-items-center">
                <span class="material-symbols-outlined text-primary fs-1">group</span>
                <div class="ms-3">
                    <div class="text-muted small">Total Clientes</div>
                    <div class="h4 fw-bold mb-0">{{ $totalClientes }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card border-0 shadow-sm p-3">
            <div class="d-flex align-items-center">
                <span class="material-symbols-outlined text-success fs-1">directions_car</span>
                <div class="ms-3">
                    <div class="text-muted small">Vehículos</div>
                    <div class="h4 fw-bold mb-0">{{ $totalVehiculos }}</div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm mt-4">
    <div class="card-body">
        <h5 class="fw-bold mb-3">Últimas Órdenes</h5>
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>Vehículo</th>
                    <th>Estado</th>
                    <th>Precio</th>
                </tr>
            </thead>
            <tbody>
                @foreach($ultimasOrders as $order)
                <tr>
                    <td>{{ $order->vehicle->plate }}</td>
                    <td><span class="badge bg-warning">{{ $order->status }}</span></td>
                    <td>${{ $order->total_price }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection