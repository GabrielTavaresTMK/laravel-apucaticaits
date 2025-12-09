<div class="container">

    <div class="row">
        <div class="col-md-6">
            @if($produto->imagem)
                <img src="{{ asset('storage/' . $produto->imagem) }}" class="img-fluid rounded shadow">
            @endif
        </div>

        <div class="col-md-6">
            <h2>{{ $produto->nome }}</h2>
            <p><strong>Categoria:</strong> {{ $produto->categoria }}</p>
            <p>{{ $produto->descricao }}</p>
            <p><strong>Preço:</strong> R$ {{ number_format($produto->preco, 2, ',', '.') }}</p>
            <p><strong>Estoque:</strong> {{ $produto->estoque }}</p>

            <button onclick="adicionarAoCarrinho({{ $produto->id }})"
                    class="btn btn-purple mt-3">
                <i class="bi bi-cart-plus"></i> Adicionar ao carrinho
            </button>
        </div>
    </div>

</div>
