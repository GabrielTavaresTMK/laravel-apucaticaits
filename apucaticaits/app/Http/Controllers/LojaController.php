<?php

namespace App\Http\Controllers;

use App\Models\Produto;
use Illuminate\Http\Request;

class LojaController extends Controller
{
    public function index(Request $request)
    {
        $query = Produto::query()->where('estoque', '>', 0);

        if ($request->filled('q')) {
            $query->where('nome', 'like', '%' . $request->q . '%');
        }

        if ($request->filled('categoria')) {
            $query->where('categoria', $request->categoria);
        }

        $produtos = $query->orderBy('created_at', 'desc')->get();

        $categorias = Produto::select('categoria')->distinct()->pluck('categoria');

        return view('loja.index', compact('produtos', 'categorias'));
    }
}
