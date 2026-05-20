<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index()
    {
        $customers = Customer::all();
        return view('customers.index', compact('customers'));
    }

    public function create()
    {
        return view('customers.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'identity_document' => 'required|unique:customers',
            'first_name' => 'required',
            'last_name' => 'required',
            'phone' => 'required',
            'email' => 'nullable|email',
            'address' => 'nullable'
        ]);

        Customer::create($data);

        return redirect()->route('customers.index')->with('success', '¡Cliente registrado con éxito!');
    }
    /**
     * Actualiza la información del cliente.
     */
    public function update(Request $request, Customer $customer)
    {
        $data = $request->validate([
            'identity_document' => 'required|unique:customers,identity_document,' . $customer->id,
            'first_name' => 'required',
            'last_name' => 'required',
            'phone' => 'required',
            'email' => 'nullable|email',
            'address' => 'nullable'
        ]);

        $customer->update($data);

        return redirect()->route('customers.index')->with('success', '¡Información actualizada correctamente!');
    }

    /**
     * Elimina a un cliente del sistema.
     */
    public function destroy(Customer $customer)
    {
        $customer->delete();

        return redirect()->route('customers.index')->with('success', 'Cliente eliminado con éxito.');
    }
}