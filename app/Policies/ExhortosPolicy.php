<?php

namespace App\Policies;

use App\Models\ExhortoNacionalModel;
use App\Models\User;

class ExhortosPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    // public function viewAny(User $user): bool
    // {
    //     //
    // }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, ExhortoNacionalModel $exhortoNacionalModel): bool
    {
        return $user->id == $exhortoNacionalModel->sys_ins_user;
    }

    /**
     * Determine whether the user can create models.
     */
    // public function create(User $user): bool
    // {
    //     //
    // }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, ExhortoNacionalModel $exhortoNacionalModel): bool
    {
        return $user->id == $exhortoNacionalModel->sys_ins_user;
    }

    /**
     * Determine whether the user can delete the model.
     */
    // public function delete(User $user, ExhortoNacionalModel $exhortoNacionalModel): bool
    // {
    //     //
    // }

    /**
     * Determine whether the user can restore the model.
     */
    // public function restore(User $user, ExhortoNacionalModel $exhortoNacionalModel): bool
    // {
    //     //
    // }

    /**
     * Determine whether the user can permanently delete the model.
     */
    // public function forceDelete(User $user, ExhortoNacionalModel $exhortoNacionalModel): bool
    // {
    //     //
    // }
}
