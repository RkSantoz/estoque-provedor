@extends('layouts.app')

@section('title', 'Movimentações')

@section('content')
<div style="background: #0D1117; min-height: 100vh;">

    <!-- TOP BAR -->
    <div class="topbar" style="background: #1A1F2E; border: 1px solid #2D3548; border-radius: 10px; padding: 16px 24px; display: flex; justify-content: space-between; align-items: center; margin: 16px 20px 0 20px;">
        <div style="display: flex; align-items: center; gap: 14px;">
            <div style="width: 36px; height: 36px; background: #58A6FF; border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 16px;">🔄</div>
            <div>
                <h2 style="font-size: 18px; font-weight: 600; color: #F0F6FC; margin: 0;">Movimentações</h2>
                <p style="font-size: 12px; color: #8B949E; margin: 0;">Histórico de entradas e saídas de materiais</p>
            </div>
        </div>
        <div style="display: flex; gap: 6px; flex-wrap: wrap;">
            <a href="{{ route('movements.create-in') }}" class="btn-success">+ Entrada</a>
            <a href="{{ route('movements.create-out') }}" class="btn-danger">- Saída</a>
        </div>
    </div>

    <!-- CONTEÚDO -->
    <div style="padding: 20px 24px;">

        <div style="background: #1A1F2E; border-radius: 10px; border: 1px solid #2D3548; overflow: hidden;">
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="background-color: #161B22; border-bottom: 1px solid #2D3548;">
                        <th style="padding: 12px 16px; text-align: left; font-size: 11px; font-weight: 600; color: #8B949E; text-transform: uppercase;">Data</th>
                        <th style="padding: 12px 16px; text-align: left; font-size: 11px; font-weight: 600; color: #8B949E; text-transform: uppercase;">Produto</th>
                        <th style="padding: 12px 16px; text-align: left; font-size: 11px; font-weight: 600; color: #8B949E; text-transform: uppercase;">Tipo</th>
                        <th style="padding: 12px 16px; text-align: left; font-size: 11px; font-weight: 600; color: #8B949E; text-transform: uppercase;">Qtd.</th>
                        @if(auth()->user()->role === 'admin')
                        <th style="padding: 12px 16px; text-align: left; font-size: 11px; font-weight: 600; color: #8B949E; text-transform: uppercase;">Valor Unit.</th>
                        <th style="padding: 12px 16px; text-align: left; font-size: 11px; font-weight: 600; color: #8B949E; text-transform: uppercase;">Total</th>
                        @endif
                        <th style="padding: 12px 16px; text-align: left; font-size: 11px; font-weight: 600; color: #8B949E; text-transform: uppercase;">Usuário</th>
                        <th style="padding: 12px 16px; text-align: left; font-size: 11px; font-weight: 600; color: #8B949E; text-transform: uppercase;">Detalhes</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($movements as $movement)
                    <tr style="border-bottom: 1px solid #21262D;"
                        onmouseover="this.style.backgroundColor='#161B22'" onmouseout="this.style.backgroundColor='transparent'">
                        <td data-label="Data" style="padding: 12px 16px; font-size: 13px; color: #8B949E;">{{ $movement->date->format('d/m/Y') }}</td>
                        <td data-label="Produto" style="padding: 12px 16px; font-size: 13px; font-weight: 500; color: #F0F6FC;">{{ $movement->product->name ?? '-' }}</td>
                        <td data-label="Tipo" style="padding: 12px 16px;">
                            <span style="display: inline-block; padding: 4px 10px; border-radius: 20px; font-size: 11px; font-weight: 600; {{ $movement->type === 'in' ? 'background-color: #064E3B; color: #6EE7B7;' : 'background-color: #7F1D1D; color: #FCA5A5;' }}">
                                {{ $movement->type === 'in' ? 'Entrada' : 'Saída' }}
                            </span>
                        </td>
                        <td data-label="Qtd." style="padding: 12px 16px; font-size: 13px; color: #8B949E;">{{ $movement->quantity }}</td>
                        @if(auth()->user()->role === 'admin')
                        <td data-label="Valor Unit." style="padding: 12px 16px; font-size: 13px; color: #8B949E;">R$ {{ number_format($movement->unit_price, 2, ',', '.') }}</td>
                        <td data-label="Total" style="padding: 12px 16px; font-size: 13px; font-weight: 500; color: #F0F6FC;">R$ {{ number_format($movement->total_price, 2, ',', '.') }}</td>
                        @endif
                        <td data-label="Usuário" style="padding: 12px 16px; font-size: 13px; color: #8B949E;">{{ $movement->user->name ?? '-' }}</td>
                        <td data-label="Detalhes" style="padding: 12px 16px; font-size: 13px; color: #8B949E;">
                            @if($movement->note)
                            <span data-tooltip="{{ $movement->note }}" style="cursor: help;">ℹ️</span>
                            @else
                            -
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" style="text-align: center; padding: 40px; color: #8B949E;">Nenhum movimento encontrado</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
</div>
@endsection