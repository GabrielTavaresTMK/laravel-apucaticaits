<?php

namespace App\Http\Controllers;

use App\Models\Produto;
use App\Models\Venda;
use App\Models\ItemVenda;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CarrinhoController extends Controller
{
    public function adicionar(Request $request, $id)
    {
        $produto = Produto::find($id);

        if (!$produto) {
            return response()->json(['erro' => 'Produto não encontrado.'], 404);
        }

        $carrinho = session()->get('carrinho', []);
        $qtdAtual = $carrinho[$id]['qtd'] ?? 0;

        if ($qtdAtual + 1 > $produto->estoque) {
            return response()->json([
                'erro' => "Estoque insuficiente! Só há {$produto->estoque} unidades disponíveis."
            ], 400);
        }

        if (isset($carrinho[$id])) {
            $carrinho[$id]['qtd']++;
        } else {
            $carrinho[$id] = [
                'qtd' => 1,
                'nome' => $produto->nome,
                'preco' => $produto->preco,
                'imagem' => $produto->imagem,
                'categoria' => $produto->categoria,
                'descricao' => $produto->descricao,
            ];
        }

        session()->put('carrinho', $carrinho);

        $totalItens = array_sum(array_column($carrinho, 'qtd'));

        return response()->json(['sucesso' => 'Adicionado ao carrinho.', 'totalItens' => $totalItens]);
    }


    public function remover(Request $request, $id)
    {
        $carrinho = session()->get('carrinho', []);

        if (!isset($carrinho[$id])) {
            return response()->json(['erro' => 'Produto não está no carrinho.'], 404);
        }

        unset($carrinho[$id]);
        session()->put('carrinho', $carrinho);

        $totalItens = array_sum(array_column($carrinho, 'qtd'));

        return response()->json(['sucesso' => 'Produto removido.', 'totalItens' => $totalItens]);
    }


    public function listar()
    {
        $carrinho = session()->get('carrinho', []);
        $total = 0;

        foreach ($carrinho as $item) {
            $total += $item['preco'] * $item['qtd'];
        }

        return response()->json([
            'itens' => $carrinho,
            'total' => number_format($total, 2, ',', '.')
        ]);
    }


    public function finalizar(Request $request)
    {
        $carrinho = session()->get('carrinho', []);

        if (empty($carrinho)) {
            return response()->json(['erro' => 'Carrinho vazio.'], 400);
        }

        try {

            DB::beginTransaction();

            $total = 0;

            foreach ($carrinho as $id => $item) {
                $produto = Produto::find($id);

                if (!$produto) {
                    return response()->json(['erro' => "Produto não encontrado."], 400);
                }

                if ($produto->estoque < $item['qtd']) {
                    return response()->json(['erro' => "Estoque insuficiente para {$produto->nome}"], 400);
                }

                $total += $produto->preco * $item['qtd'];
            }

            $venda = Venda::create([
                'user_id' => Auth::id(),
                'nome_cliente' => Auth::user()->name,
                'email_cliente' => Auth::user()->email,
                'total' => $total,
            ]);

            foreach ($carrinho as $id => $item) {
                $produto = Produto::find($id);

                ItemVenda::create([
                    'venda_id' => $venda->id,
                    'produto_id' => $produto->id,
                    'nome_produto' => $produto->nome,
                    'quantidade' => $item['qtd'],
                    'preco_unitario' => $produto->preco,
                    'subtotal' => $produto->preco * $item['qtd'],
                    'imagem' => $produto->imagem,
                ]);

                $produto->estoque -= $item['qtd'];
                $produto->save();
            }

            DB::commit();

            session()->forget('carrinho');

            return response()->json(['sucesso' => 'Compra finalizada com sucesso!']);

        } catch (\Exception $e) {

            DB::rollBack();

            return response()->json([
                'erro' => 'Erro interno ao finalizar compra.',
                'debug' => $e->getMessage()
            ], 500);
        }
    }
}
