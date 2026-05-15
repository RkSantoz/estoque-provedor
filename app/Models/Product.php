<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'name', 'unit', 'min_stock', 'ideal_stock', 'enable_serial', 'cost_average', 'current_stock'
    ];

    public function movements()
    {
        return $this->hasMany(StockMovement::class);
    }

    public function serials()
    {
        return $this->hasMany(ProductSerial::class);
    }

    public function scopeLowStock($query)
    {
        return $query->whereRaw('current_stock <= min_stock');
    }

    public function getStockStatusAttribute()
    {
        if ($this->current_stock <= 0) return 'critical';
        if ($this->current_stock <= $this->min_stock) return 'low';
        if ($this->current_stock <= $this->ideal_stock) return 'medium';
        return 'high';
    }

    public function getStockStatusLabelAttribute()
    {
        return match($this->stock_status) {
            'critical' => 'Crítico',
            'low' => 'Baixo',
            'medium' => 'Médio',
            'high' => 'Alto',
        };
    }
}