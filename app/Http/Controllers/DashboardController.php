<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockMovement;
use App\Models\Revenue;
use App\Models\Expense;
use App\Models\EquipmentHold;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        // Rodar atualização uma vez por hora
        if (!cache()->has('summary_updated_' . now()->format('Y-m-d-H'))) {
            \Artisan::call('summary:update');
            cache()->put('summary_updated_' . now()->format('Y-m-d-H'), true, 3600);
        }

        $mes = $request->month ?? now()->month;
        $ano = $request->year ?? now()->year;

        // ========== DADOS PRINCIPAIS ==========
        // Receitas
        $receitaMes = Revenue::whereMonth('date', $mes)->whereYear('date', $ano)->sum('amount');
        // Compras (entradas) - mantido como $gastosMes para compatibilidade
        $gastosMes = StockMovement::where('type', 'in')->whereMonth('date', $mes)->whereYear('date', $ano)->sum('total_price');
        // Saídas (materiais usados)
        $materiaisUsados = StockMovement::where('type', 'out')->whereMonth('date', $mes)->whereYear('date', $ano)->sum('total_price');
        // Despesas operacionais (nova tabela)
        $despesasMes = Expense::whereMonth('date', $mes)->whereYear('date', $ano)->sum('amount');
        // Lucro real = receitas - (materiais usados + despesas)
        $lucroReal = $receitaMes - ($materiaisUsados + $despesasMes);
        // Lucro antigo (para compatibilidade, caso alguma view use)
        $lucroMes = $receitaMes - $gastosMes;

        // Totais de estoque e saídas detalhadas
        $totalEstoque = Product::selectRaw('SUM(current_stock * cost_average) as total')->value('total') ?? 0;
        $saidasMes = $materiaisUsados; // sinônimo
        $saidasInstalacao = StockMovement::where('type', 'out')->where('subtype', 'installation')->whereMonth('date', $mes)->whereYear('date', $ano)->sum('total_price');
        $saidasReparo = StockMovement::where('type', 'out')->where('subtype', 'repair')->whereMonth('date', $mes)->whereYear('date', $ano)->sum('total_price');
        $saidasPerda = StockMovement::where('type', 'out')->where('subtype', 'loss')->whereMonth('date', $mes)->whereYear('date', $ano)->sum('total_price');
        $produtosBaixo = Product::whereRaw('current_stock <= min_stock')->count();
        $totalClientesPendentes = EquipmentHold::where('status', 'pending')->distinct('customer_name')->count('customer_name');
        $totalEquipamentosPendentes = EquipmentHold::where('status', 'pending')->count();
        $perdasMes = StockMovement::where('type', 'out')->where('subtype', 'loss')->whereMonth('date', $mes)->whereYear('date', $ano)->sum('total_price');
        $alertas = Product::where('current_stock', 0)->get();
        $minhasSaidas = StockMovement::where('type', 'out')->where('user_id', auth()->id())->whereMonth('date', $mes)->whereYear('date', $ano)->with('product')->orderBy('date', 'desc')->take(5)->get();
        $notificacoesCount = Product::whereRaw('current_stock <= min_stock')->count();

        // Margem baseada no lucro real
        $margem = $receitaMes > 0 ? round(($lucroReal / $receitaMes) * 100, 1) : 0;

        $totalQuantidade = Revenue::whereMonth('date', $mes)->whereYear('date', $ano)->sum('quantity');
        $ticketMedio = $totalQuantidade > 0 ? $receitaMes / $totalQuantidade : 0;
        $qtdReceitas = Revenue::whereMonth('date', $mes)->whereYear('date', $ano)->count();
        $totalQtd = Revenue::whereMonth('date', $mes)->whereYear('date', $ano)->sum('quantity');

        // Dados do mês anterior para comparação
        $mesAnterior = $mes == 1 ? 12 : $mes - 1;
        $anoAnterior = $mes == 1 ? $ano - 1 : $ano;

        $receitaMesAnterior = Revenue::whereMonth('date', $mesAnterior)->whereYear('date', $anoAnterior)->sum('amount');
        $gastosMesAnterior = StockMovement::where('type', 'in')->whereMonth('date', $mesAnterior)->whereYear('date', $anoAnterior)->sum('total_price');
        $materiaisUsadosAnterior = StockMovement::where('type', 'out')->whereMonth('date', $mesAnterior)->whereYear('date', $anoAnterior)->sum('total_price');
        $despesasMesAnterior = Expense::whereMonth('date', $mesAnterior)->whereYear('date', $anoAnterior)->sum('amount');
        $lucroRealAnterior = $receitaMesAnterior - ($materiaisUsadosAnterior + $despesasMesAnterior);

        // Variações percentuais
        $varReceita = $receitaMesAnterior > 0 ? round((($receitaMes - $receitaMesAnterior) / $receitaMesAnterior) * 100, 1) : 0;
        $varGastos = $gastosMesAnterior > 0 ? round((($gastosMes - $gastosMesAnterior) / $gastosMesAnterior) * 100, 1) : 0;
        $varMateriaisUsados = $materiaisUsadosAnterior > 0 ? round((($materiaisUsados - $materiaisUsadosAnterior) / $materiaisUsadosAnterior) * 100, 1) : 0;
        $varDespesas = $despesasMesAnterior > 0 ? round((($despesasMes - $despesasMesAnterior) / $despesasMesAnterior) * 100, 1) : 0;
        $varLucroReal = $lucroRealAnterior != 0 ? round((($lucroReal - $lucroRealAnterior) / abs($lucroRealAnterior)) * 100, 1) : 0;

        // Dados para gráficos (mesmo ano)
        $mesesPt = ["Jan", "Fev", "Mar", "Abr", "Mai", "Jun", "Jul", "Ago", "Set", "Out", "Nov", "Dez"];
        $gastosMensais = [];
        $receitasMensais = [];

        for ($i = 0; $i < 12; $i++) {
            $rotulo = $mesesPt[$i] . "/" . $ano;
            $gastosMensais[$rotulo] = StockMovement::where("type", "in")->whereYear("date", $ano)->whereMonth("date", $i + 1)->sum("total_price");
            $receitasMensais[$rotulo] = Revenue::whereYear("date", $ano)->whereMonth("date", $i + 1)->sum("amount");
        }

        $diasDoMes = cal_days_in_month(CAL_GREGORIAN, $mes, $ano);
        $receitasPorDia = [];
        $labelsDias = [];

        for ($d = 1; $d <= $diasDoMes; $d++) {
            $data = "$ano-$mes-" . str_pad($d, 2, '0', STR_PAD_LEFT);
            $labelsDias[] = str_pad($d, 2, '0', STR_PAD_LEFT);
            $receitasPorDia[] = Revenue::whereDate('date', $data)->sum('amount');
        }

        // ========== Cálculo dos dias de estoque crítico ==========
        $diasEstoqueCritico = null;
        $produtosComEstoque = Product::where('current_stock', '>', 0)->get();
        if ($produtosComEstoque->count()) {
            $mediaSaidasDiaria = StockMovement::where('type', 'out')
                ->where('date', '>=', now()->subDays(30))
                ->sum('quantity') / 30;
            if ($mediaSaidasDiaria > 0) {
                $menorDias = null;
                foreach ($produtosComEstoque as $produto) {
                    $consumoMedioProduto = StockMovement::where('type', 'out')
                        ->where('product_id', $produto->id)
                        ->where('date', '>=', now()->subDays(30))
                        ->sum('quantity') / 30;
                    if ($consumoMedioProduto > 0) {
                        $dias = $produto->current_stock / $consumoMedioProduto;
                        if ($menorDias === null || $dias < $menorDias) {
                            $menorDias = $dias;
                        }
                    }
                }
                $diasEstoqueCritico = $menorDias ? floor($menorDias) : null;
            }
        }

        // Dados para o gráfico de evolução do lucro (últimos 6 meses)
        $mesesEvolucaoLucro = [];
        $valoresEvolucaoLucro = [];
        for ($i = 5; $i >= 0; $i--) {
            $data = now()->subMonths($i);
            $mesCalc = $data->month;
            $anoCalc = $data->year;
            $receitaAux = Revenue::whereMonth('date', $mesCalc)->whereYear('date', $anoCalc)->sum('amount');
            $materiaisAux = StockMovement::where('type', 'out')->whereMonth('date', $mesCalc)->whereYear('date', $anoCalc)->sum('total_price');
            $despesasAux = Expense::whereMonth('date', $mesCalc)->whereYear('date', $anoCalc)->sum('amount');
            $lucroAux = $receitaAux - ($materiaisAux + $despesasAux);
            $mesesEvolucaoLucro[] = $data->format('m/Y');
            $valoresEvolucaoLucro[] = $lucroAux;
        }

        return view("dashboard", compact(
            "totalEstoque",
            "gastosMes",
            "materiaisUsados",
            "despesasMes",
            "lucroReal",
            "produtosBaixo",
            "perdasMes",
            "alertas",
            "gastosMensais",
            "notificacoesCount",
            "receitaMes",
            "lucroMes",
            "receitasMensais",
            "margem",
            "ticketMedio",
            "qtdReceitas",
            "mes",
            "ano",
            "minhasSaidas",
            "labelsDias",
            "saidasMes",
            "saidasInstalacao",
            "saidasReparo",
            "saidasPerda",
            "receitasPorDia",
            "varReceita",
            "varGastos",
            "varMateriaisUsados",
            "varDespesas",
            "varLucroReal",
            "totalQtd",
            "diasEstoqueCritico",
            "totalClientesPendentes",
            "totalEquipamentosPendentes",
            "mesesEvolucaoLucro",
            "valoresEvolucaoLucro"
        ));
    }
}
