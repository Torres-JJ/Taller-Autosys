@extends('layouts.app')

@section('page_title', 'Venta de Repuestos')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card border-0 shadow-sm">
                
                {{-- Encabezado de la Tarjeta --}}
                <div class="card-header bg-white py-3">
                    <h5 class="fw-bold m-0 text-primary">Nueva Venta de Repuestos</h5>
                </div>

                <div class="card-body p-4">
                    
                    {{-- Mensajes de estado --}}
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @if($errors->has('items'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            {{ $errors->first('items') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <form action="{{ route('sales.store') }}" method="POST" id="sales_form">
                        @csrf

                        {{-- Selección del Cliente --}}
                        <div class="mb-4">
                            <label class="form-label fw-semibold">Cliente Propietario</label>
                            <select name="customer_id" id="customer_id" class="form-select rounded-pill" required>
                                <option value="">Seleccione un cliente...</option>
                                @foreach($customers as $customer)
                                    <option value="{{ $customer->id }}" {{ old('customer_id') == $customer->id ? 'selected' : '' }}>
                                        {{ $customer->first_name }} {{ $customer->last_name }} ({{ $customer->identity_document ?? 'S/I' }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <hr class="text-muted my-4">

                        {{-- Formulario para añadir repuestos transitorios --}}
                        <div class="bg-light p-3 rounded mb-4">
                            <h6 class="fw-bold text-secondary mb-3">Agregar Productos a la Lista</h6>
                            <div class="row g-3 align-items-end">
                                
                                <div class="col-md-4">
                                    <label class="form-label small fw-semibold">Repuesto / Producto</label>
                                    <select id="product_select" class="form-select">
                                        <option value="">Seleccione repuesto...</option>
                                        @foreach($products as $product)
                                            <option value="{{ $product->id }}" data-stock="{{ $product->stock }}" data-price="{{ $product->sale_price }}">
                                                {{ $product->description }} (Dispo: {{ $product->stock }})
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-2">
                                    <label class="form-label small fw-semibold">Precio ($)</label>
                                    <input type="text" id="price_display" class="form-control fw-bold" readonly disabled value="0.00">
                                </div>

                                <div class="col-md-3">
                                    <label class="form-label small fw-semibold">Cantidad</label>
                                    <input type="number" id="quantity_input" min="1" class="form-control" placeholder="Cant.">
                                </div>

                                <div class="col-md-3">
                                    <button type="button" id="btn_add_item" class="btn btn-secondary w-100">
                                        + Añadir a Lista
                                    </button>
                                </div>

                            </div>
                        </div>

                        {{-- Tabla de Detalles --}}
                        <div class="table-responsive mb-4">
                            <table class="table table-hover align-middle border">
                                <thead class="table-light text-secondary">
                                    <tr>
                                        <th>Repuesto / Descripción</th>
                                        <th class="text-center">Precio Unitario</th>
                                        <th class="text-center">Cantidad</th>
                                        <th class="text-center">Subtotal</th>
                                        <th class="text-center">Acción</th>
                                    </tr>
                                </thead>
                                <tbody id="vouchers_table_body">
                                    <tr id="empty_row">
                                        <td colspan="5" class="text-center text-muted py-4 font-italic">
                                            Ningún repuesto añadido a la lista todavía.
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        {{-- Fila del Total General y Acciones Finales --}}
                        <div class="d-flex flex-column flex-md-row justify-content-between align-items-center bg-light p-3 rounded">
                            <div class="fs-5 fw-bold text-dark mb-3 mb-md-0">
                                TOTAL GENERAL: <span class="text-success" id="total_general_display">$0.00</span>
                            </div>
                            <div>
                               
                                
                                <a href="{{ route('sales.index') }}" class="btn btn-light rounded-pill me-2">Cancelar</a>
                                <button type="submit" class="btn btn-primary rounded-pill px-4 py-2 shadow-sm">
                                    Procesar Venta
                                </button>
                            </div>
                        </div>

                    </form>
                </div>

            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const productSelect = document.getElementById('product_select');
    const priceDisplay = document.getElementById('price_display');
    const quantityInput = document.getElementById('quantity_input');
    const btnAddItem = document.getElementById('btn_add_item');
    const tableBody = document.getElementById('vouchers_table_body');
    const emptyRow = document.getElementById('empty_row');
    const totalGeneralDisplay = document.getElementById('total_general_display');
    
    let itemIndex = 0;
    let totalGeneral = 0;

    productSelect.addEventListener('change', function() {
        const selectedOption = this.options[this.selectedIndex];
        if(selectedOption.value) {
            priceDisplay.value = parseFloat(selectedOption.getAttribute('data-price')).toFixed(2);
        } else {
            priceDisplay.value = "0.00";
        }
    });

    btnAddItem.addEventListener('click', function() {
        const selectedOption = productSelect.options[productSelect.selectedIndex];
        const productId = selectedOption.value;
        const productName = selectedOption.text.split('(')[0].trim();
        const price = parseFloat(selectedOption.getAttribute('data-price'));
        const stockMax = parseInt(selectedOption.getAttribute('data-stock'));
        const quantity = parseInt(quantityInput.value);

        if (!productId) {
            alert('Por favor, seleccione un repuesto válido.');
            return;
        }
        if (isNaN(quantity) || quantity <= 0) {
            alert('Ingrese una cantidad válida mayor a cero.');
            return;
        }
        if (quantity > stockMax) {
            alert(`¡Inventario Insuficiente! No puedes vender más de las unidades físicas disponibles (${stockMax} u).`);
            quantityInput.value = stockMax;
            return;
        }

        const existingRow = document.querySelector(`tr[data-product-id="${productId}"]`);
        if (existingRow) {
            alert("Este repuesto ya está en la lista. Elimínalo y agrégalo con la nueva cantidad.");
            return;
        }

        if (emptyRow) emptyRow.style.display = 'none';

        const subtotal = price * quantity;
        const row = document.createElement('tr');
        row.setAttribute('data-product-id', productId);
        row.setAttribute('data-subtotal', subtotal);

        row.innerHTML = `
            <td>
                <span class="fw-semibold text-dark">${productName}</span>
                <input type="hidden" name="items[${itemIndex}][product_id]" value="${productId}">
            </td>
            <td class="text-center">$${price.toFixed(2)}</td>
            <td class="text-center">
                <span class="badge bg-primary px-2.5 py-1.5 rounded-pill">${quantity}</span>
                <input type="hidden" name="items[${itemIndex}][quantity]" value="${quantity}">
            </td>
            <td class="text-center fw-bold text-dark">$${subtotal.toFixed(2)}</td>
            <td class="text-center">
                <button type="button" class="btn btn-sm btn-outline-danger btn-remove-row">Eliminar</button>
            </td>
        `;

        tableBody.appendChild(row);

        totalGeneral += subtotal;
        totalGeneralDisplay.textContent = `$${totalGeneral.toFixed(2)}`;

        itemIndex++;
        productSelect.value = "";
        priceDisplay.value = "0.00";
        quantityInput.value = "";
    });

    tableBody.addEventListener('click', function(e) {
        if (e.target.classList.contains('btn-remove-row')) {
            const row = e.target.closest('tr');
            const subtotalRow = parseFloat(row.getAttribute('data-subtotal'));
            
            totalGeneral -= subtotalRow;
            totalGeneralDisplay.textContent = `$${totalGeneral.toFixed(2)}`;
            row.remove();

            if (tableBody.querySelectorAll('tr:not(#empty_row)').length === 0) {
                if (emptyRow) emptyRow.style.display = 'table-row';
                totalGeneral = 0;
                totalGeneralDisplay.textContent = "$0.00";
            }
        }
    });
});
</script>
@endsection