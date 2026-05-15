@extends('layouts.app')

@section('title', 'Sugestões de Compra')

@section('content')
<div style="background: #0D1117; min-height: 100vh;">

    <!-- TOP BAR -->
    <div style="background: #1A1F2E; border: 1px solid #2D3548; border-radius: 10px; padding: 16px 24px; display: flex; justify-content: space-between; align-items: center; margin: 16px 20px 0 20px;">
        <div style="display: flex; align-items: center; gap: 14px;">
            <div style="width: 36px; height: 36px; background: #58A6FF; border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 16px;">💡</div>
            <div>
                <h2 style="font-size: 18px; font-weight: 600; color: #F0F6FC; margin: 0;">Sugestões de Compra</h2>
                <p style="font-size: 12px; color: #8B949E; margin: 0;">Produtos que precisam ser repostos</p>
            </div>
        </div>
        @if($sugestoes->count() > 0)
        <button onclick="window.print()" class="btn-primary">🖨️ Imprimir</button>
        @endif
    </div>

    <div style="padding: 20px 24px;">

        <!-- CARDS -->
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 12px; margin-bottom: 16px;">
            <div style="background: #1A1F2E; border: 1px solid #2D3548; border-radius: 10px; padding: 16px;">
                <p style="font-size: 10px; font-weight: 600; color: #8B949E; text-transform: uppercase; margin: 0;">Itens</p>
                <p style="font-size: 24px; font-weight: 700; color: #F0F6FC; margin: 4px 0 0 0;">{{ $sugestoes->count() }}</p>
            </div>
            <div style="background: #1A1F2E; border: 1px solid #2D3548; border-radius: 10px; padding: 16px;">
                <p style="font-size: 10px; font-weight: 600; color: #8B949E; text-transform: uppercase; margin: 0;">Unidades</p>
                <p style="font-size: 24px; font-weight: 700; color: #FBBF24; margin: 4px 0 0 0;">{{ $totalComprar }}</p>
            </div>
            <div style="background: #1A1F2E; border: 1px solid #2D3548; border-radius: 10px; padding: 16px;">
                <p style="font-size: 10px; font-weight: 600; color: #8B949E; text-transform: uppercase; margin: 0;">Valor Estimado</p>
                <p style="font-size: 24px; font-weight: 700; color: #6EE7B7; margin: 4px 0 0 0;">R$ {{ number_format($valorEstimado, 2, ',', '.') }}</p>
            </div>
        </div>

        <!-- TABELA -->
        <div class="table-responsive" style="background: #1A1F2E; border-radius: 10px; border: 1px solid #2D3548; overflow: hidden;">
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="background-color: #161B22; border-bottom: 1px solid #2D3548;">
                        <th style="padding: 10px 12px; text-align: left; font-size: 10px; font-weight: 600; color: #8B949E; text-transform: uppercase;">Produto</th>
                        <th style="padding: 10px 12px; text-align: left; font-size: 10px; font-weight: 600; color: #8B949E; text-transform: uppercase;">Estoque</th>
                        <th style="padding: 10px 12px; text-align: left; font-size: 10px; font-weight: 600; color: #8B949E; text-transform: uppercase;">Mínimo</th>
                        <th style="padding: 10px 12px; text-align: left; font-size: 10px; font-weight: 600; color: #8B949E; text-transform: uppercase;">Ideal</th>
                        <th style="padding: 10px 12px; text-align: left; font-size: 10px; font-weight: 600; color: #8B949E; text-transform: uppercase;">Comprar</th>
                        <th style="padding: 10px 12px; text-align: left; font-size: 10px; font-weight: 600; color: #8B949E; text-transform: uppercase;">Custo Méd.</th>
                        <th style="padding: 10px 12px; text-align: left; font-size: 10px; font-weight: 600; color: #8B949E; text-transform: uppercase;">Valor Total</th>
                        <th style="padding: 10px 12px; text-align: left; font-size: 10px; font-weight: 600; color: #8B949E; text-transform: uppercase;">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($sugestoes as $p)
                    <tr style="border-bottom: 1px solid #21262D;"
                        onmouseover="this.style.backgroundColor='#161B22'" onmouseout="this.style.backgroundColor='transparent'">
                        <td data-label="Produto" style="padding: 10px 12px; font-size: 12px; font-weight: 500; color: #F0F6FC;">{{ $p->name }}</td>
                        <td data-label="Estoque" style="padding: 10px 12px; font-size: 12px; color: #8B949E;">{{ $p->current_stock }}</td>
                        <td data-label="Mínimo" style="padding: 10px 12px; font-size: 12px; color: #8B949E;">{{ $p->min_stock }}</td>
                        <td data-label="Ideal" style="padding: 10px 12px; font-size: 12px; color: #8B949E;">{{ $p->ideal_stock }}</td>
                        <td data-label="Comprar" style="padding: 10px 12px; font-size: 12px; font-weight: 600; color: #58A6FF;">{{ $p->sugerido }} un</td>
                        <td data-label="Custo Médio" style="padding: 10px 12px; font-size: 12px; color: #8B949E;">R$ {{ number_format($p->cost_average, 2, ',', '.') }}</td>
                        <td data-label="Valor Total" style="padding: 10px 12px; font-size: 12px; font-weight: 500; color: #F0F6FC;">R$ {{ number_format($p->sugerido * $p->cost_average, 2, ',', '.') }}</td>
                        <td data-label="Status" style="padding: 10px 12px;">
                            <span style="padding: 3px 8px; border-radius: 20px; font-size: 10px; font-weight: 600; {{ $p->urgente ? 'background-color: #7F1D1D; color: #FCA5A5;' : 'background-color: #78350F; color: #FDE68A;' }}">
                                {{ $p->urgente ? '🔴 Urgente' : '🟡 Repor' }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" style="padding: 40px; text-align: center; color: #6EE7B7; font-size: 14px;">✅ Todos os produtos estão com estoque adequado!</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
</div>
@endsection