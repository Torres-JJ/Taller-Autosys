<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SaleDetail extends Model
{
    use HasFactory;

    protected $fillable = ['sale_id', 'product_id', 'quantity', 'price'];

    // El detalle pertenece a una venta madre
    public function sale()
    {
        return $this->belongsTo(Sale::class);
    }

    // El detalle está amarrado a un producto/repuesto
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}