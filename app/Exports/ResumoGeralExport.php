<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class ResumoGeralExport implements WithMultipleSheets
{
    protected $ano;
    protected $mes;

    public function __construct($ano, $mes)
    {
        $this->ano = $ano;
        $this->mes = $mes;
    }

    public function sheets(): array
    {
        return [
            'Produtos Baixo Estoque' => new ProdutosBaixoExport(),
            'Receitas por Categoria' => new ReceitasCategoriaExport($this->ano, $this->mes),
            'Consolidado Mensal' => new ConsolidadoMensalExport($this->ano),
        ];
    }
}
