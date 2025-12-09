@extends('layouts.app')

@section('content')
<div class="container mt-4">

    <div class="row">
        @foreach($produtos as $produto)
            <div class="col-md-4 mb-4">
                <div class="card shadow-sm">

                    @if($produto->imagem)
                        <img src="{{ asset('storage/' . $produto->imagem) }}" class="card-img-top"
                             style="height:200px; object-fit:cover;">
                    @else
                        <img src="https://via.placeholder.com/300x200/6f42c1/ffffff?text=Apucaticaits" class="card-img-top">
                    @endif

                    <div class="card-body">
                        <h5 class="card-title">{{ $produto->nome }}</h5>
                        <p class="card-text small text-muted">{{ $produto->categoria }}</p>
                        <p class="card-text">{{ Str::limit($produto->descricao, 100) }}</p>
                        <p class="card-text"><strong>R$ {{ number_format($produto->preco, 2, ',', '.') }}</strong></p>
                        <p class="card-text"><small>Estoque: {{ $produto->estoque }}</small></p>

                        <div class="d-grid gap-2">
                            <button class="btn btn-purple"
                                    onclick="adicionarAoCarrinho({{ $produto->id }})">
                                <i class="bi bi-cart-plus"></i> Adicionar ao carrinho
                            </button>

                            <button class="btn btn-outline-secondary"
                                    onclick="abrirModalProduto({{ $produto->id }})">
                                Ver detalhes
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

</div>
@endsection
