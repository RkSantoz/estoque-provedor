@extends('layouts.app')

@section('title', 'Despesas')

@section('content')
<div style="background: #0D1117; min-height: 100vh;">

    <!-- TOP BAR -->
    <div style="background: #1A1F2E; border: 1px solid #2D3548; border-radius: 10px; padding: 16px 24px; display: flex; justify-content: space-between; align-items: center; margin: 16px 20px 0 20px;">
        <div style="display: flex; align-items: center; gap: 14px;">
            <div style="width: 36px; height: 36px; background: #EF4444; border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 16px;">📉</div>
            <div>
                <h2 style="font-size: 18px; font-weight: 600; color: #F0F6FC; margin: 0;">Despesas</h2>
                <p style="font-size: 12px; color: #8B949E; margin: 0;">Controle de gastos operacionais</p>
            </div>
        </div>
        <a href="{{ route('expenses.create') }}" class="btn-primary">+ Nova Despesa</a>
    </div>

    <div style="padding: 20px 24px;">

        <!-- FILTRO -->
        <div style="background: #1A1F2E; border: 1px solid #2D3548; border-radius: 10px; padding: 16px 20px; margin-bottom: 16px;">
            <form method="GET" action="{{ route('expenses.index') }}" style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
                <span style="font-size: 12px; font-weight: 600; color: #8B949E;">Período:</span>
                <select name="month" style="padding: 8px 12px; background: #0D1117; border: 1px solid #2D3548; border-radius: 8px; font-size: 13px; color: #F0F6FC;">
                    @foreach(['Jan','Fev','Mar','Abr','Mai','Jun','Jul','Ago','Set','Out','Nov','Dez'] as $i => $mes)
                    <option value="{{ $i + 1 }}" {{ ($month ?? now()->month) == $i + 1 ? 'selected' : '' }}>{{ $mes }}</option>
                    @endforeach
                </select>
                <select name="year" style="padding: 8px 12px; background: #0D1117; border: 1px solid #2D3548; border-radius: 8px; font-size: 13px; color: #F0F6FC;">
                    @for($y = now()->year - 2; $y <= now()->year; $y++)
                        <option value="{{ $y }}" {{ ($year ?? now()->year) == $y ? 'selected' : '' }}>{{ $y }}</option>
                    @endfor
                </select>
                <button type="submit" style="background: #58A6FF; color: white; padding: 8px 16px; border-radius: 8px; border: none; font-size: 12px; font-weight: 600; cursor: pointer;">Filtrar</button>
            </form>
        </div>

        <!-- CARDS -->
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(160px, 1fr)); gap: 14px; margin-bottom: 16px;">
            <div style="background: #1A1F2E; border: 1px solid #2D3548; border-radius: 10px; padding: 16px; display: flex; flex-direction: column; justify-content: center; min-height: 80px;">
                <p style="font-size: 10px; font-weight: 600; color: #8B949E; text-transform: uppercase; margin: 0;">Total do Mês</p>
                <p style="font-size: 22px; font-weight: 700; color: #EF4444; margin: 4px 0 0 0;">R$ {{ number_format($total ?? 0, 2, ',', '.') }}</p>
            </div>
            <div style="background: #1A1F2E; border: 1px solid #2D3548; border-radius: 10px; padding: 16px; display: flex; flex-direction: column; justify-content: center; min-height: 80px;">
                <p style="font-size: 10px; font-weight: 600; color: #8B949E; text-transform: uppercase; margin: 0;">Total Hoje</p>
                <p style="font-size: 22px; font-weight: 700; color: #58A6FF; margin: 4px 0 0 0;">R$ {{ number_format($expenses->filter(fn($e) => $e->date->isToday())->sum('amount') ?? 0, 2, ',', '.') }}</p>
            </div>
            <div style="background: #1A1F2E; border: 1px solid #2D3548; border-radius: 10px; padding: 16px; display: flex; flex-direction: column; justify-content: center; min-height: 80px;">
                <p style="font-size: 10px; font-weight: 600; color: #8B949E; text-transform: uppercase; margin: 0;">Quantidade</p>
                <p style="font-size: 22px; font-weight: 700; color: #FBBF24; margin: 4px 0 0 0;">{{ $expenses->count() }}</p>
            </div>
        </div>

        <!-- TABELA -->
        <div style="background: #1A1F2E; border-radius: 10px; border: 1px solid #2D3548; overflow: hidden;">
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="background-color: #161B22; border-bottom: 1px solid #2D3548;">
                        <th style="padding: 12px 16px; text-align: left; font-size: 11px; font-weight: 600; color: #8B949E; text-transform: uppercase;">Data</th>
                        <th style="padding: 12px 16px; text-align: left; font-size: 11px; font-weight: 600; color: #8B949E; text-transform: uppercase;">Descrição</th>
                        <th style="padding: 12px 16px; text-align: left; font-size: 11px; font-weight: 600; color: #8B949E; text-transform: uppercase;">Categoria</th>
                        <th style="padding: 12px 16px; text-align: left; font-size: 11px; font-weight: 600; color: #8B949E; text-transform: uppercase;">Valor</th>
                        <th style="padding: 12px 16px; text-align: center; font-size: 11px; font-weight: 600; color: #8B949E; text-transform: uppercase;">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($expenses as $expense)
                    <tr style="border-bottom: 1px solid #21262D;"
                        onmouseover="this.style.backgroundColor='#161B22'" onmouseout="this.style.backgroundColor='transparent'">
                        <td style="padding: 12px 16px; font-size: 13px; color: #8B949E;">{{ $expense->date->format('d/m/Y') }}</td>
                        <td style="padding: 12px 16px; font-size: 13px; font-weight: 500; color: #F0F6FC;">{{ $expense->description }}</td>
                        <td style="padding: 12px 16px; font-size: 13px; color: #8B949E;">{{ $expense->category }}</td>
                        <td style="padding: 12px 16px; font-size: 13px; font-weight: 600; color: #FCA5A5;">R$ {{ number_format($expense->amount, 2, ',', '.') }}</td>
                        <td style="padding: 12px 16px;">
                            <div style="display: flex; gap: 6px; justify-content: center;">
                                <a href="{{ route('expenses.edit', $expense->id) }}"
                                    style="display: inline-flex; align-items: center; justify-content: center; width: 32px; height: 32px; border-radius: 8px; border: 1px solid #2D3548; color: #8B949E;">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7" />
                                        <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z" />
                                    </svg>
                                </a>
                                <form action="{{ route('expenses.destroy', $expense->id) }}" method="POST" onsubmit="return confirm('Remover despesa?')" style="margin: 0;">
                                    @csrf @method('DELETE')
                                    <button type="submit" style="display: inline-flex; align-items: center; justify-content: center; width: 32px; height: 32px; border-radius: 8px; border: 1px solid #2D3548; color: #8B949E; background: transparent; cursor: pointer;">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <polyline points="3 6 5 6 21 6" />
                                            <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2" />
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" style="padding: 40px; text-align: center; color: #8B949E; font-size: 14px;">Nenhuma despesa cadastrada</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
</div>
@endsection