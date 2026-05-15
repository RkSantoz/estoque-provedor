<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductSerial extends Model
{
    protected $fillable = [
        'product_id', 'serial_number', 'status',
        'stock_movement_in_id', 'stock_movement_out_id'
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}