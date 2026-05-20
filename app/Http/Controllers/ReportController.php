<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockMovement;
use App\Models\Expense;
use App\Models\Revenue;
use App\Models\MonthlySummary;
use App\Exports\MovementsExport;
use App\Exports\ProdutosBaixoExport;
use App\Exports\ReceitasCategoriaExport;
use App\Exports\ReceitasMesExport;
use App\Exports\DespesasMesExport;
use App\Exports\ConsolidadoMensalExport;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    // ========== MÉTODO INDEX CORRIGIDO ==========
    public function index(Request $request)
    {
        // Obtém os filtros do formulário (com valores padrão: mês atual)
        $dataInicial = $request->get('data_inicial', now()->startOfMonth()->toDateString());
        $dataFinal   = $request->get('data_final', now()->endOfMonth()->toDateString());
        $tipo        = $request->get('tipo', 'todos');

        // Consulta as movimentações com os relacionamentos
        $query = StockMovement::with(['product', 'user'])
            ->whereBetween('date', [$dataInicial, $dataFinal]);

        if ($tipo !== 'todos') {
            $query->where('type', $tipo);
        }

        $movements = $query->orderBy('date', 'desc')->get();

        // Totais para os cards
        $totalRegistros = $movements->count();
        $entradas = $movements->where('type', 'in')->sum('total_price');
        $saidas   = $movements->where('type', 'out')->sum('total_price');
        $valorTotal = $entradas + $saidas; // soma total movimentado (ou pode ser $entradas - $saidas se preferir lucro)

        // Retorna a view com todas as variáveis esperadas
        return view('reports.index', compact(
            'dataInicial',
            'dataFinal',
            'tipo',
            'movements',
            'totalRegistros',
            'entradas',
            'saidas',
            'valorTotal'
        ));
    }

    // ========== MÉTODOS EXISTENTES (preservados) ==========

    public function exportExcel(Request $request)
    {
        $dataInicial = $request->get('start', now()->startOfMonth()->toDateString());
        $dataFinal   = $request->get('end', now()->endOfMonth()->toDateString());
        $tipo        = $request->get('type', 'todos');

        return Excel::download(new MovementsExport($dataInicial, $dataFinal, $tipo), 'movimentacoes.xlsx');
    }

    public function exportPdf(Request $request)
    {
        $dataInicial = $request->get('start', now()->startOfMonth()->toDateString());
        $dataFinal   = $request->get('end', now()->endOfMonth()->toDateString());
        $tipo        = $request->get('type', 'todos');

        $movements = StockMovement::with('product', 'user')
            ->whereBetween('date', [$dataInicial, $dataFinal])
            ->when($tipo !== 'todos', fn($q) => $q->where('type', $tipo))
            ->orderBy('date', 'desc')
            ->get();

        $pdf = Pdf::loadView('reports.pdf', compact('movements', 'dataInicial', 'dataFinal', 'tipo'));
        return $pdf->download('movimentacoes.pdf');
    }

    public function print(Request $request)
    {
        $dataInicial = $request->get('start', now()->startOfMonth()->toDateString());
        $dataFinal   = $request->get('end', now()->endOfMonth()->toDateString());
        $tipo        = $request->get('type', 'todos');

        $movements = StockMovement::with('product', 'user')
            ->whereBetween('date', [$dataInicial, $dataFinal])
            ->when($tipo !== 'todos', fn($q) => $q->where('type', $tipo))
            ->orderBy('date', 'desc')
            ->get();

        return view('reports.print', compact('movements', 'dataInicial', 'dataFinal', 'tipo'));
    }

    // ========== NOVOS RELATÓRIOS (Produtos com Estoque Baixo) ==========

    public function produtosBaixoPdf()
    {
        $produtos = Product::whereRaw('current_stock <= min_stock')->get();
        $pdf = Pdf::loadView('reports.produtos_baixo_pdf', compact('produtos'));
        return $pdf->download('estoque_baixo.pdf');
    }

    public function produtosBaixoExcel()
    {
        return Excel::download(new ProdutosBaixoExport, 'estoque_baixo.xlsx');
    }

    // ========== NOVOS RELATÓRIOS (Movimentações por Período) ==========

    public function movimentacoesPdf(Request $request)
    {
        $request->validate([
            'start' => 'required|date',
            'end'   => 'required|date',
            'type'  => 'nullable|in:in,out'
        ]);

        $movements = StockMovement::with('product', 'user')
            ->whereBetween('date', [$request->start, $request->end])
            ->when($request->type, fn($q) => $q->where('type', $request->type))
            ->orderBy('date', 'desc')
            ->get();

        $pdf = Pdf::loadView('reports.movimentacoes_pdf', compact('movements', 'request'));
        return $pdf->download('movimentacoes.pdf');
    }

    public function movimentacoesExcel(Request $request)
    {
        $request->validate([
            'start' => 'required|date',
            'end'   => 'required|date',
            'type'  => 'nullable|in:in,out'
        ]);

        $tipo = $request->type ?? 'todos';
        return Excel::download(
            new MovementsExport($request->start, $request->end, $tipo),
            'movimentacoes.xlsx'
        );
    }

    // ========== NOVOS RELATÓRIOS (Receitas por Categoria) ==========

    public function receitasCategoriaPdf(Request $request)
    {
        $ano  = $request->get('year', now()->year);
        $mes  = $request->get('month', null);

        $query = Revenue::whereYear('date', $ano);
        if ($mes) $query->whereMonth('date', $mes);

        $receitas = $query->get()->groupBy('category')->map(function ($itens) {
            return (object)[
                'categoria'   => $itens->first()->category,
                'total'       => $itens->sum('amount'),
                'quantidade'  => $itens->sum('quantity'),
                'ticket_medio' => $itens->sum('quantity') > 0 ? $itens->sum('amount') / $itens->sum('quantity') : 0,
            ];
        });

        $pdf = Pdf::loadView('reports.receitas_categoria_pdf', compact('receitas', 'ano', 'mes'));
        return $pdf->download('receitas_categoria.pdf');
    }

    public function receitasCategoriaExcel(Request $request)
    {
        $ano = $request->get('year', now()->year);
        $mes = $request->get('month', null);
        return Excel::download(new ReceitasCategoriaExport($ano, $mes), 'receitas_categoria.xlsx');
    }

    public function receitasMesPdf(Request $request)
    {
        $dataInicial = $request->get('data_inicial', now()->startOfMonth()->toDateString());
        $dataFinal = $request->get('data_final', now()->endOfMonth()->toDateString());

        $receitas = Revenue::with('user')
            ->whereBetween('date', [$dataInicial, $dataFinal])
            ->orderBy('date', 'desc')
            ->get();

        $pdf = Pdf::loadView('reports.receitas_mes_pdf', compact('receitas', 'dataInicial', 'dataFinal'));
        return $pdf->download('receitas_mes.pdf');
    }

    public function receitasMesExcel(Request $request)
    {
        $dataInicial = $request->get('data_inicial', now()->startOfMonth()->toDateString());
        $dataFinal = $request->get('data_final', now()->endOfMonth()->toDateString());

        return Excel::download(new ReceitasMesExport($dataInicial, $dataFinal), 'receitas_mes.xlsx');
    }

    public function despesasMesPdf(Request $request)
    {
        $dataInicial = $request->get('data_inicial', now()->startOfMonth()->toDateString());
        $dataFinal = $request->get('data_final', now()->endOfMonth()->toDateString());

        $despesas = Expense::with('user')
            ->whereBetween('date', [$dataInicial, $dataFinal])
            ->orderBy('date', 'desc')
            ->get();

        $pdf = Pdf::loadView('reports.despesas_mes_pdf', compact('despesas', 'dataInicial', 'dataFinal'));
        return $pdf->download('despesas_mes.pdf');
    }

    public function despesasMesExcel(Request $request)
    {
        $dataInicial = $request->get('data_inicial', now()->startOfMonth()->toDateString());
        $dataFinal = $request->get('data_final', now()->endOfMonth()->toDateString());

        return Excel::download(new DespesasMesExport($dataInicial, $dataFinal), 'despesas_mes.xlsx');
    }

    // ========== NOVOS RELATÓRIOS (Consolidado Mensal) ==========

    public function consolidadoPdf(Request $request)
    {
        $ano = $request->get('year', now()->year);
        $consolidado = MonthlySummary::where('year', $ano)->orderBy('month')->get();
        $pdf = Pdf::loadView('reports.consolidado_mensal_pdf', compact('consolidado', 'ano'));
        return $pdf->download('consolidado_mensal.pdf');
    }

    public function consolidadoExcel(Request $request)
    {
        $ano = $request->get('year', now()->year);
        return Excel::download(new ConsolidadoMensalExport($ano), 'consolidado_mensal.xlsx');
    }
}
