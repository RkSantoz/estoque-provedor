@extends('layouts.app')

@section('title', 'Nova Entrada')

@section('content')
<div style="background: #0D1117; min-height: 100vh; max-width: 560px; padding: 20px 24px;">

    <div style="margin-bottom: 20px;">
        <h2 style="font-size: 22px; font-weight: 700; color: #F0F6FC; margin: 0;">Nova Entrada (Compra)</h2>
        <p style="font-size: 13px; color: #8B949E; margin: 2px 0 0 0;">Registre a compra de materiais</p>
    </div>

    @if($errors->any())
    <div style="background: #7F1D1D; color: #FCA5A5; padding: 12px 16px; border-radius: 8px; margin-bottom: 16px; font-size: 13px;">
        @foreach($errors->all() as $error)
        <p style="margin: 0;">{{ $error }}</p>
        @endforeach
    </div>
    @endif

    <form action="{{ route('movements.store') }}" method="POST" onsubmit="var btn = this.querySelector('button[type=submit]'); btn.disabled = true; btn.innerHTML = '⏳ Salvando...';" style="background: #1A1F2E; border-radius: 12px; border: 1px solid #2D3548; padding: 24px;">
        @csrf
        <input type="hidden" name="type" value="in">
        <input type="hidden" name="subtype" value="purchase">

        <div style="margin-bottom: 16px;">
            <label style="display: block; font-size: 12px; font-weight: 600; color: #8B949E; margin-bottom: 4px;">Produto *</label>
            <select name="product_id" required
                style="width: 100%; padding: 10px 12px; background: #0D1117; border: 1px solid #2D3548; border-radius: 8px; font-size: 13px; color: #F0F6FC; outline: none; box-sizing: border-box;">
                <option value="">Selecione...</option>
                @foreach($products as $product)
                <option value="{{ $product->id }}">{{ $product->name }} ({{ $product->current_stock }} {{ $product->unit }})</option>
                @endforeach
            </select>
        </div>

        <div style="margin-bottom: 16px;">
            <label style="display: block; font-size: 12px; font-weight: 600; color: #8B949E; margin-bottom: 4px;">Data *</label>
            <input type="date" name="date" value="{{ date('Y-m-d') }}" required
                style="width: 100%; padding: 10px 12px; background: #0D1117; border: 1px solid #2D3548; border-radius: 8px; font-size: 13px; color: #F0F6FC; outline: none; box-sizing: border-box;">
        </div>

        <div style="margin-bottom: 16px;">
            <label style="display: block; font-size: 12px; font-weight: 600; color: #8B949E; margin-bottom: 4px;">Quantidade *</label>
            <input type="number" name="quantity" id="quantity" min="1" required
                style="width: 100%; padding: 10px 12px; background: #0D1117; border: 1px solid #2D3548; border-radius: 8px; font-size: 13px; color: #F0F6FC; outline: none; box-sizing: border-box;"
                oninput="calcularPeloUnitario()">
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-bottom: 16px;">
            <div>
                <label style="display: block; font-size: 12px; font-weight: 600; color: #8B949E; margin-bottom: 4px;">Valor Unitário (R$)</label>
                <input type="number" name="unit_price" id="unit_price" step="0.01" min="0"
                    style="width: 100%; padding: 10px 12px; background: #0D1117; border: 1px solid #2D3548; border-radius: 8px; font-size: 13px; color: #F0F6FC; outline: none; box-sizing: border-box;"
                    placeholder="Ex: 1,50"
                    oninput="calcularPeloUnitario()">
            </div>
            <div>
                <label style="display: block; font-size: 12px; font-weight: 600; color: #8B949E; margin-bottom: 4px;">Valor Total (R$)</label>
                <input type="number" name="total_price" id="total_price" step="0.01" min="0"
                    style="width: 100%; padding: 10px 12px; background: #0D1117; border: 1px solid #2D3548; border-radius: 8px; font-size: 13px; color: #F0F6FC; outline: none; box-sizing: border-box;"
                    placeholder="Ex: 500,00"
                    oninput="calcularPeloTotal()">
            </div>
        </div>

        <div style="margin-bottom: 16px;">
            <label style="display: block; font-size: 12px; font-weight: 600; color: #8B949E; margin-bottom: 4px;">Fornecedor (opcional)</label>
            <select name="supplier_id"
                style="width: 100%; padding: 10px 12px; background: #0D1117; border: 1px solid #2D3548; border-radius: 8px; font-size: 13px; color: #F0F6FC; outline: none; box-sizing: border-box;">
                <option value="">Não informar</option>
                @foreach($suppliers as $supplier)
                <option value="{{ $supplier->id }}">{{ $supplier->name }}</option>
                @endforeach
            </select>
        </div>

        <div style="margin-bottom: 24px;">
            <label style="display: block; font-size: 12px; font-weight: 600; color: #8B949E; margin-bottom: 4px;">Observação</label>
            <textarea name="note" rows="3"
                style="width: 100%; padding: 10px 12px; background: #0D1117; border: 1px solid #2D3548; border-radius: 8px; font-size: 13px; color: #F0F6FC; outline: none; box-sizing: border-box;"></textarea>
        </div>

        <div style="display: flex; gap: 10px;">
            <button type="submit" class="btn-success">Registrar Entrada</button>
            <a href="{{ route('movements.index') }}"
                style="background-color: #374151; color: #D1D5DB; padding: 10px 24px; border-radius: 8px; text-decoration: none; font-size: 13px; font-weight: 500;">
                Cancelar
            </a>
        </div>
    </form>
</div>


@endsection