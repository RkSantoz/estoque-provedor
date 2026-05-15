<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Consolidado Mensal</title>
    <style>
        body {
            font-family: 'DejaVu Sans', sans-serif;
            margin: 20px;
        }
        h1 { color: #8B5CF6; }
        table { width: 100%; border-collapse: collapse; }
        th, td {
            border: 1px solid #bbb;
            padding: 8px;
            text-align: right;
        }
        th {
            background: #8B5CF6;
            color: white;
            text-align: center;
        }
        td:first-child, th:first-child { text-align: left; }
        .positive { color: #10B981; font-weight: bold; }
        .negative { color: #EF4444; }
        .footer {
            margin-top: 20px;
            font-size: 10px;
            text-align: center;
        }
    </style>
</head>
<body>
    <h1>📈 Consolidado Mensal - {{ $ano ?? date('Y') }}</h1>
    <p>Gerado em: {{ now()->format('d/m/Y H:i') }}</p>

    <table>
        <thead>
            <tr>
                <th>Mês/Ano</th>
                <th>Receitas (R$)</th>
                <th>Gastos (R$)</th>
                <th>Lucro (R$)</th>
                <th>Margem (%)</th>
            </tr>
        </thead>
        <tbody>
            @forelse(($consolidado ?? []) as $c)
                <tr>
                    <td>{{ $c->month }}/{{ $c->year }}</td>
                    <td>R$ {{ number_format($c->total_revenue, 2, ',', '.') }}</td>
                    <td>R$ {{ number_format($c->total_expense, 2, ',', '.') }}</td>
                    <td class="{{ ($c->total_profit ?? 0) >= 0 ? 'positive' : 'negative' }}">
                        R$ {{ number_format($c->total_profit ?? 0, 2, ',', '.') }}
                    </td>
                    <td>{{ number_format($c->profit_margin ?? 0, 2) }}%</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="text-align: center;">Nenhum dado consolidado encontrado para o ano informado.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Relatório gerado automaticamente pelo NETSTOCK PRO
    </div>
</body>
</html>