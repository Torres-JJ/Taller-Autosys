@extends('layouts.app')

@section('page_title', 'Listado de Clientes')

@section('content')
<div class="container-fluid p-0">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold">Gestión de Clientes</h3>
        <a href="{{ route('customers.create') }}" class="btn btn-primary rounded-pill d-flex align-items-center">
            <span class="material-symbols-outlined me-1">add</span> Nuevo Cliente
        </a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4">Cédula</th>
                            <th>Nombre Completo</th>
                            <th>Teléfono</th>
                            <th class="text-end pe-4">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($customers as $customer)
                        <tr>
                            <td class="ps-4 fw-semibold">{{ $customer->identity_document }}</td>
                            <td>{{ $customer->first_name }} {{ $customer->last_name }}</td>
                            <td>{{ $customer->phone }}</td>
                            <td class="text-end pe-4">
                                <button class="btn btn-sm btn-outline-secondary rounded-circle">
                                    <span class="material-symbols-outlined fs-6">edit</span>
                                </button>
                                <button class="btn btn-sm btn-outline-danger rounded-circle ms-1">
                                    <span class="material-symbols-outlined fs-6">delete</span>
                                </button>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection