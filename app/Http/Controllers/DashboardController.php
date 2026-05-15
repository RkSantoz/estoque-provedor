<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockMovement;
use App\Models\Revenue;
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

        // Tentar usar cache para os KPIs principais
        $summary = \App\Models\MonthlySummary::where('month_key', now()->format('Y-m'))->first();

        if ($summary && $mes == now()->month && $ano == now()->year) {
            $receitaMes = $summary->total_revenue;
            $gastosMes = $summary->total_expenses;
            $lucroMes = $summary->total_profit;
            $saidasMes = $summary->total_saidas;
        } else {
            $receitaMes = Revenue::whereMonth('date', $mes)->whereYear('date', $ano)->sum('amount');
            $gastosMes = StockMovement::where('type', 'in')->whereMonth('date', $mes)->whereYear('date', $ano)->sum('total_price');
            $lucroMes = $receitaMes - $gastosMes;
            $saidasMes = StockMovement::where('type', 'out')->whereMonth('date', $mes)->whereYear('date', $ano)->sum('total_price');
        }

        $totalEstoque = Product::selectRaw('SUM(current_stock * cost_average) as total')->value('total') ?? 0;
        $saidasInstalacao = StockMovement::where('type', 'out')->where('subtype', 'installation')->whereMonth('date', $mes)->whereYear('date', $ano)->sum('total_price');
        $saidasReparo = StockMovement::where('type', 'out')->where('subtype', 'repair')->whereMonth('date', $mes)->whereYear('date', $ano)->sum('total_price');
        $saidasPerda = StockMovement::where('type', 'out')->where('subtype', 'loss')->whereMonth('date', $mes)->whereYear('date', $ano)->sum('total_price');
        $produtosBaixo = Product::whereRaw('current_stock <= min_stock')->count();
        $perdasMes = StockMovement::where('type', 'out')->where('subtype', 'loss')->whereMonth('date', $mes)->whereYear('date', $ano)->sum('total_price');
        $alertas = Product::where('current_stock', 0)->get();
        $minhasSaidas = StockMovement::where('type', 'out')->where('user_id', auth()->id())->whereMonth('date', $mes)->whereYear('date', $ano)->with('product')->orderBy('date', 'desc')->take(5)->get();
        $notificacoesCount = Product::whereRaw('current_stock <= min_stock')->count();

        $margem = $receitaMes > 0 ? round(($lucroMes / $receitaMes) * 100, 1) : 0;
        $totalQuantidade = Revenue::whereMonth('date', $mes)->whereYear('date', $ano)->sum('quantity');
        $ticketMedio = $totalQuantidade > 0 ? $receitaMes / $totalQuantidade : 0;
        $qtdReceitas = Revenue::whereMonth('date', $mes)->whereYear('date', $ano)->count();
        $totalQtd = Revenue::whereMonth('date', $mes)->whereYear('date', $ano)->sum('quantity');
        // Dados do mês anterior para comparação
        $mesAnterior = $mes == 1 ? 12 : $mes - 1;
        $anoAnterior = $mes == 1 ? $ano - 1 : $ano;

        $receitaMesAnterior = Revenue::whereMonth('date', $mesAnterior)->whereYear('date', $anoAnterior)->sum('amount');
        $gastosMesAnterior = StockMovement::where('type', 'in')->whereMonth('date', $mesAnterior)->whereYear('date', $anoAnterior)->sum('total_price');
        $lucroMesAnterior = $receitaMesAnterior - $gastosMesAnterior;

        // Variações percentuais
        $varReceita = $receitaMesAnterior > 0 ? round((($receitaMes - $receitaMesAnterior) / $receitaMesAnterior) * 100, 1) : 0;
        $varGastos = $gastosMesAnterior > 0 ? round((($gastosMes - $gastosMesAnterior) / $gastosMesAnterior) * 100, 1) : 0;
        $varLucro = $lucroMesAnterior != 0 ? round((($lucroMes - $lucroMesAnterior) / abs($lucroMesAnterior)) * 100, 1) : 0;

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

        return view("dashboard", compact(
            "totalEstoque",
            "gastosMes",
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
            "varLucro",
            "totalQtd"
        ));
    }
}
