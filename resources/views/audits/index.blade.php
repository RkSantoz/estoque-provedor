@extends('layouts.app')

@section('title', 'Auditoria')

@section('content')
<div style="background: #0D1117; min-height: 100vh;">

    <!-- TOP BAR -->
    <div style="background: #1A1F2E; border: 1px solid #2D3548; border-radius: 10px; padding: 16px 24px; display: flex; justify-content: space-between; align-items: center; margin: 16px 20px 0 20px;">
        <div style="display: flex; align-items: center; gap: 14px;">
            <div style="width: 36px; height: 36px; background: #58A6FF; border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 16px;">🛡️</div>
            <div>
                <h2 style="font-size: 18px; font-weight: 600; color: #F0F6FC; margin: 0;">Auditoria</h2>
                <p style="font-size: 12px; color: #8B949E; margin: 0;">Registro de ações no sistema</p>
            </div>
        </div>
    </div>

    <div style="padding: 20px 24px;">

        <!-- LEGENDA -->
        <div style="display: flex; gap: 16px; margin-bottom: 16px; flex-wrap: wrap;">
            <div style="display: flex; align-items: center; gap: 6px;">
                <span style="background: #064E3B; color: #6EE7B7; padding: 3px 10px; border-radius: 20px; font-size: 11px; font-weight: 700;">CRIADO</span>
                <span style="font-size: 11px; color: #8B949E;">Novo registro</span>
            </div>
            <div style="display: flex; align-items: center; gap: 6px;">
                <span style="background: #1E3A5F; color: #93C5FD; padding: 3px 10px; border-radius: 20px; font-size: 11px; font-weight: 700;">ATUALIZADO</span>
                <span style="font-size: 11px; color: #8B949E;">Alteração de dados</span>
            </div>
            <div style="display: flex; align-items: center; gap: 6px;">
                <span style="background: #7F1D1D; color: #FCA5A5; padding: 3px 10px; border-radius: 20px; font-size: 11px; font-weight: 700;">EXCLUÍDO</span>
                <span style="font-size: 11px; color: #8B949E;">Remoção de registro</span>
            </div>
        </div>

        <!-- TABELA -->
        <div style="background: #1A1F2E; border-radius: 10px; border: 1px solid #2D3548; overflow: hidden;">
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="background-color: #161B22; border-bottom: 1px solid #2D3548;">
                        <th style="padding: 12px 16px; text-align: left; font-size: 11px; font-weight: 600; color: #8B949E; text-transform: uppercase;">Data/Hora</th>
                        <th style="padding: 12px 16px; text-align: left; font-size: 11px; font-weight: 600; color: #8B949E; text-transform: uppercase;">Usuário</th>
                        <th style="padding: 12px 16px; text-align: left; font-size: 11px; font-weight: 600; color: #8B949E; text-transform: uppercase;">Ação</th>
                        <th style="padding: 12px 16px; text-align: left; font-size: 11px; font-weight: 600; color: #8B949E; text-transform: uppercase;">Tipo</th>
                        <th style="padding: 12px 16px; text-align: left; font-size: 11px; font-weight: 600; color: #8B949E; text-transform: uppercase;">Detalhes</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($audits as $audit)
                    @php
                    $eventColors = [
                    'created' => ['bg' => '#064E3B', 'text' => '#6EE7B7', 'label' => 'CRIADO'],
                    'updated' => ['bg' => '#1E3A5F', 'text' => '#93C5FD', 'label' => 'ATUALIZADO'],
                    'deleted' => ['bg' => '#7F1D1D', 'text' => '#FCA5A5', 'label' => 'EXCLUÍDO'],
                    ];
                    $color = $eventColors[$audit->event] ?? ['bg' => '#374151', 'text' => '#D1D5DB', 'label' => strtoupper($audit->event)];
                    $tipo = class_basename($audit->auditable_type);
                    $newValues = is_string($audit->new_values) ? json_decode($audit->new_values, true) : $audit->new_values;
                    $oldValues = is_string($audit->old_values) ? json_decode($audit->old_values, true) : $audit->old_values;
                    $detalhes = '';
                    if ($audit->event === 'updated' && $newValues && $oldValues) {
                    $changes = [];
                    foreach ($newValues as $key => $val) {
                    $changes[] = ucfirst($key) . ' alterado';
                    }
                    $detalhes = implode(', ', $changes);
                    } elseif ($audit->event === 'created') {
                    $detalhes = $tipo . ' #' . $audit->auditable_id . ' criado';
                    } elseif ($audit->event === 'deleted') {
                    $detalhes = $tipo . ' #' . $audit->auditable_id . ' removido';
                    } else {
                    $detalhes = $tipo . ' #' . $audit->auditable_id;
                    }
                    @endphp
                    <tr style="border-bottom: 1px solid #21262D;"
                        onmouseover="this.style.backgroundColor='#161B22'" onmouseout="this.style.backgroundColor='transparent'">
                        <td style="padding: 12px 16px; font-size: 12px; color: #8B949E; white-space: nowrap;">{{ $audit->created_at->format('d/m/Y H:i:s') }}</td>
                        <td style="padding: 12px 16px; font-size: 13px; font-weight: 500; color: #F0F6FC;">{{ $audit->user->name ?? 'Sistema' }}</td>
                        <td style="padding: 12px 16px;">
                            <span style="padding: 4px 10px; border-radius: 20px; font-size: 11px; font-weight: 700; background: {{ $color['bg'] }}; color: {{ $color['text'] }};">{{ $color['label'] }}</span>
                        </td>
                        <td style="padding: 12px 16px; font-size: 13px; color: #8B949E;">{{ $tipo }}</td>
                        <td style="padding: 12px 16px; font-size: 12px; color: #6B7280;">{{ $detalhes }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" style="padding: 40px; text-align: center; color: #8B949E; font-size: 14px;">Nenhum registro encontrado</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($audits instanceof \Illuminate\Pagination\LengthAwarePaginator)
        <div style="margin-top: 16px;">
            {{ $audits->links() }}
        </div>
        @endif

    </div>
</div>
@endsection