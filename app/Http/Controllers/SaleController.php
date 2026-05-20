<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Sale;
use App\Models\Customer;
use App\Models\Product;
use Illuminate\Support\Facades\DB;

class SaleController extends Controller
{
    /**
     * Muestra el inventario / historial de ventas realizadas.
     */
    public function index()
    {
        // Traemos las ventas con sus clientes ordenadas desde la más reciente
        $sales = Sale::with('customer')->orderBy('created_at', 'desc')->get();
        
        return view('sales.index', compact('sales'));
    }

    /**
     * Muestra el formulario para crear una nueva venta.
     */
    public function create()
    {
        // Buscamos clientes ordenando por su primer nombre
        $customers = Customer::orderBy('first_name')->get();
        
        // Filtramos solo productos con stock para la venta
        $products = Product::where('stock', '>', 0)->orderBy('description')->get();

        return view('sales.create', compact('customers', 'products'));
    }

    /**
     * Almacena una nueva venta en la base de datos.
     */
    public function store(Request $request)
    {
        $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
        ]);

        try {
            DB::beginTransaction();

            $total = 0;
            $saleItems = [];

            foreach ($request->items as $item) {
                $product = Product::findOrFail($item['product_id']);

                if ($product->stock < $item['quantity']) {
                    return redirect()->back()->withErrors(['items' => "Stock insuficiente para el producto: {$product->description}"]);
                }

                $subtotal = $product->sale_price * $item['quantity'];
                $total += $subtotal;

                $saleItems[] = [
                    'product_id' => $product->id,
                    'quantity' => $item['quantity'],
                    'price' => $product->sale_price,
                ];

                // Reducir stock del inventario
                $product->decrement('stock', $item['quantity']);
            }

            // Crear la venta principal
            $sale = Sale::create([
                'customer_id' => $request->customer_id,
                'total' => $total,
            ]);

            // Asociar los detalles del producto (asumiendo relación de muchos a muchos o tabla pivote)
            foreach ($saleItems as $sItem) {
                $sale->products()->attach($sItem['product_id'], [
                    'quantity' => $sItem['quantity'],
                    'price' => $sItem['price']
                ]);
            }

            DB::commit();

            return redirect()->route('sales.index')->with('success', '¡La venta de repuestos se procesó y el inventario fue actualizado con éxito!');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withErrors(['items' => 'Ocurrió un error interno al procesar la venta: ' . $e->getMessage()]);
        }
    }
}