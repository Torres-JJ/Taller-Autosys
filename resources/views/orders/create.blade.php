@extends('layouts.app')

@section('page_title', 'Abrir Orden de Trabajo')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <form action="{{ route('orders.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label fw-bold">Seleccionar Vehículo</label>
                            <select name="vehicle_id" class="form-select rounded-pill">
                                @foreach($vehicles as $vehicle)
                                    <option value="{{ $vehicle->id }}">
                                        {{ $vehicle->plate }} - {{ $vehicle->brand }} {{ $vehicle->model }} ({{ $vehicle->customer->first_name }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Descripción del Problema / Trabajo</label>
                            <textarea name="description" class="form-control" rows="4" placeholder="Ej: Cambio de aceite y revisión de frenos..."></textarea>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Fecha de Entrada</label>
                                <input type="date" name="entry_date" class="form-control rounded-pill" value="{{ date('Y-m-d') }}">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Presupuesto Estimado ($)</label>
                                <input type="number" name="total_price" class="form-control rounded-pill" placeholder="0.00">
                            </div>
                        </div>

                        <div class="d-grid mt-3">
                            <button type="submit" class="btn btn-primary rounded-pill py-2">
                                <span class="material-symbols-outlined align-middle">receipt_long</span> Generar Orden
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection