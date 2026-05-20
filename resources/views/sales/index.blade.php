@extends('layouts.app')

@section('page_title', 'Historial de Ventas')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card border-0 shadow-sm">
                
                {{-- Encabezado de la Tarjeta --}}
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold m-0 text-primary">Inventario de Ventas Registradas</h5>
                    <a href="{{ route('sales.create') }}" class="btn btn-primary rounded-pill btn-sm px-3 shadow-sm">
                        + Nueva Venta
                    </a>
                </div>

                <div class="card-body p-4">
                    
                    {{-- Alertas de éxito --}}
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    {{-- Tabla de Registros Históricos --}}
                    <div class="table-responsive">
                        <table class="table table-hover align-middle border">
                            <thead class="table-light text-secondary">
                                <tr>
                                    <th style="width: 15%">ID Venta</th>
                                    <th style="width: 45%">Cliente / Comprador</th>
                                    <th style="width: 20%" class="text-center">Fecha y Hora</th>
                                    <th style="width: 20%" class="text-center">Total Facturado</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($sales as $sale)
                                    <tr>
                                        <td>
                                            <span class="fw-bold text-secondary">#{{ $sale->id }}</span>
                                        </td>
                                        <td>
                                            @if($sale->customer)
                                                <span class="fw-semibold text-dark">
                                                    {{ $sale->customer->first_name }} {{ $sale->customer->last_name }}
                                                </span>
                                                <small class="text-muted d-block">C.I: {{ $sale->customer->identity_document ?? 'S/I' }}</small>
                                            @else
                                                <span class="text-muted italic">Cliente no registrado</span>
                                            @endif
                                        </td>
                                        <td class="text-center text-muted small">
                                            {{ $sale->created_at->format('d/m/Y h:i A') }}
                                        </td>
                                        <td class="text-center fw-bold text-success">
                                            ${{ number_format($sale->total, 2) }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center text-muted py-4 font-italic">
                                            No se ha procesado ninguna venta de repuestos en el sistema todavía.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection