<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Produtos com Estoque Baixo</title>
    <style>
        body {
            font-family: 'DejaVu Sans', sans-serif;
            background: #fff;
            margin: 20px;
            font-size: 12px;
        }

        h1 {
            color: #EF4444;
            font-size: 20px;
            margin-bottom: 10px;
        }

        .info {
            margin-bottom: 20px;
            color: #666;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        th,
        td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }

        th {
            background: #EF4444;
            color: white;
            font-weight: bold;
        }

        .critical {
            background: #fee2e2;
            font-weight: bold;
        }

        .footer {
            margin-top: 30px;
            font-size: 10px;
            text-align: center;
            color: #888;
            border-top: 1px solid #ddd;
            padding-top: 10px;
        }
    </style>
</head>

<body>
    <h1>📦 Produtos com Estoque Baixo</h1>
    <div class="info">
        Gerado em: {{ now()->format('d/m/Y H:i:s') }}
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nome</th>
                <th>Unidade</th>
                <th>Estoque Atual</th>
                <th>Mínimo</th>
                <th>Ideal</th>
                <th>Status</th>
                <th>Qtd. Sugerida p/ Compra</th>
            </tr>
        </thead>
        <tbody>
            @forelse($produtos as $p)
                @php
                    $status = $p->current_stock == 0 ? 'CRÍTICO' : 'BAIXO';
                    $sugerido = 'N/A';
                    if (!is_null($p->ideal_stock) && $p->ideal_stock > $p->current_stock) {
                        $sugerido = $p->ideal_stock - $p->current_stock;
                    }
                @endphp
                <tr @if($p->current_stock == 0) class="critical" @endif>
                    <td>{{ $p->id }}</td>
                    <td>{{ $p->name }}</td>
                    <td>{{ $p->unit }}</td>
                    <td>{{ $p->current_stock }}</td>
                    <td>{{ $p->min_stock }}</td>
                    <td>{{ $p->ideal_stock ?? 'N/A' }}</td>
                    <td>{{ $status }}</td>
                    <td>{{ $sugerido }}</td>
                </tr>
            @empty
            <tr>
                <td colspan="8" style="text-align: center;">Nenhum produto com estoque baixo encontrado.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        NETSTOCK PRO - Relatório de Estoque Baixo
    </div>
</body>

</html>