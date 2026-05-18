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
}