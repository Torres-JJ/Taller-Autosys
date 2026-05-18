@extends('layouts.app')

@section('page_title', 'Órdenes de Trabajo')

@section('content')
<div class="container-fluid p-0">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold">Órdenes de Servicio</h3>
        <a href="{{ route('orders.create') }}" class="btn btn-primary rounded-pill d-flex align-items-center">
            <span class="material-symbols-outlined me-1">add_notes</span> Nueva Orden
        </a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4">ID</th>
                            <th>Vehículo</th>
                            <th>Cliente</th>
                            <th>Estado</th>
                            <th>Total ($)</th>
                            <th class="text-end pe-4">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($orders as $order)
                        <tr>
                            <td class="ps-4 fw-bold">#{{ $order->id }}</td>
                            <td>
                                <span class="badge bg-dark text-uppercase">{{ $order->vehicle->plate }}</span>
                                <div class="small text-muted">{{ $order->vehicle->brand }} {{ $order->vehicle->model }}</div>
                            </td>
                            <td>{{ $order->vehicle->customer->first_name }} {{ $order->vehicle->customer->last_name }}</td>
                            <td>
                                @php
                                    $color = [
                                        'Pendiente' => 'bg-warning',
                                        'En Reparación' => 'bg-info',
                                        'Listo' => 'bg-success',
                                        'Entregado' => 'bg-secondary'
                                    ][$order->status] ?? 'bg-primary';
                                @endphp
                                <span class="badge {{ $color }} rounded-pill">{{ $order->status }}</span>
                            </td>
                            <td class="fw-bold text-success">${{ number_format($order->total_price, 2) }}</td>
                            <td class="text-end pe-4">
                                <a href="#" class="btn btn-sm btn-outline-primary rounded-circle"><span class="material-symbols-outlined fs-6">visibility</span></a>
                                <a href="#" class="btn btn-sm btn-outline-secondary rounded-circle ms-1"><span class="material-symbols-outlined fs-6">edit</span></a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <span class="material-symbols-outlined fs-1 text-muted">description</span>
                                <p class="text-muted mt-2">No hay órdenes de trabajo activas.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection