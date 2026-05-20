@extends('layouts.app')

@section('title', 'Editar Despesa')

@section('content')
<div style="background: #0D1117; min-height: 100vh; padding: 20px;">
    <div class="glass-card" style="max-width: 600px; margin: 0 auto; padding: 24px;">
        <h2 style="font-size: 20px; font-weight: 700; color: #F0F6FC; margin-bottom: 20px;">✏️ Editar Despesa</h2>

        <form action="{{ route('expenses.update', $expense) }}" method="POST">
            @csrf
            @method('PUT')

            <div style="margin-bottom: 16px;">
                <label style="display: block; font-size: 12px; color: #8B949E; margin-bottom: 6px;">Descrição *</label>
                <input type="text" name="description" value="{{ old('description', $expense->description) }}" required style="width: 100%; padding: 10px; background: #0D1117; border: 1px solid #2D3548; border-radius: 8px; color: #F0F6FC;">
            </div>

            <div style="margin-bottom: 16px;">
                <label style="display: block; font-size: 12px; color: #8B949E; margin-bottom: 6px;">Valor (R$) *</label>
                <input type="number" step="0.01" name="amount" value="{{ old('amount', $expense->amount) }}" required style="width: 100%; padding: 10px; background: #0D1117; border: 1px solid #2D3548; border-radius: 8px; color: #F0F6FC;">
            </div>

            <div style="margin-bottom: 16px;">
                <label style="display: block; font-size: 12px; color: #8B949E; margin-bottom: 6px;">Data *</label>
                <input type="date" name="date" value="{{ old('date', $expense->date->format('Y-m-d')) }}" required style="width: 100%; padding: 10px; background: #0D1117; border: 1px solid #2D3548; border-radius: 8px; color: #F0F6FC;">
            </div>

            <div style="margin-bottom: 16px;">
                <label style="display: block; font-size: 12px; color: #8B949E; margin-bottom: 6px;">Categoria *</label>
                <select name="category" required style="width: 100%; padding: 10px; background: #0D1117; border: 1px solid #2D3548; border-radius: 8px; color: #F0F6FC;">
                    <option value="Aluguel" {{ $expense->category == 'Aluguel' ? 'selected' : '' }}>Aluguel</option>
                    <option value="Salários" {{ $expense->category == 'Salários' ? 'selected' : '' }}>Salários</option>
                    <option value="Energia" {{ $expense->category == 'Energia' ? 'selected' : '' }}>Energia</option>
                    <option value="Internet" {{ $expense->category == 'Internet' ? 'selected' : '' }}>Internet</option>
                    <option value="Manutenção" {{ $expense->category == 'Manutenção' ? 'selected' : '' }}>Manutenção</option>
                    <option value="Outros" {{ $expense->category == 'Outros' ? 'selected' : '' }}>Outros</option>
                </select>
            </div>

            <div style="margin-bottom: 24px;">
                <label style="display: block; font-size: 12px; color: #8B949E; margin-bottom: 6px;">Observação</label>
                <textarea name="note" rows="3" style="width: 100%; padding: 10px; background: #0D1117; border: 1px solid #2D3548; border-radius: 8px; color: #F0F6FC;">{{ old('note', $expense->note) }}</textarea>
            </div>

            <div style="display: flex; gap: 12px;">
                <button type="submit" style="background: #58A6FF; color: white; padding: 10px 20px; border-radius: 8px; border: none; font-weight: 600;">Atualizar</button>
                <a href="{{ route('expenses.index') }}" style="background: #374151; color: white; padding: 10px 20px; border-radius: 8px; text-decoration: none;">Cancelar</a>
            </div>
        </form>
    </div>
</div>
@endsection