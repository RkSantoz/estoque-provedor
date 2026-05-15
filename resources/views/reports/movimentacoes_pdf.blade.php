<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Relatório de Movimentações</title>
    <style>
        body {
            font-family: 'DejaVu Sans', sans-serif;
            margin: 20px;
            font-size: 11px;
        }

        h1 {
            color: #10B981;
            font-size: 20px;
        }

        .filtros {
            background: #f3f4f6;
            padding: 10px;
            margin-bottom: 20px;
            border-radius: 5px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            border: 1px solid #ccc;
            padding: 6px;
            text-align: left;
        }

        th {
            background: #1F2937;
            color: white;
        }

        .footer {
            margin-top: 20px;
            font-size: 10px;
            text-align: center;
            color: #666;
        }
    </style>
</head>

<body>
    <h1>📊 Movimentações de Estoque</h1>
    <div class="filtros">
        <strong>Período:</strong> {{ \Carbon\Carbon::parse($request->start)->format('d/m/Y') }} até {{ \Carbon\Carbon::parse($request->end)->format('d/m/Y') }}<br>
        <strong>Tipo:</strong> {{ $request->type ?? 'Todos' }}
    </div>

    <table>
        <thead>
            <tr>
                <th>Data</th>
                <th>Produto</th>
                <th>Tipo</th>
                <th>Quantidade</th>
                <th>Valor Unit.</th>
                <th>Valor Total</th>
                <th>Usuário</th>
                <th>Obs.</th>
            </tr>
        </thead>
        <tbody>
            @forelse($movements as $mov)
            <tr>
                <td>{{ \Carbon\Carbon::parse($mov->date)->format('d/m/Y') }}</td>
                <td>{{ $mov->product->name ?? '-' }}</td>
                <td>{{ $mov->type == 'in' ? 'Entrada' : 'Saída' }}</td>
                <td>{{ $mov->quantity }}</td>
                <td>R$ {{ number_format($mov->unit_price, 2, ',', '.') }}</td>
                <td>R$ {{ number_format($mov->total_price, 2, ',', '.') }}</td>
                <td>{{ $mov->user->name ?? '-' }}</td>
                <td>{{ $mov->note ?? '-' }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="8" style="text-align: center;">Nenhuma movimentação encontrada.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Documento gerado em {{ now()->format('d/m/Y H:i:s') }}
    </div>
</body>

</html>