@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">Registrar Cliente</div>
                <div class="card-body">
                    <form action="{{ route('customers.store') }}" method="POST">
                        @csrf
                        <div class="row mb-3">
                            <div class="col"><label>Cédula</label><input type="text" name="identity_document" class="form-control" required></div>
                            <div class="col"><label>Teléfono</label><input type="text" name="phone" class="form-control" required></div>
                        </div>
                        <div class="row mb-3">
                            <div class="col"><label>Nombre</label><input type="text" name="first_name" class="form-control" required></div>
                            <div class="col"><label>Apellido</label><input type="text" name="last_name" class="form-control" required></div>
                        </div>
                        <div class="mb-3"><label>Email</label><input type="email" name="email" class="form-control"></div>
                        <div class="mb-3"><label>Dirección</label><textarea name="address" class="form-control"></textarea></div>
                        <button type="submit" class="btn btn-success w-100">Guardar Cliente</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection