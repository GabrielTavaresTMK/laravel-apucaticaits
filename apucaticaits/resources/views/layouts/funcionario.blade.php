<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Apucaticaits - ADM</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

    <style>
        .navbar-admin {
            background: #4b2a75;
        }
        .btn-purple {
            background:#6f42c1;
            color:white;
        }
        .btn-purple:hover {
            background:#5833a0;
            color:white;
        }
    </style>
</head>

<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark navbar-admin">
    <div class="container">

        <span class="navbar-brand">APUCATICAITS</span>

        <div class="d-flex">

            <a href="{{ route('produtos.index') }}" class="btn btn-light btn-sm me-2">
                Produtos
            </a>

            <a href="{{ route('vendas.index') }}" class="btn btn-light btn-sm me-2">
               Vendas
            </a>


            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="btn btn-danger btn-sm">Sair</button>
            </form>
        </div>

    </div>
</nav>

<div class="container mt-4">
    @yield('content')
</div>

</body>
</html>
