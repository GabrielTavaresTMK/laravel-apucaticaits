@extends('layouts.funcionario')

@section('content')
<h2 class="mb-4">Editar Produto</h2>

<form action="{{ route('produtos.update', $produto->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label>Nome</label>
        <input type="text" name="nome" class="form-control" value="{{ $produto->nome }}" required>
    </div>

    <div class="mb-3">
        <label>Categoria</label>
        <input type="text" name="categoria" class="form-control" value="{{ $produto->categoria }}" required>
    </div>

    <div class="mb-3">
        <label>Preço</label>
        <input type="number" name="preco" step="0.01" class="form-control" value="{{ $produto->preco }}" required>
    </div>

    <div class="mb-3">
        <label>Estoque</label>
        <input type="number" name="estoque" class="form-control" value="{{ $produto->estoque }}" required>
    </div>

    <div class="mb-3">
        <label>Descrição</label>
        <textarea name="descricao" class="form-control" rows="4">{{ $produto->descricao }}</textarea>
    </div>

    <div class="mb-3">
        <label>Imagem atual:</label><br>
        @if($produto->imagem)
            <img src="{{ asset('storage/' . $produto->imagem) }}" width="120" class="rounded mb-2">
        @else
            <p class="text-muted">Nenhuma imagem enviada.</p>
        @endif
    </div>

    <div class="mb-3">
        <label>Alterar imagem</label>
        <input type="file" name="imagem" class="form-control">
    </div>

    <button class="btn btn-purple">Salvar alterações</button>
</form>
@endsection
