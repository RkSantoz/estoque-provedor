<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\MonthlySummary;
use App\Models\Revenue;
use App\Models\StockMovement;

class UpdateMonthlySummaries extends Command
{
    protected $signature = 'summary:update';
    protected $description = 'Atualiza os resumos mensais';

    public function handle()
    {
        $monthKey = now()->format('Y-m');

        $totalRevenue = Revenue::whereMonth('date', now()->month)->whereYear('date', now()->year)->sum('amount');
        $totalExpenses = StockMovement::where('type', 'in')->whereMonth('date', now()->month)->whereYear('date', now()->year)->sum('total_price');
        $totalSaidas = StockMovement::where('type', 'out')->whereMonth('date', now()->month)->whereYear('date', now()->year)->sum('total_price');
        $totalProfit = $totalRevenue - $totalExpenses;

        MonthlySummary::updateOrCreate(
            ['month_key' => $monthKey],
            [
                'total_revenue' => $totalRevenue,
                'total_expenses' => $totalExpenses,
                'total_profit' => $totalProfit,
                'total_saidas' => $totalSaidas,
            ]
        );

        $this->info("Resumo de {$monthKey} atualizado!");
    }
}
