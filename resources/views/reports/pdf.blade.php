<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <title>Relatório - NetStock Pro</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; margin: 20px; }
        h1 { text-align: center; color: #1e3a5f; font-size: 18px; }
        .info { margin-bottom: 15px; color: #666; font-size: 11px; text-align: center; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th { background: #1e3a5f; color: white; padding: 8px; text-align: left; font-size: 11px; }
        td { padding: 6px 8px; border-bottom: 1px solid #ddd; font-size: 11px; }
        .entrada { color: green; font-weight: bold; }
        .saida { color: red; font-weight: bold; }
        .footer { text-align: center; margin-top: 30px; font-size: 10px; color: #999; }
    </style>
</head>
<body>
    <h1>NetStock Pro - Relatório de Movimentações</h1>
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
                        Nenhum registro encontrado no período.
                    </td>
                </tr>
            @endif
        </tbody>
    </table>

    <p class="footer">Gerado pelo NetStock Pro em {{ now()->format('d/m/Y H:i') }}</p>
</body>
</html>