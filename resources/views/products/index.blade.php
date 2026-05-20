@extends('layouts.app')

@section('title', 'Produtos')

@section('content')
<div style="background: #0D1117; min-height: 100vh;">

    <!-- TOP BAR -->
    <div style="background: #1A1F2E; border: 1px solid #2D3548; border-radius: 10px; padding: 16px 24px; display: flex; justify-content: space-between; align-items: center; margin: 16px 20px 0 20px;">
        <div style="display: flex; align-items: center; gap: 14px;">
            <div style="width: 36px; height: 36px; background: #58A6FF; border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 16px;">📦</div>
            <div>
                <h2 style="font-size: 18px; font-weight: 600; color: #F0F6FC; margin: 0;">Produtos</h2>
                <p style="font-size: 12px; color: #8B949E; margin: 0;">Gerencie o catálogo de materiais e limites de estoque</p>
            </div>
        </div>
        @if(auth()->user()->role === 'admin')
        <a href="{{ route('products.create') }}" class="btn-primary">
            + Novo Produto
        </a>
        @endif
    </div>

    <!-- CONTEÚDO -->
    <div style="padding: 20px 24px;">

        <!-- BUSCA -->
        <form method="GET" action="{{ route('products.index') }}" style="margin-bottom: 16px;">
            <div style="display: flex; gap: 8px;">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Buscar por nome..." style="width: 250px; padding: 8px 12px; background:#0D1117; border:1px solid #2D3548; border-radius:8px; color:#F0F6FC; font-size: 13px;">
                <button type="submit" style="background:#58A6FF; padding:8px 16px; border-radius:8px; color: white; border: none; cursor: pointer; font-size: 13px;">Buscar</button>
            </div>
        </form>

        <!-- TABELA -->
        <div class="table-responsive" style="background: #1A1F2E; border-radius: 10px; border: 1px solid #2D3548; overflow: hidden;">
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="background-color: #161B22; border-bottom: 1px solid #2D3548;">
                        <th style="padding: 12px 16px; text-align: left; font-size: 11px; font-weight: 600; color: #8B949E; text-transform: uppercase;">Nome</th>
                        <th style="padding: 12px 16px; text-align: left; font-size: 11px; font-weight: 600; color: #8B949E; text-transform: uppercase;">Estoque</th>
                        <th style="padding: 12px 16px; text-align: left; font-size: 11px; font-weight: 600; color: #8B949E; text-transform: uppercase;">Mínimo</th>
                        <th style="padding: 12px 16px; text-align: left; font-size: 11px; font-weight: 600; color: #8B949E; text-transform: uppercase;">Status</th>
                        @if(auth()->user()->role === 'admin')
                        <th style="padding: 12px 16px; text-align: left; font-size: 11px; font-weight: 600; color: #8B949E; text-transform: uppercase;">Custo Médio</th>
                        <th style="padding: 12px 16px; text-align: left; font-size: 11px; font-weight: 600; color: #8B949E; text-transform: uppercase;">Valor Total</th>
                        @endif
                        <th style="padding: 12px 16px; text-align: center; font-size: 11px; font-weight: 600; color: #8B949E; text-transform: uppercase;">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($products as $product)
                    @php
                    $statusClass = match($product->stock_status) {
                    'critical' => ['bg' => '#7F1D1D', 'text' => '#FCA5A5', 'label' => 'Crítico'],
                    'low' => ['bg' => '#78350F', 'text' => '#FDE68A', 'label' => 'Baixo'],
                    'medium' => ['bg' => '#1E3A5F', 'text' => '#93C5FD', 'label' => 'Médio'],
                    default => ['bg' => '#064E3B', 'text' => '#6EE7B7', 'label' => 'Alto'],
                    };
                    $valorTotal = $product->current_stock * $product->cost_average;
                    @endphp
                    <tr style="border-bottom: 1px solid #21262D;"
                        onmouseover="this.style.backgroundColor='#161B22'" onmouseout="this.style.backgroundColor='transparent'">
                        <td data-label="Nome" style="padding: 12px 16px; font-size: 13px; font-weight: 500; color: #F0F6FC;">{{ $product->name }}</td>
                        <td data-label="Estoque" style="padding: 12px 16px; font-size: 13px; color: #8B949E;">{{ $product->current_stock }}</td>
                        <td data-label="Mínimo" style="padding: 12px 16px; font-size: 13px; color: #8B949E;">{{ $product->min_stock }}</td>
                        <td data-label="Status" style="padding: 12px 16px;">
                            <span style="display: inline-block; padding: 4px 10px; border-radius: 20px; font-size: 11px; font-weight: 600; background-color: {{ $statusClass['bg'] }}; color: {{ $statusClass['text'] }};">
                                {{ $statusClass['label'] }}
                            </span>
                        </td>
                        @if(auth()->user()->role === 'admin')
                        <td data-label="Custo Médio" style="padding: 12px 16px; font-size: 13px; color: #8B949E;">R$ {{ number_format($product->cost_average, 2, ',', '.') }}</td>
                        <td data-label="Valor Total" style="padding: 12px 16px; font-size: 13px; font-weight: 500; color: #F0F6FC;">R$ {{ number_format($valorTotal, 2, ',', '.') }}</td>
                        @endif
                        <td data-label="ações" style="padding: 12px 16px;">
                            <div style="display: flex; gap: 6px; justify-content: center;">
                                @if(auth()->user()->role === 'admin')
                                <a href="{{ route('products.edit', $product->id) }}"
                                    style="display: inline-flex; align-items: center; justify-content: center; width: 32px; height: 32px; border-radius: 8px; border: 1px solid #2D3548; color: #8B949E;">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7" />
                                        <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z" />
                                    </svg>
                                </a>
                                <form action="{{ route('products.destroy', $product->id) }}" method="POST" onsubmit="return confirm('Excluir este produto?')" style="margin: 0;">
                                    @csrf @method('DELETE')
                                    <button type="submit" style="display: inline-flex; align-items: center; justify-content: center; width: 32px; height: 32px; border-radius: 8px; border: 1px solid #2D3548; color: #8B949E; background: transparent; cursor: pointer;">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <polyline points="3 6 5 6 21 6" />
                                            <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2" />
                                        </svg>
                                    </button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" style="padding: 40px; text-align: center; color: #8B949E; font-size: 14px;">Nenhum produto cadastrado</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
</div>
@endsection