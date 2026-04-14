<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Auth\Access\Response;

class UserPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return false;
    }

    /**
     * Determine whether the user can view the model.
     */
    // public function view(User $user, User $model): bool
    // {
    //     return false;
    // }
    public function view(User $user, User $model): bool
    {
        return $user->can('utilizador.ver')
            && $user->colaborador_id === $model->colaborador_id;
      }
    /**
     * Determine whether the user can create models.
     */
    // public function create(User $user): bool
    // {
    //     return false;
    // }

    public function create(User $user): bool
    {
        return $user->can('utilizador.criar');
    }

    /**
     * Determine whether the user can update the model.
     */
    // public function update(User $user, User $model): bool
    // {
    //     return false;
    // }

    public function update(User $user, User $model): bool
    {
        return $user->can('utilizador.editar');
            // && $user->colaborador_id === $model->colaborador_id;
    }

    /**
     * Determine whether the user can delete the model.
     */
    // public function delete(User $user, User $model): bool
    // {
    //     return false;
    // }

    public function delete(User $user, User $model): bool
    {
        return $user->can('utilizador.apagar')
            && $user->colaborador_id === $model->colaborador_id;
    }

    public function print(User $user): bool
    {
        return $user->can('utilizador.imprimir');
        }

        /**
         * Determine whether the user can permanently delete the model.
        */
        public function forceDelete(User $user, User $model): bool
        {
            // return true;
            return $user->can('utilizador.apagar');
            }

        /**
         * Determine whether the user can restore the model.
         */
        public function restore(User $user, User $model): bool
        {
            // return true;
            return $user->can('utilizador.editar');
        }

        // public function restore(User $user, User $model): bool
        // {
        //     return $user->can('utilizador.restaurar')
        //         && $user->colaborador_id === $model->colaborador_id;
        // }

        // public function forceDelete(User $user, User $model): bool
        // {
        //     return $user->can('utilizador.apagar.definitivo')
        //         && $user->colaborador_id === $model->colaborador_id;
        // }
}
