<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Muestra la lista de productos/repuestos.
     */
    public function index()
    {
        $products = Product::all();
        return view('products.index', compact('products'));
    }

    /**
     * Guarda un nuevo producto en la base de datos.
     */
    public function store(Request $request)
    {
        $request->validate([
            'code' => 'required|unique:products',
            'description' => 'required',
            'stock' => 'required|integer',
            'purchase_price' => 'required|numeric',
            'sale_price' => 'required|numeric',
        ]);

        Product::create($request->all());

        return redirect()->route('products.index')
            ->with('success', 'Producto registrado correctamente.');
    }

    /**
     * Actualiza la información (útil para cuando llega nueva mercancía).
     */
    public function update(Request $request, Product $product)
    {
        $request->validate([
            'description' => 'required',
            'stock' => 'required|integer',
            'sale_price' => 'required|numeric',
        ]);

        $product->update($request->all());

        return redirect()->route('products.index')
            ->with('success', 'Inventario actualizado.');
    }

    /**
     * Elimina un producto (si ya no se trabajará más con él).
     */
    public function destroy(Product $product)
    {
        $product->delete();
        return redirect()->route('products.index')
            ->with('success', 'Producto eliminado.');
    }
}