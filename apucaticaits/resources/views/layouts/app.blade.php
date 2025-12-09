<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Apucaticaits</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

    <style>
        .btn-purple { background: #6f42c1; color: white; }
        .btn-purple:hover { background: #5b34a3; color: white; }
        .badge-cart { background:#4b2a75; color:white; }
        .navbar-brand span {
            font-weight: bold;
            font-size: 1.25rem;
            color: white;
        }
    </style>
</head>

<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark" style="background:#4b2a75;">
        <div class="container d-flex justify-content-between align-items-center">

            <span class="navbar-brand">Apucaticaits</span>

            @if(request()->routeIs('loja.index'))
                <form method="GET" action="{{ route('loja.index') }}" class="d-flex me-3" style="width: 480px; max-width: 100%;">
                    <input type="text" name="q" class="form-control me-2"
                           placeholder="Buscar produto..."
                           value="{{ request('q') }}">

                    <button class="btn btn-light">
                        <i class="bi bi-search"></i>
                    </button>
                </form>
            @endif

            <div class="d-flex align-items-center">

                @auth

                    @if(Auth::user()->papel === 'funcionario')
                            <a class="btn btn-outline-light btn-sm me-2" href="{{ route('produtos.index') }}">Produtos</a>
                            <a class="btn btn-outline-light btn-sm me-2" href="{{ route('vendas.index') }}">Vendas</a>
                    @endif

                    @if(Auth::user()->papel !== 'funcionario')
                        <button class="btn btn-outline-light btn-sm position-relative me-3"
                                data-bs-toggle="modal"
                                data-bs-target="#cartModal">
                            <i class="bi bi-cart"></i>
                            <span id="cart-badge"
                                  class="badge rounded-pill badge-cart position-absolute top-0 start-100 translate-middle">0</span>
                        </button>
                    @endif

                    <form action="{{ route('logout') }}" method="POST" class="d-inline">
                        @csrf
                        <button class="btn btn-danger btn-sm">Sair</button>
                    </form>

                @else
                    <a class="btn btn-light btn-sm me-2" href="{{ route('login') }}">Entrar</a>
                    <a class="btn btn-outline-light btn-sm" href="{{ route('register') }}">Registrar</a>
                @endauth

            </div>
        </div>
    </nav>

    <main class="container mt-4">
        @yield('content')
    </main>

    @auth
        @if(Auth::user()->papel !== 'funcionario')
            @include('partials.cart_modal')
        @endif
    @endauth

    @include('partials.produto_modal')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        const csrfToken = '{{ csrf_token() }}';

        if (document.getElementById('cart-badge')) {
            atualizarBadge();
        }

        async function atualizarBadge() {
            try {
                const res = await fetch("{{ route('carrinho.listar') }}", { headers: { 'X-Requested-With': 'XMLHttpRequest' }});
                if (!res.ok) return;
                const data = await res.json();

                let total = 0;
                for (const id in data.itens) total += data.itens[id].qtd;

                const badge = document.getElementById('cart-badge');
                if (badge) badge.innerText = total;
            } catch (e) {}
        }

        async function adicionarAoCarrinho(id) {
            try {
                const res = await fetch(`/carrinho/adicionar/${id}`, {
                    method: "POST",
                    headers: {
                        "X-CSRF-TOKEN": csrfToken,
                        "X-Requested-With": "XMLHttpRequest",
                        "Accept": "application/json"
                    }
                });

                const data = await res.json();

                if (res.ok) {
                    if (data.totalItens !== undefined && document.getElementById('cart-badge')) {
                        document.getElementById('cart-badge').innerText = data.totalItens;
                    } else {
                        atualizarBadge();
                    }
                } else {
                    alert(data.erro || "Erro ao adicionar ao carrinho.");
                }
            } catch (e) {}
        }

        async function removerDoCarrinho(id) {
            try {
                const res = await fetch(`/carrinho/remover/${id}`, {
                    method: "POST",
                    headers: {
                        "X-CSRF-TOKEN": csrfToken,
                        "X-Requested-With": "XMLHttpRequest",
                        "Accept": "application/json"
                    }
                });

                const data = await res.json();

                if (res.ok) {
                    atualizarBadge();
                    carregarCarrinho();
                } else {
                    alert(data.erro || "Erro ao remover item.");
                }
            } catch (e) {}
        }

        document.getElementById('cartModal')?.addEventListener('show.bs.modal', carregarCarrinho);

        async function carregarCarrinho() {
            const box = document.getElementById('cart-content');
            box.innerHTML = "<p class='text-center text-muted'>Carregando...</p>";

            try {
                const res = await fetch("{{ route('carrinho.listar') }}", { headers: { 'X-Requested-With': 'XMLHttpRequest' }});
                const data = await res.json();
                renderCarrinho(data);
            } catch (e) {
                box.innerHTML = "<p class='text-danger'>Erro ao carregar carrinho.</p>";
            }
        }

        function renderCarrinho(data) {
            const box = document.getElementById('cart-content');
            const itens = data.itens || {};

            if (Object.keys(itens).length === 0) {
                box.innerHTML = "<p class='text-center'>Carrinho vazio.</p>";
                return;
            }

            let html = `
                <table class="table">
                    <thead>
                        <tr>
                            <th>Produto</th>
                            <th>Qtd</th>
                            <th>Preço</th>
                            <th>Subtotal</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
            `;

            for (const id in itens) {
                const i = itens[id];
                const subtotal = (i.qtd * parseFloat(i.preco));
                html += `
                    <tr>
                        <td>${i.nome}</td>
                        <td>${i.qtd}</td>
                        <td>R$ ${Number(i.preco).toFixed(2).replace('.', ',')}</td>
                        <td>R$ ${subtotal.toFixed(2).replace('.', ',')}</td>
                        <td>
                            <button class="btn btn-sm btn-outline-danger" onclick="removerDoCarrinho(${id})">Remover</button>
                        </td>
                    </tr>
                `;
            }

            html += `</tbody></table><h5>Total: R$ ${data.total}</h5>`;
            box.innerHTML = html;
        }

        document.getElementById('finalizarCompraBtn')?.addEventListener('click', async () => {
            if (!confirm("Deseja finalizar a compra?")) return;

            try {
                const res = await fetch("{{ route('carrinho.finalizar') }}", {
                    method: "POST",
                    headers: {
                        "X-CSRF-TOKEN": csrfToken,
                        "X-Requested-With": "XMLHttpRequest",
                        "Accept": "application/json"
                    }
                });

                const data = await res.json();

                if (res.ok) {
                    alert(data.sucesso);
                    const badge = document.getElementById('cart-badge');
                    if (badge) badge.innerText = 0;

                    const instance = bootstrap.Modal.getInstance(document.getElementById('cartModal'));
                    instance?.hide();

                    location.reload();
                } else {
                    alert(data.erro || "Erro ao finalizar compra.");
                }
            } catch (e) {}
        });

        async function abrirModalProduto(id) {
            const modalEl = document.getElementById('detalhesProdutoModal');
            const modal = new bootstrap.Modal(modalEl);

            document.getElementById('modal-detalhes-content').innerHTML = "Carregando...";

            try {
                const res = await fetch(`/produtos/${id}`, { headers: { 'X-Requested-With': 'XMLHttpRequest' }});
                const html = await res.text();
                document.getElementById('modal-detalhes-content').innerHTML = html;
                modal.show();
            } catch (e) {
                document.getElementById('modal-detalhes-content').innerHTML = "<p class='text-danger'>Erro ao carregar detalhes.</p>";
            }
        }
    </script>

</body>
</html>
