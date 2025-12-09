@extends('layouts.funcionario')

@section('content')
<h2 class="mb-4">Cadastrar Novo Produto</h2>

<form action="{{ route('produtos.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <div class="mb-3">
        <label>Nome</label>
        <input type="text" name="nome" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Categoria</label>
        <input type="text" name="categoria" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Preço</label>
        <input type="number" step="0.01" name="preco" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Estoque</label>
        <input type="number" name="estoque" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Descrição</label>
        <textarea name="descricao" class="form-control"></textarea>
    </div>

    <div class="mb-3">
        <label>Imagem</label>
        <input type="file" name="imagem" class="form-control">
    </div>

    <button class="btn btn-purple">Salvar Produto</button>
</form>
@endsection
