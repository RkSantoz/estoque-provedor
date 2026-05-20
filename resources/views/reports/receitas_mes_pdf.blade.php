<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Receitas do Mês</title>
    <style>
        body { font-family: 'DejaVu Sans', sans-serif; background: #fff; margin: 20px; font-size: 12px; }
        h1 { color: #10B981; font-size: 18px; margin-bottom: 6px; }
        p { color: #444; margin: 0 0 12px 0; }
        table { width: 100%; border-collapse: collapse; margin-top: 12px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background: #10B981; color: white; }
    </style>
</head>
<body>
    <h1>Receitas do Período</h1>
    <p>{{ date('d/m/Y', strtotime($dataInicial)) }} até {{ date('d/m/Y', strtotime($dataFinal)) }}</p>

    <table>
        <thead>
            <tr>
                <th>Data</th>
                <th>Descrição</th>
                <th>Cliente</th>
                <th>Categoria</th>
                <th>Valor</th>
                <th>Usuário</th>
                <th>Observações</th>
            </tr>
        </thead>
        <tbody>
            @forelse($receitas as $receita)
            <tr>
                <td>{{ $receita->date->format('d/m/Y') }}</td>
                <td>{{ $receita->description }}</td>
                <td>{{ $receita->client_name ?? '-' }}</td>
                <td>{{ $receita->category ?? '-' }}</td>
                <td>R$ {{ number_format($receita->amount, 2, ',', '.') }}</td>
                <td>{{ $receita->user->name ?? '-' }}</td>
                <td>{{ $receita->note ?? '-' }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="7" style="text-align:center; color:#666;">Nenhuma receita encontrada neste período.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
