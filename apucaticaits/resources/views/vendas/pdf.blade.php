<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
        h2 { text-align:center; margin-bottom:20px; }
        table { width:100%; border-collapse: collapse; margin-bottom:20px; }
        th, td { border:1px solid #000; padding:6px; text-align:left; }
        th { background:#f0f0f0; }
    </style>
</head>
<body>

<h2>Relatório de Vendas</h2>

@foreach($vendas as $venda)
    <h4>Venda #{{ $venda->id }}</h4>
    <p><strong>Cliente:</strong> {{ $venda->nome_cliente ?? 'N/A' }}</p>
    <p><strong>Email:</strong> {{ $venda->email_cliente ?? 'N/A' }}</p>
    <p><strong>Total:</strong> R$ {{ number_format($venda->total, 2, ',', '.') }}</p>
    <p><strong>Data:</strong> {{ $venda->created_at->format('d/m/Y H:i') }}</p>

    <table>
        <thead>
            <tr>
                <th>Produto</th>
                <th>Qtd</th>
                <th>Preço Unitário</th>
                <th>Subtotal</th>
            </tr>
        </thead>

        <tbody>
            @foreach($venda->itens as $item)
            <tr>
                <td>{{ $item->nome_produto }}</td>
                <td>{{ $item->quantidade }}</td>
                <td>R$ {{ number_format($item->preco_unitario, 2, ',', '.') }}</td>
                <td>R$ {{ number_format($item->subtotal, 2, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <hr>
@endforeach

</body>
</html>
