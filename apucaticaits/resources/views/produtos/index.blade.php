@extends('layouts.funcionario')

@section('content')
<h2 class="mb-4">Produtos cadastrados</h2>

<a href="{{ route('produtos.create') }}" class="btn btn-purple mb-3">
    <i class="bi bi-plus-circle"></i> Novo Produto
</a>

<table class="table table-striped table-bordered align-middle">
    <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Imagem</th>
            <th>Nome</th>
            <th>Categoria</th>
            <th>Estoque</th>
            <th>Preço</th>
            <th style="width: 160px;">Ações</th>
        </tr>
    </thead>

    <tbody>
        @foreach($produtos as $p)
            <tr>
                <td>{{ $p->id }}</td>

                <td>
                    @if($p->imagem)
                        <img src="{{ asset('storage/' . $p->imagem) }}" width="60" class="rounded">
                    @else
                        <img src="https://via.placeholder.com/60x40?text=IMG" class="rounded">
                    @endif
                </td>

                <td>{{ $p->nome }}</td>
                <td>{{ $p->categoria }}</td>
                <td>{{ $p->estoque }}</td>

                <td>R$ {{ number_format($p->preco, 2, ',', '.') }}</td>

                <td>
                    <a href="{{ route('produtos.edit', $p->id) }}" class="btn btn-sm btn-warning">
                        Editar
                    </a>

                    <form action="{{ route('produtos.destroy', $p->id) }}"
                          method="POST"
                          class="d-inline"
                          onsubmit="return confirm('Deseja excluir este produto?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger">
                            Excluir
                        </button>
                    </form>
                </td>
            </tr>
        @endforeach
    </tbody>

</table>
@endsection
