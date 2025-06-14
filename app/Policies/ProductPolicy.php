<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Product;

class ProductPolicy
{
    /**
     * Permitir que qualquer utilizador (incluindo anónimo) veja o catálogo.
     */
    public function viewAny(?User $user): bool
    {
        return true; // ✅ permite visitantes
    }

    /**
     * Mostrar um único produto (também pode ser público).
     */
    public function view(?User $user, Product $product): bool
    {
        return true;
    }

    /**
     * Criar produtos – apenas membros do board.
     */
    public function create(User $user): bool
    {
        return $user->type === 'board';
    }

    /**
     * Atualizar produtos – apenas membros do board.
     */
    public function update(User $user, Product $product): bool
    {
        return $user->type === 'board';
    }

    /**
     * Apagar produtos – apenas membros do board.
     */
    public function delete(User $user, Product $product): bool
    {
        return $user->type === 'board';
    }

    /**
     * Restaurar produtos (se usares soft deletes).
     */
    public function restore(User $user, Product $product): bool
    {
        return $user->type === 'board';
    }

    /**
     * Apagar permanentemente.
     */
    public function forceDelete(User $user, Product $product): bool
    {
        return $user->type === 'board';
    }
}
