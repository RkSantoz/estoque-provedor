<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Receitas por Categoria</title>
    <style>
        body {
            font-family: 'DejaVu Sans', sans-serif;
            margin: 20px;
        }

        h1 {
            color: #3B82F6;
        }

        .info {
            margin-bottom: 15px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            border: 1px solid #aaa;
            padding: 8px;
            text-align: left;
        }

        th {
            background: #3B82F6;
            color: white;
        }

        .footer {
            margin-top: 20px;
            font-size: 10px;
            text-align: center;
        }
    </style>
</head>

<body>
    <h1>💰 Receitas por Categoria</h1>
    <div class="info">
        <strong>Ano:</strong> {{ $ano }} @if($mes) - <strong>Mês:</strong> {{ $mes }} @endif<br>
        Gerado em: {{ now()->format('d/m/Y H:i') }}
    </div>

    <table>
        <thead>
            <tr>
                <th>Categoria</th>
                <th>Receita Total (R$)</th>
                <th>Quantidade Itens</th>
                <th>Ticket Médio (R$)</th>
            </tr>
        </thead>
        <tbody>
            @forelse($receitas as $r)
            <tr>
                <td>{{ ucfirst($r->categoria) }}</td>
                <td>R$ {{ number_format($r->total, 2, ',', '.') }}</td>
                <td>{{ $r->quantidade }}</td>
                <td>R$ {{ number_format($r->ticket_medio, 2, ',', '.') }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="4" style="text-align: center;">Nenhuma receita encontrada para o período.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        NETSTOCK PRO - Relatório Gerencial
    </div>
</body>

</html>