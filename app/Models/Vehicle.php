<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vehicle extends Model
{
    protected $fillable = ['customer_id', 'plate', 'brand', 'model', 'year', 'color'];

    /**
     * Obtener el cliente dueño del vehículo.
     */
    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    /**
     * Obtener todas las órdenes de trabajo de este vehículo.
     */
    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}