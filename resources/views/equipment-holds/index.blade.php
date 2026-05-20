@extends('layouts.app')

@section('title', 'Equipamentos com Clientes')

@section('content')
<div style="background: #0D1117; min-height: 100vh; padding: 20px;">
    <div class="glass-card" style="padding: 24px;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <h2 style="font-size: 20px; font-weight: 800; color: #F0F6FC;">📡 Equipamentos não devolvidos</h2>
            <a href="{{ route('equipment-holds.create') }}" class="glass-card" style="padding: 8px 16px; text-decoration: none; font-size: 13px;">+ Novo registro</a>
        </div>

        @if(session('success'))
        <div style="background: #064E3B; color: #6EE7B7; padding: 12px; border-radius: 8px; margin-bottom: 20px;">
            {{ session('success') }}
        </div>
        @endif

        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="border-bottom: 1px solid #2D3548;">
                        <th style="text-align: left; padding: 12px; color: #8B949E;">Cliente</th>
                        <th style="text-align: left; padding: 12px; color: #8B949E;">Equipamento</th>
                        <th style="text-align: left; padding: 12px; color: #8B949E;">Serial/MAC</th>
                        <th style="text-align: left; padding: 12px; color: #8B949E;">Endereço</th>
                        <th style="text-align: left; padding: 12px; color: #8B949E;">Data</th>
                        <th style="text-align: left; padding: 12px; color: #8B949E;">Status</th>
                        <th style="text-align: left; padding: 12px; color: #8B949E;">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($holds as $hold)
                    <tr style="border-bottom: 1px solid #2D3548;">
                        <td style="padding: 12px;">{{ $hold->customer_name }}</td>
                        <td style="padding: 12px;">{{ $hold->equipment_type }}</td>
                        <td style="padding: 12px;">{{ $hold->serial_number ?? '-' }}</td>
                        <td style="padding: 12px;">{{ Str::limit($hold->address, 30) ?? '-' }}</td>
                        <td style="padding: 12px;">{{ $hold->registered_date->format('d/m/Y') }}</td>
                        <td style="padding: 12px;">
                            @if($hold->status == 'pending')
                            <span style="background: #78350F; color: #FDE68A; padding: 2px 8px; border-radius: 20px;">Pendente</span>
                            @else
                            <span style="background: #064E3B; color: #6EE7B7; padding: 2px 8px; border-radius: 20px;">Devolvido</span>
                            @endif
                        </td>
                        <td style="padding: 12px;">
                            @if($hold->status == 'pending')
                            <a href="{{ route('equipment-holds.returned', $hold) }}" style="color: #10B981; margin-right: 10px;" onclick="return confirm('Marcar como devolvido?')">✅ Devolver</a>
                            @endif
                            <a href="{{ route('equipment-holds.edit', $hold) }}" style="color: #58A6FF;">✏️</a>
                            <form action="{{ route('equipment-holds.destroy', $hold) }}" method="POST" style="display: inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" style="background: none; border: none; color: #EF4444; cursor: pointer;" onclick="return confirm('Remover registro?')">🗑️</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" style="text-align: center; padding: 40px; color: #8B949E;">Nenhum equipamento registrado</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection