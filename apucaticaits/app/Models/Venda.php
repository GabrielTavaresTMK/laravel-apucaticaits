<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Venda extends Model
{
    protected $table = 'vendas'; 

    protected $fillable = [
        'user_id',
        'nome_cliente',   
        'email_cliente',
        'total'
    ];

    public function itens()
    {
        return $this->hasMany(ItemVenda::class, 'venda_id');
    }

    public function funcionario()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
