<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    // Los campos que se pueden llenar masivamente (buena práctica en Laravel)
    protected $fillable = [
        'identity_document', 
        'first_name', 
        'last_name', 
        'phone', 
        'email', 
        'address'
    ];

    // ¡Aquí adentro va la relación!
    // Un cliente tiene muchos vehículos
    public function vehicles()
    {
        return $this->hasMany(Vehicle::class);
    }
}