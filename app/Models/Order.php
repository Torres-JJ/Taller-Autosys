<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'vehicle_id', 
        'user_id', 
        'description', 
        'diagnostic', 
        'entry_date', 
        'status', 
        'total_price'
    ];

    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class);
    }

    
    public function customer()
    {
        return $this->hasOneThrough(
            Customer::class, 
            Vehicle::class, 
            'id',       // ID del Vehicle (llave foránea en la tabla de vehículos)
            'id',       // ID del Customer
            'vehicle_id', // llave foránea en la tabla orders
            'customer_id' // llave foránea en la tabla vehicles
        );
    }
}