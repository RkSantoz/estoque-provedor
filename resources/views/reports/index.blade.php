@extends('layouts.app')

@section('title', 'Relatórios')

@section('content')
<div style="background: #0D1117; min-height: 100vh;">

    <!-- TOP BAR -->
    <div style="background: #1A1F2E; border: 1px solid #2D3548; border-radius: 10px; padding: 16px 24px; display: flex; justify-content: space-between; align-items: center; margin: 16px 20px 0 20px;">
        <div style="display: flex; align-items: center; gap: 14px;">
            <div style="width: 36px; height: 36px; background: #58A6FF; border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 16px;">📈</div>
            <div>
                <h2 style="font-size: 18px; font-weight: 600; color: #F0F6FC; margin: 0;">Relatórios</h2>
                <p style="font-size: 12px; color: #8B949E; margin: 0;">Extrato detalhado de movimentações</p>
            </div>
        </div>
    </div>

    <div style="padding: 20px 24px;">

        <!-- FILTROS + BOTÕES (existentes + novos) -->
        <div style="background: #1A1F2E; border: 1px solid #2D3548; border-radius: 10px; padding: 20px; margin-bottom: 16px;">
            <form method="GET" action="{{ route('reports.index') }}">
                <div style="display: flex; gap: 12px; align-items: flex-end; flex-wrap: wrap;">
                    <div>
                        <label style="display: block; font-size: 11px; font-weight: 600; color: #8B949E; margin-bottom: 4px;">Data Inicial</label>
                        <input type="date" name="data_inicial" value="{{ $dataInicial ?? date('Y-m-01') }}" style="padding: 8px 12px; background: #0D1117; border: 1px solid #2D3548; border-radius: 8px; font-size: 13px; color: #F0F6FC; outline: none;">
                    </div>
                    <div>
                        <label style="display: block; font-size: 11px; font-weight: 600; color: #8B949E; margin-bottom: 4px;">Data Final</label>
                        <input type="date" name="data_final" value="{{ $dataFinal ?? date('Y-m-t') }}" style="padding: 8px 12px; background: #0D1117; border: 1px solid #2D3548; border-radius: 8px; font-size: 13px; color: #F0F6FC; outline: none;">
                    </div>
                    <div>
                        <label style="display: block; font-size: 11px; font-weight: 600; color: #8B949E; margin-bottom: 4px;">Tipo</label>
                        <select name="tipo" style="padding: 8px 12px; background: #0D1117; border: 1px solid #2D3548; border-radius: 8px; font-size: 13px; color: #F0F6FC;">
                            <option value="todos" {{ ($tipo ?? 'todos') == 'todos' ? 'selected' : '' }}>Todos</option>
                            <option value="in" {{ ($tipo ?? '') == 'in' ? 'selected' : '' }}>Entradas</option>
                            <option value="out" {{ ($tipo ?? '') == 'out' ? 'selected' : '' }}>Saídas</option>
                        </select>
                    </div>
                    <button type="submit" style="background: #58A6FF; color: white; padding: 9px 20px; border-radius: 8px; border: none; font-size: 13px; font-weight: 600; cursor: pointer;">Filtrar</button>
                </div>

                <!-- NOVOS RELATÓRIOS AGRUPADOS EM CARDS -->
                <div style="margin-top: 24px; padding-top: 16px; border-top: 1px solid #2D3548;">
                    <h3 style="font-size: 14px; font-weight: 600; color: #F0F6FC; margin-bottom: 16px;">📋 Relatórios Gerenciais</h3>
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 16px;">

                        <!-- Card: Produtos Estoque Baixo -->
                        <div style="background: #0D1117; border: 1px solid #2D3548; border-radius: 10px; padding: 14px;">
                            <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 12px;">
                        <span style="font-size: 18px;">📦</span>
                        <span style="font-size: 13px; font-weight: 600; color: #F0F6FC;">Produtos com Estoque Baixo</span>
                    </div>
                    <div style="display: flex; gap: 8px;">
                        <a href="{{ route('relatorios.produtos-baixo.excel') }}" style="flex: 1; text-align: center; background: #238636; color: white; padding: 6px 8px; border-radius: 6px; text-decoration: none; font-size: 11px; font-weight: 500;">📊 Excel</a>
                        <a href="{{ route('relatorios.produtos-baixo.pdf') }}" style="flex: 1; text-align: center; background: #DA3633; color: white; padding: 6px 8px; border-radius: 6px; text-decoration: none; font-size: 11px; font-weight: 500;">📄 PDF</a>
                    </div>
                </div>

                <!-- Card: Receitas do Mês -->
                <div style="background: #0D1117; border: 1px solid #2D3548; border-radius: 10px; padding: 14px;">
                    <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 12px;">
                        <span style="font-size: 18px;">💰</span>
                        <span style="font-size: 13px; font-weight: 600; color: #F0F6FC;">Receitas do Mês</span>
                    </div>
                    <div style="display: flex; gap: 8px;">
                        <a href="{{ route('relatorios.receitas-mes.excel', ['data_inicial' => $dataInicial, 'data_final' => $dataFinal]) }}" style="flex: 1; text-align: center; background: #238636; color: white; padding: 6px 8px; border-radius: 6px; text-decoration: none; font-size: 11px; font-weight: 500;">📊 Excel</a>
                        <a href="{{ route('relatorios.receitas-mes.pdf', ['data_inicial' => $dataInicial, 'data_final' => $dataFinal]) }}" style="flex: 1; text-align: center; background: #DA3633; color: white; padding: 6px 8px; border-radius: 6px; text-decoration: none; font-size: 11px; font-weight: 500;">📄 PDF</a>
                    </div>
                </div>

                <!-- Card: Despesas do Mês -->
                <div style="background: #0D1117; border: 1px solid #2D3548; border-radius: 10px; padding: 14px;">
                    <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 12px;">
                        <span style="font-size: 18px;">🧾</span>
                        <span style="font-size: 13px; font-weight: 600; color: #F0F6FC;">Despesas do Mês</span>
                    </div>
                    <div style="display: flex; gap: 8px;">
                        <a href="{{ route('relatorios.despesas-mes.excel', ['data_inicial' => $dataInicial, 'data_final' => $dataFinal]) }}" style="flex: 1; text-align: center; background: #238636; color: white; padding: 6px 8px; border-radius: 6px; text-decoration: none; font-size: 11px; font-weight: 500;">📊 Excel</a>
                        <a href="{{ route('relatorios.despesas-mes.pdf', ['data_inicial' => $dataInicial, 'data_final' => $dataFinal]) }}" style="flex: 1; text-align: center; background: #DA3633; color: white; padding: 6px 8px; border-radius: 6px; text-decoration: none; font-size: 11px; font-weight: 500;">📄 PDF</a>
                    </div>
                </div>
            </div>
                </div>
            </form>
        </div>

        <!-- CARDS (com fallbacks) -->
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(130px, 1fr)); gap: 10px; margin-bottom: 16px;">
            <div style="background: #1A1F2E; border: 1px solid #2D3548; border-radius: 10px; padding: 16px;">
                <p style="font-size: 10px; font-weight: 600; color: #8B949E; text-transform: uppercase; margin: 0;">Registros</p>
                <p style="font-size: 24px; font-weight: 700; color: #F0F6FC; margin: 4px 0 0 0;">{{ $totalRegistros ?? 0 }}</p>
            </div>
            <div style="background: #1A1F2E; border: 1px solid #2D3548; border-radius: 10px; padding: 16px;">
                <p style="font-size: 10px; font-weight: 600; color: #8B949E; text-transform: uppercase; margin: 0;">Entradas</p>
                <p style="font-size: 24px; font-weight: 700; color: #6EE7B7; margin: 4px 0 0 0;">R$ {{ number_format($entradas ?? 0, 2, ',', '.') }}</p>
            </div>
            <div style="background: #1A1F2E; border: 1px solid #2D3548; border-radius: 10px; padding: 16px;">
                <p style="font-size: 10px; font-weight: 600; color: #8B949E; text-transform: uppercase; margin: 0;">Saídas</p>
                <p style="font-size: 24px; font-weight: 700; color: #FCA5A5; margin: 4px 0 0 0;">R$ {{ number_format($saidas ?? 0, 2, ',', '.') }}</p>
            </div>
            <div style="background: #1A1F2E; border: 1px solid #2D3548; border-radius: 10px; padding: 16px;">
                <p style="font-size: 10px; font-weight: 600; color: #8B949E; text-transform: uppercase; margin: 0;">Valor Total</p>
                <p style="font-size: 24px; font-weight: 700; color: #58A6FF; margin: 4px 0 0 0;">R$ {{ number_format($valorTotal ?? 0, 2, ',', '.') }}</p>
            </div>
        </div>

        <!-- TABELA -->
        <div style="background: #1A1F2E; border-radius: 10px; border: 1px solid #2D3548; overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="background-color: #161B22; border-bottom: 1px solid #2D3548;">
                        <th style="padding: 12px 16px; text-align: left; font-size: 11px; font-weight: 600; color: #8B949E;">Data</th>
                        <th style="padding: 12px 16px; text-align: left; font-size: 11px; font-weight: 600; color: #8B949E;">Produto</th>
                        <th style="padding: 12px 16px; text-align: left; font-size: 11px; font-weight: 600; color: #8B949E;">Tipo</th>
                        <th style="padding: 12px 16px; text-align: left; font-size: 11px; font-weight: 600; color: #8B949E;">Qtd.</th>
                        <th style="padding: 12px 16px; text-align: left; font-size: 11px; font-weight: 600; color: #8B949E;">Valor Unit.</th>
                        <th style="padding: 12px 16px; text-align: left; font-size: 11px; font-weight: 600; color: #8B949E;">Valor Total</th>
                        <th style="padding: 12px 16px; text-align: left; font-size: 11px; font-weight: 600; color: #8B949E;">Usuário</th>
                        <th style="padding: 12px 16px; text-align: left; font-size: 11px; font-weight: 600; color: #8B949E;">Obs.</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($movements ?? [] as $movement)
                    <tr style="border-bottom: 1px solid #21262D;"
                        onmouseover="this.style.backgroundColor='#161B22'" onmouseout="this.style.backgroundColor='transparent'">
                        <td style="padding: 12px 16px; font-size: 13px; color: #8B949E;">{{ $movement->date->format('d/m/Y') }}</td>
                        <td style="padding: 12px 16px; font-size: 13px; font-weight: 500; color: #F0F6FC;">{{ $movement->product->name ?? '-' }}</td>
                        <td style="padding: 12px 16px;">
                            @if($movement->type === 'in')
                                <span style="padding: 4px 10px; border-radius: 20px; font-size: 11px; font-weight: 600; background: #064E3B; color: #6EE7B7;">Entrada</span>
                            @else
                                <span style="padding: 4px 10px; border-radius: 20px; font-size: 11px; font-weight: 600; background: #7F1D1D; color: #FCA5A5;">Saída</span>
                            @endif
                        </td>
                        <td style="padding: 12px 16px; font-size: 13px; color: #8B949E;">{{ $movement->quantity }}</td>
                        <td style="padding: 12px 16px; font-size: 13px; color: #8B949E;">R$ {{ number_format($movement->unit_price, 2, ',', '.') }}</td>
                        <td style="padding: 12px 16px; font-size: 13px; color: #F0F6FC;">R$ {{ number_format($movement->total_price, 2, ',', '.') }}</td>
                        <td style="padding: 12px 16px; font-size: 13px; color: #8B949E;">{{ $movement->user->name ?? '-' }}</td>
                        <td style="padding: 12px 16px; font-size: 12px; color: #6B7280;">{{ $movement->note ?? '-' }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" style="padding: 40px; text-align: center; color: #8B949E;">Nenhum registro encontrado</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
</div>
@endsection