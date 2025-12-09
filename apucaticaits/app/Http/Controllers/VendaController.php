<?php

namespace App\Http\Controllers;


use App\Models\Venda;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Barryvdh\DomPDF\Facade\Pdf;

class VendaController extends Controller
{
    public function index()
    {
        Gate::authorize('viewAny', Venda::class);

        $vendas = Venda::with('funcionario')->orderBy('created_at', 'desc')->paginate(15);

        return view('vendas.index', compact('vendas'));
    }

    public function show(Venda $venda)
    {
        Gate::authorize('view', $venda);

        $venda->load('itens.produto');

        return view('vendas.show', compact('venda'));
    }
    public function gerarPdf()
    {
        Gate::authorize('viewAny', Venda::class);

        $vendas = Venda::with(['funcionario', 'itens.produto'])
                      ->orderBy('created_at', 'desc')
                      ->get();

        $pdf = Pdf::loadView('vendas.pdf', compact('vendas'));

        return $pdf->download('relatorio_vendas.pdf');
    }
}
