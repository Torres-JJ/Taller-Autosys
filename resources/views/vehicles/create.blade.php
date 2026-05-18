@extends('layouts.app')

@section('page_title', 'Nuevo Vehículo')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h5 class="fw-bold m-0 text-primary">Registrar Vehículo</h5>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('vehicles.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Propietario</label>
                            <select name="customer_id" class="form-select rounded-pill" required>
                                <option value="">Seleccione un cliente...</option>
                                @foreach($customers as $customer)
                                    <option value="{{ $customer->id }}">{{ $customer->first_name }} {{ $customer->last_name }} ({{ $customer->identity_document }})</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Placa</label>
                                <input type="text" name="plate" class="form-control rounded-pill text-uppercase" placeholder="ABC-123" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Color</label>
                                <input type="text" name="color" class="form-control rounded-pill" placeholder="Ej. Blanco" required>
                            </div>
                        </div>

                        <div class="row mb-4">
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Marca</label>
                                <input type="text" name="brand" class="form-control rounded-pill" placeholder="Ford" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Modelo</label>
                                <input type="text" name="model" class="form-control rounded-pill" placeholder="Ecosport" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Año</label>
                                <input type="number" name="year" class="form-control rounded-pill" value="2007" required>
                            </div>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary rounded-pill py-2 shadow-sm">
                                <span class="material-symbols-outlined align-middle me-1">save</span> Guardar Vehículo
                            </button>
                            <a href="{{ route('vehicles.index') }}" class="btn btn-light rounded-pill">Cancelar</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection