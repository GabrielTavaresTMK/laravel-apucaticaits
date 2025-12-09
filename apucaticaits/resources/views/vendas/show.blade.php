@extends('layouts.funcionario')

@section('content')

<h2 class="mb-4">Detalhes da Venda #{{ $venda->id }}</h2>

<div class="mb-3">
    <p><strong>Cliente:</strong> {{ $venda->nome_cliente ?? '—' }}</p>
    <p><strong>Email:</strong> {{ $venda->email_cliente ?? '—' }}</p>
    <p><strong>Total:</strong> R$
        {{ number_format($venda->total, 2, ',', '.') }}
    </p>
    <p><strong>Data:</strong> {{ $venda->created_at->format('d/m/Y H:i') }}</p>
</div>

<hr>

<h4>Itens da Venda</h4>

<table class="table table-bordered">
    <thead class="table-dark">
        <tr>
            <th>Imagem</th>
            <th>Produto</th>
            <th>Qtd</th>
            <th>Preço Unitário</th>
            <th>Subtotal</th>
        </tr>
    </thead>

    <tbody>
        @foreach($venda->itens as $item)
        <tr>
            <td>
                @if($item->imagem)
                    <img src="{{ asset('storage/' . $item->imagem) }}"
                         width="60" class="rounded">
                @else
                    <img src="https://via.placeholder.com/60x40?text=IMG"
                         class="rounded">
                @endif
            </td>

            <td>{{ $item->nome_produto }}</td>

            <td>{{ $item->quantidade }}</td>

            <td>
                R$ {{ number_format($item->preco_unitario, 2, ',', '.') }}
            </td>

            <td>
                R$ {{ number_format($item->subtotal, 2, ',', '.') }}
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

@endsection
