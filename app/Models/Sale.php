<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sale extends Model
{
    use HasFactory;

    protected $fillable = ['customer_id', 'total'];

    // ✅ CORREGIDO: Se usa $this para las relaciones de Eloquent
    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    // Una venta tiene muchos detalles (repuestos)
    public function details()
    {
        return $this->hasMany(SaleDetail::class);
    }
}