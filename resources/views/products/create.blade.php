@extends('layouts.app')

@section('title', 'Novo Produto')

@section('content')
<div style="background: #0D1117; min-height: 100vh; max-width: 560px; padding: 20px 24px;">

    <div style="margin-bottom: 20px;">
        <h2 style="font-size: 22px; font-weight: 700; color: #F0F6FC; margin: 0;">Novo Produto</h2>
        <p style="font-size: 13px; color: #8B949E; margin: 2px 0 0 0;">Cadastre um novo material no estoque</p>
    </div>

    @if($errors->any())
    <div style="background: #7F1D1D; color: #FCA5A5; padding: 12px 16px; border-radius: 8px; margin-bottom: 16px; font-size: 13px;">
        @foreach($errors->all() as $error)
        <p style="margin: 0;">{{ $error }}</p>
        @endforeach
    </div>
    @endif

    <form action="{{ route('products.store') }}" method="POST" onsubmit="var btn = this.querySelector('button[type=submit]'); btn.disabled = true; btn.innerHTML = '⏳ Salvando...';" style="background: #1A1F2E; border-radius: 12px; border: 1px solid #2D3548; padding: 24px;">
        @csrf

        <div style="margin-bottom: 16px;">
            <label style="display: block; font-size: 12px; font-weight: 600; color: #8B949E; margin-bottom: 4px;">Nome do Produto *</label>
            <input type="text" name="name" value="{{ old('name') }}" required
                style="width: 100%; padding: 10px 12px; background: #0D1117; border: 1px solid #2D3548; border-radius: 8px; font-size: 13px; color: #F0F6FC; outline: none; box-sizing: border-box;"
                placeholder="Ex: Conector RJ 45">
        </div>

        <div style="margin-bottom: 16px;">
            <label style="display: block; font-size: 12px; font-weight: 600; color: #8B949E; margin-bottom: 4px;">Unidade *</label>
            <select name="unit" required
                style="width: 100%; padding: 10px 12px; background: #0D1117; border: 1px solid #2D3548; border-radius: 8px; font-size: 13px; color: #F0F6FC; outline: none; box-sizing: border-box;">
                <option value="un" {{ old('unit') == 'un' ? 'selected' : '' }}>Unidade (un)</option>
                <option value="metro" {{ old('unit') == 'metro' ? 'selected' : '' }}>Metro (m)</option>
                <option value="caixa" {{ old('unit') == 'caixa' ? 'selected' : '' }}>Caixa (cx)</option>
                <option value="rolo" {{ old('unit') == 'rolo' ? 'selected' : '' }}>Rolo</option>
                <option value="pc" {{ old('unit') == 'pc' ? 'selected' : '' }}>Peça (pc)</option>
            </select>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-bottom: 16px;">
            <div>
                <label style="display: block; font-size: 12px; font-weight: 600; color: #8B949E; margin-bottom: 4px;">Estoque Mínimo *</label>
                <input type="number" name="min_stock" value="{{ old('min_stock', 10) }}" required min="0"
                    style="width: 100%; padding: 10px 12px; background: #0D1117; border: 1px solid #2D3548; border-radius: 8px; font-size: 13px; color: #F0F6FC; outline: none; box-sizing: border-box;">
            </div>
            <div>
                <label style="display: block; font-size: 12px; font-weight: 600; color: #8B949E; margin-bottom: 4px;">Estoque Ideal *</label>
                <input type="number" name="ideal_stock" value="{{ old('ideal_stock', 30) }}" required min="0"
                    style="width: 100%; padding: 10px 12px; background: #0D1117; border: 1px solid #2D3548; border-radius: 8px; font-size: 13px; color: #F0F6FC; outline: none; box-sizing: border-box;">
            </div>
        </div>

        <div style="margin-bottom: 24px;">
            <label style="display: flex; align-items: center; gap: 8px; cursor: pointer;">
                <input type="checkbox" name="enable_serial" value="1" {{ old('enable_serial') ? 'checked' : '' }}
                    style="width: 16px; height: 16px;">
                <span style="font-size: 13px; color: #D1D5DB;">Ativar controle de número de série/lote</span>
            </label>
        </div>

        <div style="display: flex; gap: 10px;">
            <button type="submit" class="btn-primary">Criar Produto</button>
            <a href="{{ route('products.index') }}"
                style="background-color: #374151; color: #D1D5DB; padding: 10px 24px; border-radius: 8px; text-decoration: none; font-size: 13px; font-weight: 500;">
                Cancelar
            </a>
        </div>
    </form>
</div>
@endsection