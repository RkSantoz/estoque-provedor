<?php

namespace App\Exports;

use App\Models\Revenue;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

class ReceitasCategoriaExport implements FromCollection, WithHeadings, WithMapping, WithColumnFormatting
{
    protected $ano;
    protected $mes;

    public function __construct($ano, $mes = null)
    {
        $this->ano = $ano;
        $this->mes = $mes;
    }

    public function collection()
    {
        $query = Revenue::whereYear('date', $this->ano);
        if ($this->mes) {
            $query->whereMonth('date', $this->mes);
        }
        
        $receitas = $query->get();
        
        // Agrupar por categoria e calcular totais
        $grupos = $receitas->groupBy('category')->map(function ($itens) {
            $total = $itens->sum('amount');
            $quantidade = $itens->sum('quantity');
            return [
                'categoria' => $itens->first()->category,
                'total' => $total,
                'quantidade' => $quantidade,
                'ticket_medio' => $quantidade > 0 ? $total / $quantidade : 0,
            ];
        });
        
        return collect($grupos->values());
    }

    public function headings(): array
    {
        return ['Categoria', 'Receita Total (R$)', 'Quantidade de Itens', 'Ticket Médio (R$)'];
    }

    public function map($linha): array
    {
        return [
            $linha['categoria'],
            $linha['total'],
            $linha['quantidade'],
            $linha['ticket_medio'],
        ];
    }

    public function columnFormats(): array
    {
        return [
            'B' => NumberFormat::FORMAT_CURRENCY_BRL_SIMPLE,
            'D' => NumberFormat::FORMAT_CURRENCY_BRL_SIMPLE,
        ];
    }
}