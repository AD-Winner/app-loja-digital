<?php

namespace App\Policies;

use App\Models\Loja;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class LojaPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return false;
    }

    /******
     *
     *
     *
     *     'loja.criar',
            'loja.editar',
            'loja.apagar',
            'loja.ver',
            'loja.imprimir',
     */
    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Loja $loja): bool
    {
        return $user->can('loja.ver')
        && $user->colaborador_id === $loja->colaborador_id;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        // return false;
        // return $user->can('loja.criar');

         // 1) Verifica permissão
        if (! $user->can('loja.criar')) {
            return false;
        }

        // 2) Bloqueia parceiros individuais
        if ($user->colaborador->tipo === 'individual') {
            return false;
        }

        // 3) Empresas podem criar lojas
        return true;
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Loja $loja): bool
    {
        // return false;
          return $user->can('loja.editar')
             && $user->colaborador_id === $loja->colaborador_id;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Loja $loja): bool
    {
        // return false;
           return $user->can('loja.apagar')
             && $user->colaborador_id === $loja->colaborador_id;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Loja $loja): bool
    {
        // return false;
        return $user->can('loja.restaurar')   // só se quiseres criar esta permissão
        && $user->colaborador_id === $loja->colaborador_id;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Loja $loja): bool
    {
        // return false;
         return $user->can('loja.apagar.definitivo') // só se quiseres criar esta permissão
        && $user->colaborador_id === $loja->colaborador_id;
    }
}
