<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EquipmentHold extends Model
{
    protected $fillable = [
        'customer_name',
        'equipment_type',
        'serial_number',
        'address',
        'status',
        'registered_date',
        'returned_date',
        'notes'
    ];

    protected $casts = [
        'registered_date' => 'date',
        'returned_date' => 'date',
    ];
}