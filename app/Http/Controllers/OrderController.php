<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Vehicle; // Importante para el formulario
use Illuminate\Http\Request;

class OrderController extends Controller
{
    // Esta función muestra la lista de órdenes
 public function index()
{
    $orders = \App\Models\Order::with('vehicle.customer')->latest()->get();
    // Verifica que esta ruta coincida con tu carpeta resources/views/orders
    return view('orders.index', compact('orders')); 
}

    // ESTA ES LA QUE TE FALTA: Muestra el formulario de nueva orden
    public function create()
    {
        $vehicles = Vehicle::with('customer')->get();
        return view('orders.create', compact('vehicles'));
    }

    // Esta función guarda la orden en la base de datos
  public function store(Request $request)
{
    $data = $request->validate([
        'vehicle_id' => 'required',
        'description' => 'required',
        'entry_date' => 'required|date',
        'total_price' => 'nullable|numeric',
    ]);

    // Asignamos automáticamente el ID del usuario conectado (Mecánico)
    $data['user_id'] = auth()->id(); 
    $data['status'] = 'Pendiente';

    Order::create($data);

    return redirect()->route('home')->with('success', '¡Orden abierta con éxito!');
}
}