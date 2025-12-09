<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProdutoSeeder extends Seeder
{
    public function run()
    {
        DB::table('produtos')->insert([
            [
                'nome' => 'Camisa Madara',
                'categoria' => 'camisas',
                'preco' => 89.90,
                'estoque' => 15,
                'descricao' => 'Camisa do Madara Uchiha',
                'imagem' => 'produtos/camisa.jpeg'
            ]
        ]);
    }
}
