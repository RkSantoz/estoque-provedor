<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MonthlySummary extends Model
{
    protected $fillable = ['month_key', 'total_revenue', 'total_expenses', 'total_profit', 'total_saidas'];
}