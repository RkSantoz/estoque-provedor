<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Despesas do Mês</title>
    <style>
        body { font-family: 'DejaVu Sans', sans-serif; background: #fff; margin: 20px; font-size: 12px; }
        h1 { color: #EF4444; font-size: 18px; margin-bottom: 6px; }
        p { color: #444; margin: 0 0 12px 0; }
        table { width: 100%; border-collapse: collapse; margin-top: 12px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background: #EF4444; color: white; }
    </style>
</head>
<body>
    <h1>Despesas do Período</h1>
    <p>{{ date('d/m/Y', strtotime($dataInicial)) }} até {{ date('d/m/Y', strtotime($dataFinal)) }}</p>

    <table>
        <thead>
            <tr>
                <th>Data</th>
                <th>Descrição</th>
                <th>Categoria</th>
                <th>Valor</th>
                <th>Usuário</th>
                <th>Observações</th>
            </tr>
        </thead>
        <tbody>
            @forelse($despesas as $despesa)
            <tr>
                <td>{{ $despesa->date->format('d/m/Y') }}</td>
                <td>{{ $despesa->description }}</td>
                <td>{{ $despesa->category ?? '-' }}</td>
                <td>R$ {{ number_format($despesa->amount, 2, ',', '.') }}</td>
                <td>{{ $despesa->user->name ?? '-' }}</td>
                <td>{{ $despesa->note ?? '-' }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="6" style="text-align:center; color:#666;">Nenhuma despesa encontrada neste período.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
