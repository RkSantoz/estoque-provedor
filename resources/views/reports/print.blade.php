<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <title>Imprimir Relatório - NetStock Pro</title>
    @vite(['resources/css/app.css'])
    <style>
        @media print {
            body { background: white; }
            .no-print { display: none; }
        }
        body { font-family: Arial, sans-serif; margin: 20px; color: #333; }
        h1 { font-size: 20px; margin-bottom: 5px; }
        .info { color: #666; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #1e3a5f; color: white; padding: 8px; text-align: left; }
        td { padding: 6px 8px; border-bottom: 1px solid #ddd; }
        .entrada { color: green; font-weight: bold; }
        .saida { color: red; font-weight: bold; }
        .btn { padding: 8px 20px; border: none; border-radius: 4px; cursor: pointer; font-size: 14px; }
        .btn-print { background: #2563EB; color: white; }
        .btn-back { background: #6B7280; color: white; text-decoration: none; margin-left: 10px; }
    </style>
</head>
<body>
    <div class="no-print" style="margin-bottom: 20px;">
        <button onclick="window.print()" class="btn btn-print">🖨️ Imprimir</button>
        <a href="{{ route('reports.index', request()->query()) }}" class="btn btn-back">← Voltar</a>
    </div>

    <h1>NetStock Pro - Relatório</h1>
    <p class="info">
        Período: {{ \Carbon\Carbon::parse($dataInicial)->format('d/m/Y') }} a {{ \Carbon\Carbon::parse($dataFinal)->format('d/m/Y') }}
    </p>

    <table>
        <thead>
            <tr>
                <th>Data</th>
                <th>Produto</th>
                <th>Tipo</th>
                <th>Qtd</th>
                <th>Valor Unit.</th>
                <th>Valor Total</th>
                <th>Usuário</th>
            </tr>
        </thead>
        <tbody>
            @foreach($movements as $movement)
                <tr>
                    <td>{{ $movement->date->format('d/m/Y') }}</td>
                    <td>{{ $movement->product->name ?? '-' }}</td>
                    <td class="{{ $movement->type === 'in' ? 'entrada' : 'saida' }}">
                        {{ $movement->type === 'in' ? 'Entrada' : 'Saída' }}
                    </td>
                    <td>{{ $movement->quantity }}</td>
                    <td>R$ {{ number_format($movement->unit_price, 2, ',', '.') }}</td>
                    <td>R$ {{ number_format($movement->total_price, 2, ',', '.') }}</td>
                    <td>{{ $movement->user->name ?? '-' }}</td>
                </tr>
            @endforeach

            @if($movements->count() == 0)
                <tr>
                    <td colspan="7" style="text-align: center; padding: 20px; color: #999;">
                        Nenhum registro no período.
                    </td>
                </tr>
            @endif
        </tbody>
    </table>
</body>
</html>