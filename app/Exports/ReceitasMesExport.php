<?php

namespace App\Exports;

use App\Models\Revenue;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class ReceitasMesExport implements FromCollection, WithHeadings, WithMapping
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
        return Revenue::with('user')
            ->whereBetween('date', [$this->dataInicial, $this->dataFinal])
            ->orderBy('date', 'desc')
            ->get();
    }

    public function headings(): array
    {
        return [
            'Data',
            'Descrição',
            'Cliente',
            'Categoria',
            'Valor',
            'Usuário',
            'Observações',
        ];
    }

    public function map($receita): array
    {
        return [
            $receita->date->format('d/m/Y'),
            $receita->description,
            $receita->client_name ?? '-',
            $receita->category ?? '-',
            number_format($receita->amount, 2, ',', '.'),
            $receita->user->name ?? '-',
            $receita->note ?? '-',
        ];
    }
}
