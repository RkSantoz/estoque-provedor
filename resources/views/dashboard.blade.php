@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div style="min-height: 100vh;">

    <!-- TOP BAR -->
    <div class="top-bar" style="background: #1A1F2E; border: 1px solid #2D3548; border-radius: 10px; padding: 16px 24px; display: flex; justify-content: space-between; align-items: center; margin: 16px 20px 0 20px; flex-wrap: wrap;">
        <div style="display: flex; align-items: center; gap: 16px;">
            <div style="width: 40px; height: 40px; background: #10B981; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 20px; color: white;">📊</div>
            <div>
                <h2 style="font-size: 20px; font-weight: 800; color: #F9FAFB; margin: 0;">Dashboard</h2>
                @php $mesAtual = request('month', now()->month); $mesesPt = ['Janeiro','Fevereiro','Março','Abril','Maio','Junho','Julho','Agosto','Setembro','Outubro','Novembro','Dezembro']; @endphp
                <p style="font-size: 12px; color: #9CA3AF; margin: 0;">{{ $mesesPt[$mesAtual - 1] }} / {{ now()->year }}</p>
            </div>
        </div>
        <div class="filters-container" style="display: flex; align-items: center; gap: 12px; flex-wrap: wrap;">
            <div style="background: #374151; border: 1px solid #4B5563; border-radius: 8px; padding: 4px; display: flex; align-items: center; gap: 2px;">
                <select onchange="window.location.href='?month='+this.value" style="padding: 6px 10px; border: none; background: transparent; font-size: 12px; color: #F9FAFB; outline: none; cursor: pointer; font-weight: 500;">
                    @foreach(['Janeiro','Fevereiro','Março','Abril','Maio','Junho','Julho','Agosto','Setembro','Outubro','Novembro','Dezembro'] as $i => $nome)
                    <option value="{{ $i + 1 }}" {{ request('month', now()->month) == $i + 1 ? 'selected' : '' }}>{{ $nome }}</option>
                    @endforeach
                </select>
                <select onchange="window.location.href='?year='+this.value+'&month='+{{ request('month', now()->month) }}" style="padding: 6px 10px; border: none; background: transparent; font-size: 12px; color: #9CA3AF; outline: none; cursor: pointer;">
                    @for($y = now()->year - 2; $y <= now()->year + 1; $y++)
                        <option value="{{ $y }}" {{ request('year', now()->year) == $y ? 'selected' : '' }}>{{ $y }}</option>
                        @endfor
                </select>
            </div>
        </div>
    </div>

    <div style="padding: 20px 24px;">

        @if(auth()->user()->role === 'admin')

        <!-- LINHA 1: RECEITA + LUCRO REAL + TICKET MÉDIO -->
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 14px; margin-bottom: 14px;">

            <!-- RECEITA -->
            <div class="glass-card" style="padding: 18px; cursor: pointer;" onclick="window.location.href='{{ route('revenues.index') }}'" data-tooltip="Clique para ver receitas">
                <div style="display: flex; justify-content: space-between;">
                    <div>
                        <p style="font-size: 10px; font-weight: 600; color: #10B981;">💰 Receita</p>
                        <p id="receitaValor" style="font-size: 26px; font-weight: 700;">R$ {{ number_format($receitaMes, 2, ',', '.') }}</p>
                        <span style="font-size: 10px; color: #8B949E;">{{ $totalQtd ?? 0 }} entradas</span>
                        <div style="display: flex; align-items: center; gap: 4px; margin-top: 4px;">
                            @if($varReceita > 0)
                            <span style="color: #6EE7B7; font-size: 11px;">▲ {{ $varReceita }}%</span>
                            @elseif($varReceita < 0)
                                <span style="color: #FCA5A5; font-size: 11px;">▼ {{ abs($varReceita) }}%</span>
                                @else
                                <span style="color: #8B949E; font-size: 11px;">= 0%</span>
                                @endif
                                <span style="color: #6B7280; font-size: 9px;">vs mês anterior</span>
                        </div>
                    </div>
                    <div class="icon-hover" style="width: 36px; height: 36px; background: #10B98120; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 18px;">📈</div>
                </div>
            </div>

            <!-- LUCRO REAL -->
            <div class="glass-card" style="padding: 18px; cursor: pointer;" onclick="window.location.href='{{ route('reports.index') }}'" data-tooltip="Clique para relatórios">
                <div style="display: flex; justify-content: space-between;">
                    <div>
                        <p style="font-size: 10px; font-weight: 600; color: #10b981;">💎 Lucro Real</p>
                        <p id="lucroRealValor" style="font-size: 26px; font-weight: 700;">R$ {{ number_format($lucroReal, 2, ',', '.') }}</p>
                        <span style="font-size: 10px; color: {{ $lucroReal >= 0 ? '#10b981' : '#F87171' }};">{{ $margem }}% margem</span>
                        <div style="display: flex; align-items: center; gap: 4px; margin-top: 4px;">
                            @if($varLucroReal > 0)
                            <span style="color: #6EE7B7; font-size: 11px;">▲ {{ $varLucroReal }}%</span>
                            @elseif($varLucroReal < 0)
                                <span style="color: #FCA5A5; font-size: 11px;">▼ {{ abs($varLucroReal) }}%</span>
                                @else
                                <span style="color: #8B949E; font-size: 11px;">= 0%</span>
                                @endif
                                <span style="color: #6B7280; font-size: 9px;">vs mês anterior</span>
                        </div>
                    </div>
                    <div class="icon-hover" style="width: 36px; height: 36px; background: {{ $lucroReal >= 0 ? '#10B98120' : '#EF444420' }}; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 18px;">💎</div>
                </div>
            </div>

            <!-- TICKET MÉDIO -->
            <div class="glass-card" style="padding: 18px;" data-tooltip="Ticket médio por cliente atendido">
                <div style="display: flex; justify-content: space-between;">
                    <div>
                        <p style="font-size: 10px; font-weight: 600; color: #60A5FA;">🎫 Ticket Médio</p>
                        <p id="ticketValor" style="font-size: 26px; font-weight: 700;">R$ {{ number_format($ticketMedio, 2, ',', '.') }}</p>
                        <span style="font-size: 10px; color: #8B949E;">por cliente</span>
                    </div>
                    <div class="icon-hover" style="width: 36px; height: 36px; background: #60A5FA20; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 18px;">🎫</div>
                </div>
            </div>
        </div>

        <!-- LINHA 2: CUSTOS TOTAIS + SAÍDAS DE MATERIAIS + DIAS DE ESTOQUE CRÍTICO -->
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 14px; margin-bottom: 14px;">

            <!-- CUSTOS TOTAIS -->
            <div class="glass-card" style="padding: 16px;" data-tooltip="Materiais usados + despesas operacionais">
                <p style="font-size: 10px; font-weight: 600; color: #EF4444;">📉 Custos Totais</p>
                <p style="font-size: 22px; font-weight: 800;">R$ {{ number_format($materiaisUsados + $despesasMes, 2, ',', '.') }}</p>
                <div class="mt-2 text-xs space-y-1">
                    <div class="flex justify-between"><span>🛠️ Materiais usados</span><span>R$ {{ number_format($materiaisUsados, 2, ',', '.') }}</span></div>
                    <div class="flex justify-between"><span>📄 Despesas</span><span>R$ {{ number_format($despesasMes, 2, ',', '.') }}</span></div>
                </div>
                <div class="mt-2 pt-1 border-t border-gray-700 flex justify-between text-xs font-semibold">
                    <span>Total</span><span>R$ {{ number_format($materiaisUsados + $despesasMes, 2, ',', '.') }}</span>
                </div>
            </div>

            <!-- SAÍDAS DE MATERIAIS (detalhado) -->
            <div class="glass-card" style="padding: 16px;">
                <p style="font-size: 10px; font-weight: 600; color: #F59E0B;">🔧 Saídas de Materiais</p>
                <div class="mt-2 space-y-2">
                    <div class="flex justify-between items-center">
                        <span class="text-xs">📐 Instalação</span>
                        <span class="text-sm font-semibold text-white">R$ {{ number_format($saidasInstalacao, 2, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-xs">🔨 Reparo</span>
                        <span class="text-sm font-semibold text-white">R$ {{ number_format($saidasReparo, 2, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-xs">🗑️ Perda</span>
                        <span class="text-sm font-semibold text-white">R$ {{ number_format($saidasPerda, 2, ',', '.') }}</span>
                    </div>
                </div>
                <div class="mt-2 pt-1 border-t border-gray-700 flex justify-between text-xs font-bold">
                    <span>Total</span>
                    <span>R$ {{ number_format($saidasMes, 2, ',', '.') }}</span>
                </div>
            </div>

            <!-- CARD: EQUIPAMENTOS NÃO DEVOLVIDOS -->
            <div class="glass-card" style="padding: 16px; text-align: center;">
                <p style="font-size: 10px; font-weight: 600; color: #F472B6;">📡 Equipamentos com Clientes</p>
                <p style="font-size: 28px; font-weight: 800; margin: 8px 0;">{{ $totalClientesPendentes }}</p>
                <span style="font-size: 10px; color: #6B7280;">clientes pendentes</span>
                <div class="mt-2 text-xs text-gray-400">
                    {{ $totalEquipamentosPendentes }} equipamentos não devolvidos
                </div>
            </div>
        </div>

        <!-- LINHA 3: EVOLUÇÃO DO LUCRO (60%) + TOP 5 (20%) + ALERTAS (20%) -->
        <div style="display: grid; grid-template-columns: 2fr 1fr 1fr; gap: 14px; margin-bottom: 14px;">

            <!-- GRÁFICO DE EVOLUÇÃO DO LUCRO -->
            <div class="glass-card" style="padding: 16px; overflow: hidden;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px;">
                    <p style="font-size: 12px; font-weight: 600; color: #F9FAFB;">📈 Evolução do Lucro Real (últimos 6 meses)</p>
                </div>
                <div style="height: 140px; width: 100%;">
                    <canvas id="chartEvolucaoLucro" style="width:100%; height:140px;"></canvas>
                </div>
            </div>

            <!-- TOP 5 PRODUTOS -->
            <div class="glass-card" style="padding: 16px; display: flex; flex-direction: column;">
                <p class="text-xs font-bold text-gray-300 mb-2">🏆 Top 5 Produtos</p>
                @php $top5 = \App\Models\StockMovement::where('type','out')->selectRaw('product_id, SUM(quantity) as total')->groupBy('product_id')->orderByDesc('total')->take(5)->with('product')->get(); @endphp
                <div class="space-y-1 flex-grow">
                    @forelse($top5 as $k => $item)
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-300 truncate">#{{ $k+1 }} {{ $item->product->name ?? '-' }}</span>
                        <span class="text-white font-semibold">{{ $item->total }} un</span>
                    </div>
                    @empty
                    <p class="text-xs text-gray-500">Nenhuma saída.</p>
                    @endforelse
                </div>
            </div>

            <!-- ALERTAS DE ESTOQUE -->
            <div class="glass-card" style="padding: 16px; display: flex; flex-direction: column;">
                <p class="text-xs font-bold text-gray-300 mb-2">⚠️ Alertas de Estoque</p>
                @if($alertas && $alertas->count() > 0)
                <div class="space-y-1 overflow-y-auto max-h-32">
                    @foreach($alertas->take(5) as $p)
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-300">{{ $p->name }}</span>
                        <span class="px-2 py-0.5 rounded-full text-xs font-bold {{ $p->current_stock == 0 ? 'bg-red-900 text-red-200' : 'bg-yellow-900 text-yellow-200' }}">{{ $p->current_stock }} {{ $p->unit }}</span>
                    </div>
                    @endforeach
                </div>
                @else
                <p class="text-sm text-green-500">✅ Tudo OK</p>
                @endif
            </div>
        </div>

        <!-- LINHA 4: AÇÕES RÁPIDAS -->
        <div style="display: flex; gap: 12px; flex-wrap: wrap; margin-top: 6px;">
            <a href="{{ route('revenues.create') }}" class="glass-card" style="padding: 10px 20px; text-decoration: none; font-size: 13px; font-weight: 500;">➕ Nova Receita</a>
            <a href="{{ route('expenses.create') }}" class="glass-card" style="padding: 10px 20px; text-decoration: none; font-size: 13px; font-weight: 500;">📄 Nova Despesa</a>
            <a href="{{ route('movements.create-in') }}" class="glass-card" style="padding: 10px 20px; text-decoration: none; font-size: 13px; font-weight: 500;">📦 Nova Entrada</a>
            <a href="{{ route('movements.create-out') }}" class="glass-card" style="padding: 10px 20px; text-decoration: none; font-size: 13px; font-weight: 500;">🛠️ Nova Saída</a>
        </div>

        @endif
    </div>
</div>

@if(auth()->user()->role === 'admin')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
    // Dados para o mini gráfico
    var mesesLabels = @json($mesesEvolucaoLucro ?? []);
    var valoresLucro = @json($valoresEvolucaoLucro ?? []);

    const canvas = document.getElementById('chartEvolucaoLucro');
    if (canvas && mesesLabels.length) {
        new Chart(canvas, {
            type: 'line',
            data: {
                labels: mesesLabels,
                datasets: [{
                    label: 'Lucro Real (R$)',
                    data: valoresLucro,
                    borderColor: '#10B981',
                    backgroundColor: 'rgba(16, 185, 129, 0.1)',
                    borderWidth: 2,
                    fill: true,
                    tension: 0.3,
                    pointBackgroundColor: '#58A6FF',
                    pointBorderColor: '#ffffff',
                    pointRadius: 3
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        callbacks: {
                            label: (ctx) => 'R$ ' + ctx.raw.toLocaleString('pt-BR')
                        }
                    }
                },
                scales: {
                    y: {
                        grid: {
                            color: '#2D3548'
                        },
                        ticks: {
                            color: '#8B949E',
                            callback: (v) => 'R$ ' + v.toLocaleString('pt-BR')
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        },
                        ticks: {
                            color: '#8B949E'
                        }
                    }
                }
            }
        });
    } else {
        console.warn('Canvas não encontrado ou mesesLabels vazio');
    }

    // Animação dos números (corrigida)
    function animateNumber(elementId, target, prefix = 'R$ ', suffix = '') {
        const element = document.getElementById(elementId);
        if (!element) return;
        let current = 0;
        const steps = 60;
        const increment = target / steps;
        const timer = setInterval(() => {
            current += increment;
            if (current >= target) {
                clearInterval(timer);
                current = target;
            }
            element.innerText = prefix + current.toFixed(2).replace('.', ',') + suffix;
        }, 25);
    }

    document.addEventListener('DOMContentLoaded', function() {
        animateNumber('receitaValor', {
            {
                $receitaMes
            }
        });
        animateNumber('lucroRealValor', {
            {
                $lucroReal
            }
        });
        animateNumber('ticketValor', {
            {
                $ticketMedio
            }
        });
    });
</script>
@endif
@endsection