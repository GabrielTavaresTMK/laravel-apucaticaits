<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Produto;

class ProdutoPolicy
{
    public function viewAny(?User $user): bool
    {
        return true;
    }

    public function view(?User $user, Produto $produto): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return $user->papel === 'funcionario';
    }

    public function update(User $user, Produto $produto): bool
    {
        return $user->papel === 'funcionario';
    }

    public function delete(User $user, Produto $produto): bool
    {
        return $user->papel === 'funcionario';
    }

    public function restore(User $user, Produto $produto): bool
    {
        return false;
    }

    public function forceDelete(User $user, Produto $produto): bool
    {
        return false;
    }
}
