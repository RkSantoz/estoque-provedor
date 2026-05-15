<?php

namespace App\Exports;

use App\Models\StockMovement;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class ComprasFornecedorExport implements FromCollection, WithHeadings, WithMapping
{
    protected $dataInicio;
    protected $dataFim;

    public function __construct($dataInicio, $dataFim)
    {
        $this->dataInicio = $dataInicio;
        $this->dataFim = $dataFim;
    }

    public function collection()
    {
        $movimentos = StockMovement::where('type', 'in')
            ->whereBetween('date', [$this->dataInicio, $this->dataFim])
            ->with('supplier')
            ->get();

        $agrupado = $movimentos->groupBy('supplier_id')->map(function ($itens, $id) {
            $fornecedor = $itens->first()->supplier;
            return (object)[
                'fornecedor' => $fornecedor ? $fornecedor->name : 'Sem fornecedor',
                'total' => $itens->sum('total_price'),
                'quantidade' => $itens->sum('quantity'),
                'notas' => $itens->count(),
            ];
        });

        return $agrupado->values();
    }

    public function headings(): array
    {
        return ['Fornecedor', 'Valor Total (R$)', 'Quantidade Itens', 'Nº de Notas'];
    }

    public function map($linha): array
    {
        return [
            $linha->fornecedor,
            number_format($linha->total, 2, ',', '.'),
            $linha->quantidade,
            $linha->notas,
        ];
    }
}