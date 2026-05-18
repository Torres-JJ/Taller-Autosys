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
}