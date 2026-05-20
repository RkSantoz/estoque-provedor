<?php

namespace App\Exports;

use App\Models\Expense;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class DespesasMesExport implements FromCollection, WithHeadings, WithMapping
{
    protected $dataInicial;
    protected $dataFinal;

    public function __construct($dataInicial, $dataFinal)
    {
        $this->dataInicial = $dataInicial;
        $this->dataFinal = $dataFinal;
    }

    public function collection()
    {
        return Expense::with('user')
            ->whereBetween('date', [$this->dataInicial, $this->dataFinal])
            ->orderBy('date', 'desc')
            ->get();
    }

    public function headings(): array
    {
        return [
            'Data',
            'Descrição',
            'Categoria',
            'Valor',
            'Usuário',
            'Observações',
        ];
    }

    public function map($despesa): array
    {
        return [
            $despesa->date->format('d/m/Y'),
            $despesa->description,
            $despesa->category ?? '-',
            number_format($despesa->amount, 2, ',', '.'),
            $despesa->user->name ?? '-',
            $despesa->note ?? '-',
        ];
    }
}
