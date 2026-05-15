@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div style="background: #0D1117; min-height: 100vh;">

    <!-- TOP BAR -->
    <div style="background: #1A1F2E; border: 1px solid #2D3548; border-radius: 10px; padding: 16px 24px; display: flex; justify-content: space-between; align-items: center; margin: 16px 20px 0 20px;">
        <div style="display: flex; align-items: center; gap: 16px;">
            <div style="width: 40px; height: 40px; background: #10B981; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 20px; color: white;">📊</div>
            <div>
                <h2 style="font-size: 20px; font-weight: 800; color: #F9FAFB; margin: 0;">Dashboard</h2>
                @php $mesAtual = request('month', now()->month); $mesesPt = ['Janeiro','Fevereiro','Março','Abril','Maio','Junho','Julho','Agosto','Setembro','Outubro','Novembro','Dezembro']; @endphp
                <p style="font-size: 12px; color: #9CA3AF; margin: 0; font-weight: 500;">{{ $mesesPt[$mesAtual - 1] }} / {{ now()->year }}</p>
            </div>
        </div>
        <div style="display: flex; align-items: center; gap: 12px;">
            <div style="background: #374151; border: 1px solid #4B5563; border-radius: 8px; padding: 4px; display: flex; align-items: center; gap: 2px;">
                <select onchange="window.location.href='?month='+this.value"
                    style="padding: 6px 10px; border: none; background: transparent; font-size: 12px; color: #F9FAFB; outline: none; cursor: pointer; font-weight: 500;">
                    @foreach(['Janeiro','Fevereiro','Março','Abril','Maio','Junho','Julho','Agosto','Setembro','Outubro','Novembro','Dezembro'] as $i => $nome)
                    <option value="{{ $i + 1 }}" {{ request('month', now()->month) == $i + 1 ? 'selected' : '' }}>{{ $nome }}</option>
                    @endforeach
                </select>
                <select onchange="window.location.href='?year='+this.value+'&month='+{{ request('month', now()->month) }}"
                    style="padding: 6px 10px; border: none; background: transparent; font-size: 12px; color: #9CA3AF; outline: none; cursor: pointer;">
                    @for($y = now()->year - 2; $y <= now()->year + 1; $y++)
                        <option value="{{ $y }}" {{ request('year', now()->year) == $y ? 'selected' : '' }}>{{ $y }}</option>
                        @endfor
                </select>
            </div>
        </div>
    </div>

    <div style="padding: 20px 24px;">

        @if(auth()->user()->role === 'admin')

        <!-- ============ LINHA 1: CARDS FINANCEIROS ============ -->
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 280px), 1fr)); gap: 14px; margin-bottom: 14px;">

            <!-- RECEITA -->
            <div style="background: #1F2937; border-radius: 12px; padding: 18px; border: 1px solid #374151; box-shadow: 0 1px 2px rgba(0,0,0,0.3); min-height: 110px;">
                <div style="display: flex; justify-content: space-between; align-items: start;">
                    <div>
                        <p style="font-size: 10px; font-weight: 600; color: #10B981; text-transform: uppercase; letter-spacing: 1.5px; margin: 0 0 8px 0;">💰 Receita</p>
                        <p style="font-size: 26px; font-weight: 700; color: #F0F6FC; letter-spacing: -0.5px; margin: 0 0 4px 0;">R$ {{ number_format($receitaMes, 2, ',', '.') }}</p>
                        <span style="font-size: 10px; color: #F0F6FC;">{{ $totalQtd ?? 0 }} entradas</span>
                        <div style="display: flex; align-items: center; gap: 4px; margin-top: 4px;">
                            @if($varReceita > 0)
                            <span style="color: #6EE7B7; font-size: 11px; font-weight: 600;">▲ {{ $varReceita }}%</span>
                            @elseif($varReceita < 0)
                                <span style="color: #FCA5A5; font-size: 11px; font-weight: 600;">▼ {{ abs($varReceita) }}%</span>
                                @else
                                <span style="color: #8B949E; font-size: 11px;">= 0%</span>
                                @endif
                                <span style="color: #6B7280; font-size: 10px;">vs mês anterior</span>
                        </div>
                    </div>
                    <div style="width: 36px; height: 36px; background: #10B981; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 18px;">📈</div>
                </div>
            </div>

            <!-- GASTOS -->
            <div style="background: #1F2937; border-radius: 12px; padding: 18px; border: 1px solid #374151; box-shadow: 0 1px 2px rgba(0,0,0,0.3); min-height: 110px;">
                <div style="display: flex; justify-content: space-between; align-items: start;">
                    <div>
                        <p style="font-size: 10px; font-weight: 600; color: #EF4444; text-transform: uppercase; letter-spacing: 1.5px; margin: 0 0 8px 0;">📥 Gastos</p>
                        <p style="font-size: 26px; font-weight: 700; color: #F0F6FC; letter-spacing: -0.5px; margin: 0 0 4px 0;">R$ {{ number_format($gastosMes, 2, ',', '.') }}</p>
                        <span style="font-size: 10px; color: #F0F6FC;">Compras no mês</span>
                        <div style="display: flex; align-items: center; gap: 4px; margin-top: 4px;">
                            @if($varGastos > 0)
                            <span style="color: #FCA5A5; font-size: 11px; font-weight: 600;">▲ {{ $varGastos }}%</span>
                            @elseif($varGastos < 0)
                                <span style="color: #6EE7B7; font-size: 11px; font-weight: 600;">▼ {{ abs($varGastos) }}%</span>
                                @else
                                <span style="color: #8B949E; font-size: 11px;">= 0%</span>
                                @endif
                                <span style="color: #6B7280; font-size: 10px;">vs mês anterior</span>
                        </div>
                    </div>
                    <div style="width: 36px; height: 36px; background: #EF4444; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 18px;">📉</div>
                </div>
            </div>

            <!-- LUCRO -->
            <div style="background: #1F2937; border-radius: 12px; padding: 18px; border: 1px solid #374151; box-shadow: 0 1px 2px rgba(0,0,0,0.3); min-height: 110px;">
                <div style="display: flex; justify-content: space-between; align-items: start;">
                    <div>
                        <p style="font-size: 10px; font-weight: 600; color: #10b981; text-transform: uppercase; letter-spacing: 1.5px; margin: 0 0 8px 0;">💎 Faturamento Líquido</p>
                        <p style="font-size: 26px; font-weight: 700; color: #F0F6FC; letter-spacing: -0.5px; margin: 0 0 4px 0;">R$ {{ number_format($lucroMes, 2, ',', '.') }}</p>
                        <span style="font-size: 10px; color: {{ $lucroMes >= 0 ? '#10b981' : '#F87171' }};">{{ $margem }}% margem</span>
                        <div style="display: flex; align-items: center; gap: 4px; margin-top: 4px;">
                            @if($varLucro > 0)
                            <span style="color: #6EE7B7; font-size: 11px; font-weight: 600;">▲ {{ $varLucro }}%</span>
                            @elseif($varLucro < 0)
                                <span style="color: #FCA5A5; font-size: 11px; font-weight: 600;">▼ {{ abs($varLucro) }}%</span>
                                @else
                                <span style="color: #8B949E; font-size: 11px;">= 0%</span>
                                @endif
                                <span style="color: #6B7280; font-size: 10px;">vs mês anterior</span>
                        </div>
                    </div>
                    <div style="width: 36px; height: 36px; background: {{ $lucroMes >= 0 ? '#10B981' : '#EF4444' }}; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 18px;">💎</div>
                </div>
            </div>
        </div>

        <!-- ============ LINHA 2: SAÍDAS + ESTOQUE + TICKET ============ -->
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 14px; margin-bottom: 14px;">

            <!-- SAÍDAS COM BARRA -->
            <div style="background: #1F2937; border-radius: 10px; border: 1px solid #374151; padding: 16px; box-shadow: 0 1px 2px rgba(0,0,0,0.3); min-height: 110px;">
                <p style="font-size: 10px; font-weight: 600; color: #EF4444; text-transform: uppercase; letter-spacing: 1.5px; margin: 0 0 8px 0;">📤 Saídas de Produtos</p>
                <p style="font-size: 22px; font-weight: 800; color: #F9FAFB; margin: 0 0 10px 0;">R$ {{ number_format($saidasMes, 2, ',', '.') }} <span style="font-size: 11px; font-weight: 400; color: #6B7280;">total</span></p>
                @if($saidasMes > 0)
                <div style="height: 8px; background: #374151; border-radius: 4px; margin-bottom: 12px; display: flex; overflow: hidden;">
                    @if($saidasInstalacao > 0)<div style="width: {{ round(($saidasInstalacao/$saidasMes)*100) }}%; height: 100%; background: #60A5FA;"></div>@endif
                    @if($saidasReparo > 0)<div style="width: {{ round(($saidasReparo/$saidasMes)*100) }}%; height: 100%; background: #D1D5DB;"></div>@endif
                    @if($saidasPerda > 0)<div style="width: {{ round(($saidasPerda/$saidasMes)*100) }}%; height: 100%; background: #EF4444;"></div>@endif
                </div>
                <div style="display: flex; flex-direction: column; gap: 6px;">
                    <div style="display: flex; justify-content: space-between; align-items: center;"><span style="font-size: 11px; color: #F9FAFB;">🔧 Instalação</span><span style="font-size: 11px; color: #D1D5DB;">R$ {{ number_format($saidasInstalacao, 2, ',', '.') }}</span></div>
                    <div style="height: 4px; background: #374151; border-radius: 2px; overflow: hidden;">
                        <div style="width: {{ round(($saidasInstalacao/($saidasMes ?: 1))*100) }}%; height: 100%; background: #F9FAFB;"></div>
                    </div>
                    <div style="display: flex; justify-content: space-between; align-items: center;"><span style="font-size: 11px; color: #F9FAFB;">🔨 Reparo</span><span style="font-size: 11px; color: #D1D5DB;">R$ {{ number_format($saidasReparo, 2, ',', '.') }}</span></div>
                    <div style="height: 4px; background: #374151; border-radius: 2px; overflow: hidden;">
                        <div style="width: {{ round(($saidasReparo/($saidasMes ?: 1))*100) }}%; height: 100%; background: #F9FAFB;"></div>
                    </div>
                    <div style="display: flex; justify-content: space-between; align-items: center;"><span style="font-size: 11px; color: #F9FAFB;">🗑️ Perda</span><span style="font-size: 11px; color: #D1D5DB;">R$ {{ number_format($saidasPerda, 2, ',', '.') }}</span></div>
                    <div style="height: 4px; background: #374151; border-radius: 2px; overflow: hidden;">
                        <div style="width: {{ round(($saidasPerda/($saidasMes ?: 1))*100) }}%; height: 100%; background: #F9FAFB;"></div>
                    </div>
                </div>
                @else
                <p style="font-size: 11px; color: #6B7280; text-align: center;">Nenhuma saída este mês</p>
                @endif
            </div>

            <!-- ESTOQUE BAIXO -->
            <div style="background: #1F2937; border-radius: 12px; border: 1px solid #374151; padding: 16px; text-align: center; box-shadow: 0 1px 2px rgba(0,0,0,0.3); min-height: 110px;">
                <div style="width: 40px; height: 40px; background: {{ $produtosBaixo > 0 ? '#1F2937' : '#064E3B' }}; border-radius: 50%; margin: 0 auto 8px; display: flex; align-items: center; justify-content: center; font-size: 18px;">{{ $produtosBaixo > 0 ? '⚠️' : '✅' }}</div>
                <p style="font-size: 10px; font-weight: 600; color: #FBBF24; text-transform: uppercase; letter-spacing: 1.5px; margin: 0 0 8px 0;">Estoque Baixo</p>
                <p style="font-size: 28px; font-weight: 800; color: {{ $produtosBaixo > 0 ? '#F9FAFB' : '#10B981' }}; margin: 4px 0;">{{ $produtosBaixo }}</p>
                <span style="font-size: 10px; color: #6B7280;">itens críticos</span>
            </div>

            <!-- TICKET MÉDIO -->
            <div style="background: #1F2937; border-radius: 12px; border: 1px solid #374151; padding: 16px; text-align: center; box-shadow: 0 1px 2px rgba(0,0,0,0.3); min-height: 110px;">
                <div style="width: 40px; height: 40px; background: #1F2937; border-radius: 50%; margin: 0 auto 8px; display: flex; align-items: center; justify-content: center; font-size: 18px;">🎫</div>
                <p style="font-size: 10px; font-weight: 600; color: #60A5FA; text-transform: uppercase; letter-spacing: 1.5px; margin: 0 0 8px 0;">Ticket Médio</p>
                <p style="font-size: 28px; font-weight: 800; color: #F9FAFB; margin: 4px 0;">R$ {{ number_format($ticketMedio, 2, ',', '.') }}</p>
                <span style="font-size: 10px; color: #6B7280;">por cliente</span>
            </div>
        </div>

        <!-- GRÁFICOS -->
        <style>
            @media (max-width: 768px) {
                #graficos-grid {
                    grid-template-columns: 1fr !important;
                }

                #listas-grid {
                    grid-template-columns: 1fr !important;
                }
            }
        </style>

        <div id="graficos-grid" style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-bottom: 14px;">
            <div style="background: #1F2937; border-radius: 12px; border: 1px solid #374151; padding: 16px; box-shadow: 0 1px 2px rgba(0,0,0,0.3);">
                <h3 style="font-size: 12px; font-weight: 700; color: #F9FAFB; margin: 0 0 12px 0;">📊 Receitas vs Gastos</h3>
                <div style="height: 240px; padding-bottom: 10px;"><canvas id="chartComparativo"></canvas></div>
            </div>
            <div style="background: #1F2937; border-radius: 12px; border: 1px solid #374151; padding: 16px; box-shadow: 0 1px 2px rgba(0,0,0,0.3);">
                <h3 style="font-size: 12px; font-weight: 700; color: #F9FAFB; margin: 0 0 12px 0;">📅 Receitas por Dia</h3>
                <div style="height: 240px; padding-bottom: 10px;"><canvas id="chartReceitasDia"></canvas></div>
            </div>
        </div>

        <!-- TOP 5 + ALERTAS -->
        <div id="listas-grid" style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px;">
            <div style="background: #1F2937; border-radius: 12px; border: 1px solid #374151; padding: 16px; box-shadow: 0 1px 2px rgba(0,0,0,0.3);">
                <h3 style="font-size: 12px; font-weight: 700; color: #F9FAFB; margin: 0 0 12px 0;">🏆 Top 5 Produtos</h3>
                @php $top5 = \App\Models\StockMovement::where('type','out')->selectRaw('product_id, SUM(quantity) as total')->groupBy('product_id')->orderByDesc('total')->take(5)->with('product')->get(); @endphp
                @forelse($top5 as $k => $item)
                <div style="display: flex; justify-content: space-between; padding: 8px 0; border-bottom: 1px solid #374151;">
                    <span style="font-size: 12px; color: #D1D5DB;">#{{ $k+1 }} {{ $item->product->name ?? '-' }}</span>
                    <span style="font-size: 12px; font-weight: 700; color: #F9FAFB;">{{ $item->total }}</span>
                </div>
                @empty
                <p style="font-size: 12px; color: #6B7280;">Nenhuma saída.</p>
                @endforelse
            </div>
            <div style="background: #1F2937; border-radius: 12px; border: 1px solid #374151; padding: 16px; box-shadow: 0 1px 2px rgba(0,0,0,0.3);">
                <h3 style="font-size: 12px; font-weight: 700; color: #F9FAFB; margin: 0 0 12px 0;">⚠️ Alertas</h3>
                @if($alertas && $alertas->count() > 0)
                @foreach($alertas->take(6) as $p)
                <div style="display: flex; justify-content: space-between; padding: 8px 0; border-bottom: 1px solid #374151;">
                    <span style="font-size: 12px; color: #D1D5DB;">{{ $p->name }}</span>
                    <span style="padding: 2px 8px; border-radius: 12px; font-size: 10px; font-weight: 700; {{ $p->current_stock == 0 ? 'background: #7F1D1D; color: #FCA5A5;' : 'background: #78350F; color: #FDE68A;' }}">{{ $p->current_stock }} {{ $p->unit }}</span>
                </div>
                @endforeach
                @else
                <p style="font-size: 12px; color: #10B981;">✅ Tudo em ordem</p>
                @endif
            </div>
        </div>

        @endif
    </div>
</div>

@if(auth()->user()->role === 'admin')
<script>
    var labels1 = @json(array_keys($gastosMensais));
    var dataR = @json(array_values($receitasMensais));
    var dataG = @json(array_values($gastosMensais));
    var labels2 = @json($labelsDias);
    var dataD = @json($receitasPorDia);

    new Chart(document.getElementById('chartComparativo'), {
        type: 'bar',
        data: {
            labels: labels1,
            datasets: [{
                    label: 'Receitas',
                    data: dataR,
                    backgroundColor: '#10B981'
                },
                {
                    label: 'Gastos',
                    data: dataG,
                    backgroundColor: '#EF4444'
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false
        }
    });

    new Chart(document.getElementById('chartReceitasDia'), {
        type: 'bar',
        data: {
            labels: labels2,
            datasets: [{
                label: 'Receitas',
                data: dataD,
                backgroundColor: '#60A5FA'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false
        }
    });
</script>
@endif
@endsection