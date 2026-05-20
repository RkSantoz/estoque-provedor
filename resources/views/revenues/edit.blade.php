@extends('layouts.app')

@section('title', 'Editar Receita')

@section('content')
<div style="background: #0D1117; min-height: 100vh; padding: 20px 24px; max-width: 500px; margin: 0 auto;">

    <div style="margin-bottom: 20px;">
        <h2 style="font-size: 20px; font-weight: 700; color: #F0F6FC; margin: 0;">Editar Receita</h2>
        <p style="font-size: 13px; color: #8B949E; margin: 2px 0 0 0;">Altere os dados da receita</p>
    </div>

    @if($errors->any())
        <div style="background: #7F1D1D; color: #FECACA; padding: 12px 16px; border-radius: 8px; margin-bottom: 16px; font-size: 13px;">
            @foreach($errors->all() as $error)
                <p style="margin: 0;">{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('revenues.update', $revenue->id) }}" method="POST" style="background: #1A1F2E; border-radius: 12px; border: 1px solid #2D3548; padding: 24px;">
        @csrf
        @method('PUT')
        
        <div style="margin-bottom: 16px;">
            <label style="display: block; font-size: 12px; font-weight: 600; color: #8B949E; margin-bottom: 4px;">Descrição</label>
            <input type="text" name="description" value="{{ old('description', $revenue->description) }}" required 
                   style="width: 100%; padding: 10px 12px; background: #0D1117; border: 1px solid #2D3548; border-radius: 8px; font-size: 13px; color: #F0F6FC; outline: none; box-sizing: border-box;"
                   placeholder="Ex: Instalação cliente João">
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-bottom: 16px;">
            <div>
                <label style="display: block; font-size: 12px; font-weight: 600; color: #8B949E; margin-bottom: 4px;">Valor (R$)</label>
                <input type="number" name="amount" value="{{ old('amount', $revenue->amount) }}" required step="0.01" min="0"
                       style="width: 100%; padding: 10px 12px; background: #0D1117; border: 1px solid #2D3548; border-radius: 8px; font-size: 13px; color: #F0F6FC; outline: none; box-sizing: border-box;"
                       placeholder="150,00">
            </div>
            <div>
                <label style="display: block; font-size: 12px; font-weight: 600; color: #8B949E; margin-bottom: 4px;">Quantidade</label>
                <input type="number" name="quantity" value="{{ old('quantity', $revenue->quantity ?? 1) }}" required min="1"
                       style="width: 100%; padding: 10px 12px; background: #0D1117; border: 1px solid #2D3548; border-radius: 8px; font-size: 13px; color: #F0F6FC; outline: none; box-sizing: border-box;">
            </div>
        </div>

        <div style="margin-bottom: 24px;">
            <label style="display: block; font-size: 12px; font-weight: 600; color: #8B949E; margin-bottom: 4px;">Data</label>
            <input type="date" name="date" value="{{ old('date', $revenue->date->format('Y-m-d')) }}" required 
                   style="width: 100%; padding: 10px 12px; background: #0D1117; border: 1px solid #2D3548; border-radius: 8px; font-size: 13px; color: #F0F6FC; outline: none; box-sizing: border-box;">
        </div>

        <div style="display: flex; gap: 10px; flex-wrap: wrap;">
            <button type="submit" 
                    style="background-color: #3B82F6; color: white; padding: 10px 24px; border-radius: 8px; border: none; font-size: 13px; font-weight: 600; cursor: pointer;">
                Atualizar Receita
            </button>
            <a href="{{ route('revenues.index') }}" 
               style="background-color: #161B22; color: #F0F6FC; padding: 10px 24px; border-radius: 8px; text-decoration: none; font-size: 13px; font-weight: 500; border: 1px solid #2D3548;">
                Cancelar
            </a>
        </div>
    </form>
</div>
@endsection