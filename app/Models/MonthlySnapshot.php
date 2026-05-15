<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MonthlySnapshot extends Model
{
    protected $fillable = ['month_key', 'snapshot_data'];
    protected $casts = ['snapshot_data' => 'array'];
}