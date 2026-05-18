@extends('layouts.app')

@section('page_title', 'Listado de Vehículos')

@section('content')
<div class="container-fluid p-0">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold">Gestión de Vehículos</h3>
        <a href="{{ route('vehicles.create') }}" class="btn btn-primary rounded-pill d-flex align-items-center">
            <span class="material-symbols-outlined me-1">add_circle</span> Registrar Vehículo
        </a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4">Placa</th>
                            <th>Vehículo</th>
                            <th>Dueño</th>
                            <th>Color</th>
                            <th class="text-end pe-4">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($vehicles as $vehicle)
                        <tr>
                            <td class="ps-4"><span class="badge bg-dark text-uppercase p-2">{{ $vehicle->plate }}</span></td>
                            <td>
                                <div class="fw-bold">{{ $vehicle->brand }} {{ $vehicle->model }}</div>
                                <small class="text-muted">Año: {{ $vehicle->year }}</small>
                            </td>
                            <td>{{ $vehicle->customer->first_name }} {{ $vehicle->customer->last_name }}</td>
                            <td>{{ $vehicle->color }}</td>
                            <td class="text-end pe-4">
                                <button class="btn btn-sm btn-outline-secondary rounded-circle"><span class="material-symbols-outlined fs-6">edit</span></button>
                                <button class="btn btn-sm btn-outline-danger rounded-circle ms-1"><span class="material-symbols-outlined fs-6">delete</span></button>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-5">
                                <span class="material-symbols-outlined fs-1 text-muted">minor_crash</span>
                                <p class="text-muted mt-2">No hay vehículos registrados todavía.</p>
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