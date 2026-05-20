@extends('layouts.app')

@section('content')
<div class="container-fluid p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-0 text-dark">Inventario de Repuestos</h2>
            <p class="text-secondary small">Gestiona el stock y precios de tus productos</p>
        </div>
        <button class="btn btn-primary px-4 shadow-sm d-flex align-items-center" data-bs-toggle="modal" data-bs-target="#modalCreateProduct">
            <span class="material-symbols-outlined me-2">add</span> Nuevo Producto
        </button>
    </div>

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead class="bg-light text-secondary small text-uppercase">
                    <tr>
                        <th class="px-4 py-3">Código</th>
                        <th class="py-3">Descripción</th>
                        <th class="py-3 text-center">Stock</th>
                        <th class="py-3">P. Venta</th>
                        <th class="py-3 text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($products as $product)
                        <tr class="border-bottom border-light">
                            <td class="px-4 fw-bold text-primary">{{ $product->code }}</td>
                            <td class="text-dark">{{ $product->description }}</td>
                            <td class="text-center">
                                <span class="badge {{ $product->stock <= 5 ? 'bg-danger-subtle text-danger' : 'bg-success-subtle text-success' }} px-3 py-2 rounded-pill">
                                    {{ $product->stock }} unidades
                                </span>
                            </td>
                            <td class="fw-bold text-dark">${{ number_format($product->sale_price, 2) }}</td>
                            <td class="text-center">
    {{-- Botón Editar: Abre un modal o redirige --}}
    <button class="btn btn-sm btn-light border text-primary me-1 shadow-sm" 
            data-bs-toggle="modal" 
            data-bs-target="#editProduct{{ $product->id }}">
        <span class="material-symbols-outlined fs-5">edit</span>
    </button>

    {{-- Botón Borrar: Formulario de seguridad --}}
    <form action="{{ route('products.destroy', $product->id) }}" method="POST" style="display:inline;">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-sm btn-light border text-danger shadow-sm" onclick="return confirm('¿Seguro que deseas eliminar este repuesto?')">
            <span class="material-symbols-outlined fs-5">delete</span>
        </button>
    </form>
</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-5 text-secondary">
                                <span class="material-symbols-outlined fs-1 mb-2">inventory_2</span>
                                <p class="mb-0">No hay productos registrados aún.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="modalCreateProduct" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-light p-4">
                <h5 class="modal-title fw-bold text-dark">Registrar Nuevo Repuesto</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('products.store') }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label text-secondary small fw-bold">Código / SKU</label>
                            <input type="text" name="code" class="form-control border-light-subtle bg-light" placeholder="EJ: FIL-001" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-secondary small fw-bold">Stock Inicial</label>
                            <input type="number" name="stock" class="form-control border-light-subtle bg-light" value="0" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label text-secondary small fw-bold">Descripción del Repuesto</label>
                            <input type="text" name="description" class="form-control border-light-subtle bg-light" placeholder="Filtro de Aceite para Toyota..." required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-secondary small fw-bold">Precio de Compra ($)</label>
                            <input type="number" step="0.01" name="purchase_price" class="form-control border-light-subtle bg-light" placeholder="0.00" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-secondary small fw-bold">Precio de Venta ($)</label>
                            <input type="number" step="0.01" name="sale_price" class="form-control border-light-subtle bg-light" placeholder="0.00" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-light p-4">
                    <button type="button" class="btn btn-light px-4" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary px-4 shadow-sm">Guardar Producto</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
@foreach($products as $product)
<div class="modal fade" id="editProduct{{ $product->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-light p-4">
                <h5 class="modal-title fw-bold text-dark">Editar Repuesto: {{ $product->code }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('products.update', $product->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label text-secondary small fw-bold">Descripción</label>
                        <input type="text" name="description" class="form-control" value="{{ $product->description }}" required>
                    </div>
                    <div class="row">
                        <div class="col-6">
                            <label class="form-label text-secondary small fw-bold">Stock</label>
                            <input type="number" name="stock" class="form-control" value="{{ $product->stock }}" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label text-secondary small fw-bold">Precio Venta ($)</label>
                            <input type="number" step="0.01" name="sale_price" class="form-control" value="{{ $product->sale_price }}" required>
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