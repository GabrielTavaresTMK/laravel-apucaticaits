@extends('layouts.funcionario')

@section('content')
<h2 class="mb-4">Registro de Vendas</h2>

<a href="{{ route('vendas.pdf') }}" class="btn btn-danger mb-3" target="_blank">
    Gerar relatorio de vendas
</a>

<table class="table table-bordered">
    <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Cliente</th>
            <th>Email</th>
            <th>Total</th>
            <th>Data</th>
            <th>Ações</th>
        </tr>
    </thead>

    <tbody>
        @foreach($vendas as $v)
        <tr>
            <td>{{ $v->id }}</td>
            <td>{{ $v->nome_cliente }}</td>
            <td>{{ $v->email_cliente }}</td>
            <td>R$ {{ number_format($v->total, 2, ',', '.') }}</td>
            <td>{{ $v->created_at->format('d/m/Y H:i') }}</td>
            <td>
                <a href="{{ route('vendas.show', $v->id) }}" class="btn btn-sm btn-primary">
                    Ver Detalhes
                </a>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

@endsection
