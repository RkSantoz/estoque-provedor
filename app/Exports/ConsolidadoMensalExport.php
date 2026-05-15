<?php

namespace App\Exports;

use App\Models\MonthlySummary;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class ConsolidadoMensalExport implements FromCollection, WithHeadings, WithMapping
{
    protected $ano;

    public function __construct($ano)
    {
        $this->ano = $ano;
    }

    public function collection()
    {
        return MonthlySummary::where('year', $this->ano)->orderBy('month')->get();
    }

    public function headings(): array
    {
        return ['Mês/Ano', 'Receitas (R$)', 'Gastos (R$)', 'Lucro (R$)', 'Margem (%)'];
    }

    public function map($summary): array
    {
        return [
            $summary->month . '/' . $summary->year,
            number_format($summary->total_revenue, 2, ',', '.'),
            number_format($summary->total_expense, 2, ',', '.'),
            number_format($summary->total_profit, 2, ',', '.'),
            number_format($summary->profit_margin, 2) . '%',
        ];
    }
}