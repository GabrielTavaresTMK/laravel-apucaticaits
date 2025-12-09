<?php

namespace App\Providers;

use App\Models\Produto;
use App\Models\Venda;
use App\Policies\ProdutoPolicy;
use App\Policies\VendaPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        Produto::class => ProdutoPolicy::class,
        Venda::class => VendaPolicy::class,
    ];

    public function boot(): void {}
}
