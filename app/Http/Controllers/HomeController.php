<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Customer;
use App\Models\Vehicle;
 use App\Models\Order;
class HomeController extends Controller
{
    public function index()
{
    $totalClientes = \App\Models\Customer::count();
    $totalVehiculos = \App\Models\Vehicle::count();
    
    // Órdenes reales según su estado
    $enTaller = \App\Models\Order::where('status', 'En Reparación')->count();
    $pendientes = \App\Models\Order::where('status', 'Pendiente')->count();

    // Las últimas 5 órdenes para la tabla del inicio
    $ultimasOrders = \App\Models\Order::with('vehicle.customer')->latest()->take(5)->get();

    return view('home', compact('totalClientes', 'totalVehiculos', 'enTaller', 'pendientes', 'ultimasOrders'));
}   
}