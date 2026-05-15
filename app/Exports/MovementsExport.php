<?php

namespace App\Exports;

use App\Exports\MovementsExport;
use App\Models\StockMovement;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class MovementsExport implements FromCollection, WithHeadings, WithMapping
{
    protected $dataInicial;
    protected $dataFinal;
    protected $tipo;

    public function __construct($dataInicial, $dataFinal, $tipo)
    {
        $this->dataInicial = $dataInicial;
        $this->dataFinal = $dataFinal;
        $this->tipo = $tipo;
    }

    public function collection()
    {
        $query = StockMovement::with(['product', 'user'])
            ->whereBetween('date', [$this->dataInicial, $this->dataFinal])
            ->orderBy('date', 'desc');

        if ($this->tipo !== 'todos') {
            $query->where('type', $this->tipo);
        }

        return $query->get();
    }

    public function headings(): array
    {
        return [
            'Data',
            'Produto',
            'Tipo',
            'Quantidade',
            'Valor Unitário',
            'Valor Total',
            'Usuário',
            'Observações',
        ];
    }

    public function map($movement): array
    {
        return [
            $movement->date->format('d/m/Y'),
            $movement->product->name ?? '-',
            $movement->type === 'in' ? 'Entrada' : 'Saída',
            $movement->quantity,
            number_format($movement->unit_price, 2, ',', '.'),
            number_format($movement->total_price, 2, ',', '.'),
            $movement->user->name ?? '-',
            $movement->note ?? '-',
        ];
    }
}