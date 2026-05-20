<?php

namespace App\Exports;

use App\Models\Product;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ProdutosBaixoExport implements FromCollection, WithHeadings, WithMapping, WithStyles
{
    public function collection()
    {
        // Pega produtos onde estoque atual <= estoque mínimo
        return Product::whereRaw('current_stock <= min_stock')->get();
    }

    public function headings(): array
    {
        return ['ID', 'Nome', 'Unidade', 'Estoque Atual', 'Mínimo', 'Ideal', 'Status', 'Quantidade Sugerida p/ Compra'];
    }

    public function map($produto): array
    {
        $status = $produto->current_stock == 0 ? 'CRÍTICO (ZERO)' : 'BAIXO';

        $sugerido = 'N/A';
        if (!is_null($produto->ideal_stock) && $produto->ideal_stock > $produto->current_stock) {
            $sugerido = $produto->ideal_stock - $produto->current_stock;
        }

        return [
            $produto->id,
            $produto->name,
            $produto->unit,
            $produto->current_stock,
            $produto->min_stock,
            $produto->ideal_stock,
            $status,
            $sugerido,
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}