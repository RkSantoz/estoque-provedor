@extends('layouts.app')

@section('title', 'Editar Registro - Equipamento com Cliente')

@section('content')
<div style="background: #0D1117; min-height: 100vh; padding: 20px;">
    <div class="glass-card" style="max-width: 700px; margin: 0 auto; padding: 24px;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
            <h2 style="font-size: 20px; font-weight: 800; color: #F0F6FC;">✏️ Editar Equipamento não devolvido</h2>
            <a href="{{ route('equipment-holds.index') }}" class="glass-card" style="padding: 6px 12px; text-decoration: none; font-size: 12px;">← Voltar</a>
        </div>

        @if ($errors->any())
        <div style="background: #7F1D1D; color: #FCA5A5; padding: 12px; border-radius: 8px; margin-bottom: 20px;">
            <ul style="margin: 0; padding-left: 20px;">
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <form action="{{ route('equipment-holds.update', $equipmentHold) }}" method="POST">
            @csrf
            @method('PUT')

            <div style="margin-bottom: 16px;">
                <label style="display: block; font-size: 12px; color: #8B949E; margin-bottom: 6px;">Nome do Cliente *</label>
                <input type="text" name="customer_name" value="{{ old('customer_name', $equipmentHold->customer_name) }}" required
                    style="width: 100%; padding: 10px; background: #0D1117; border: 1px solid #2D3548; border-radius: 8px; color: #F0F6FC;">
            </div>

            <div style="margin-bottom: 16px;">
                <label style="display: block; font-size: 12px; color: #8B949E; margin-bottom: 6px;">Tipo de Equipamento *</label>
                <select name="equipment_type" required style="width: 100%; padding: 10px; background: #0D1117; border: 1px solid #2D3548; border-radius: 8px; color: #F0F6FC;">
                    <option value="ONT" {{ (old('equipment_type', $equipmentHold->equipment_type) == 'ONT') ? 'selected' : '' }}>ONT</option>
                    <option value="ONU" {{ (old('equipment_type', $equipmentHold->equipment_type) == 'ONU') ? 'selected' : '' }}>ONU</option>
                    <option value="Roteador" {{ (old('equipment_type', $equipmentHold->equipment_type) == 'Roteador') ? 'selected' : '' }}>Roteador</option>
                    <option value="Fonte" {{ (old('equipment_type', $equipmentHold->equipment_type) == 'Fonte') ? 'selected' : '' }}>Fonte</option>
                    <option value="Outro" {{ (old('equipment_type', $equipmentHold->equipment_type) == 'Outro') ? 'selected' : '' }}>Outro</option>
                </select>
            </div>

            <div style="margin-bottom: 16px;">
                <label style="display: block; font-size: 12px; color: #8B949E; margin-bottom: 6px;">Número de Série / MAC (opcional)</label>
                <input type="text" name="serial_number" value="{{ old('serial_number', $equipmentHold->serial_number) }}"
                    style="width: 100%; padding: 10px; background: #0D1117; border: 1px solid #2D3548; border-radius: 8px; color: #F0F6FC;">
            </div>

            <div style="margin-bottom: 16px;">
                <label style="display: block; font-size: 12px; color: #8B949E; margin-bottom: 6px;">Endereço (opcional)</label>
                <textarea name="address" rows="2" style="width: 100%; padding: 10px; background: #0D1117; border: 1px solid #2D3548; border-radius: 8px; color: #F0F6FC;">{{ old('address', $equipmentHold->address) }}</textarea>
            </div>

            <div style="margin-bottom: 16px;">
                <label style="display: block; font-size: 12px; color: #8B949E; margin-bottom: 6px;">Data em que ficou com o equipamento *</label>
                <input type="date" name="registered_date" value="{{ old('registered_date', $equipmentHold->registered_date->format('Y-m-d')) }}" required
                    style="width: 100%; padding: 10px; background: #0D1117; border: 1px solid #2D3548; border-radius: 8px; color: #F0F6FC;">
            </div>

            @if($equipmentHold->status == 'returned')
            <div style="margin-bottom: 16px;">
                <label style="display: block; font-size: 12px; color: #8B949E; margin-bottom: 6px;">Data de Devolução</label>
                <input type="text" readonly value="{{ $equipmentHold->returned_date ? $equipmentHold->returned_date->format('d/m/Y') : 'Não devolvido' }}"
                    style="width: 100%; padding: 10px; background: #0D1117; border: 1px solid #2D3548; border-radius: 8px; color: #8B949E;">
            </div>
            @endif

            <div style="margin-bottom: 24px;">
                <label style="display: block; font-size: 12px; color: #8B949E; margin-bottom: 6px;">Observações (opcional)</label>
                <textarea name="notes" rows="3" style="width: 100%; padding: 10px; background: #0D1117; border: 1px solid #2D3548; border-radius: 8px; color: #F0F6FC;">{{ old('notes', $equipmentHold->notes) }}</textarea>
            </div>

            <div style="display: flex; gap: 12px;">
                <button type="submit" style="background: #58A6FF; color: white; padding: 10px 20px; border-radius: 8px; border: none; font-weight: 600; cursor: pointer;">Atualizar</button>
                <a href="{{ route('equipment-holds.index') }}" class="glass-card" style="padding: 10px 20px; text-decoration: none;">Cancelar</a>
            </div>
        </form>
    </div>
</div>
@endsection