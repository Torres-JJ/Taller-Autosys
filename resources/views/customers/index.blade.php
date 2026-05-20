@extends('layouts.app')

@section('page_title', 'Listado de Clientes')

@section('content')
<div class="container-fluid p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold text-dark">Gestión de Clientes</h3>
            <p class="text-secondary small">Directorio de clientes registrados</p>
        </div>
        <a href="{{ route('customers.create') }}" class="btn btn-primary rounded-pill d-flex align-items-center px-4 shadow-sm">
            <span class="material-symbols-outlined me-2">add</span> Nuevo Cliente
        </a>
    </div>

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light text-secondary small text-uppercase">
                    <tr>
                        <th class="ps-4 py-3">Cédula</th>
                        <th class="py-3">Nombre Completo</th>
                        <th class="py-3">Teléfono</th>
                        <th class="text-center py-3">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($customers as $customer)
                    <tr>
                        <td class="ps-4 fw-bold text-primary">{{ $customer->identity_document }}</td>
                        <td class="text-dark">{{ $customer->first_name }} {{ $customer->last_name }}</td>
                        <td>{{ $customer->phone }}</td>
                        <td class="text-center">
                            {{-- Botón Editar --}}
                            <button class="btn btn-sm btn-light border text-primary me-1 shadow-sm" data-bs-toggle="modal" data-bs-target="#editCustomer{{ $customer->id }}">
                                <span class="material-symbols-outlined fs-5">edit</span>
                            </button>
                            
                            {{-- Botón Borrar --}}
                            <form action="{{ route('customers.destroy', $customer->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-light border text-danger shadow-sm" onclick="return confirm('¿Seguro que deseas eliminar a este cliente?')">
                                    <span class="material-symbols-outlined fs-5">delete</span>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Modales de Edición --}}
@foreach($customers as $customer)
<div class="modal fade" id="editCustomer{{ $customer->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-light p-4">
                <h5 class="modal-title fw-bold">Editar Cliente: {{ $customer->first_name }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('customers.update', $customer->id) }}" method="POST">
                @csrf @method('PUT')
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="small fw-bold text-secondary">Cédula</label>
                            <input type="text" name="identity_document" class="form-control" value="{{ $customer->identity_document }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="small fw-bold text-secondary">Teléfono</label>
                            <input type="text" name="phone" class="form-control" value="{{ $customer->phone }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="small fw-bold text-secondary">Nombre</label>
                            <input type="text" name="first_name" class="form-control" value="{{ $customer->first_name }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="small fw-bold text-secondary">Apellido</label>
                            <input type="text" name="last_name" class="form-control" value="{{ $customer->last_name }}" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-light p-4">
                    <button type="button" class="btn btn-light px-4" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary px-4">Guardar Cambios</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endforeach
@endsection