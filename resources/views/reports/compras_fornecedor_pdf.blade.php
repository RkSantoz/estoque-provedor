<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Compras por Fornecedor</title>
    <style>
        body {
            font-family: 'DejaVu Sans', sans-serif;
            margin: 20px;
        }

        h1 {
            color: #F59E0B;
        }

        .periodo {
            background: #fef3c7;
            padding: 8px;
            margin-bottom: 15px;
            border-radius: 5px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            border: 1px solid #ccc;
            padding: 8px;
            text-align: left;
        }

        th {
            background: #F59E0B;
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
    <h1>🏢 Compras por Fornecedor</h1>
    <div class="periodo">
        <strong>Período:</strong> {{ \Carbon\Carbon::parse($start)->format('d/m/Y') }} até {{ \Carbon\Carbon::parse($end)->format('d/m/Y') }}
    </div>

    <table>
        <thead>
            <tr>
                <th>Fornecedor</th>
                <th>Valor Total (R$)</th>
                <th>Quantidade Itens</th>
                <th>Nº de Notas</th>
            </tr>
        </thead>
        <tbody>
            @forelse($compras as $c)
            <tr>
                <td>{{ $c->fornecedor }}</td>
                <td>R$ {{ number_format($c->total, 2, ',', '.') }}</td>
                <td>{{ $c->quantidade }}</td>
                <td>{{ $c->notas }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="4" style="text-align: center;">Nenhuma compra registrada no período.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        NETSTOCK PRO - Relatório de Compras
    </div>
</body>

</html>