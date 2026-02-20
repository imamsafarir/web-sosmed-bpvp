<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Konten;
use Illuminate\Auth\Access\HandlesAuthorization;

class KontenPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->can('view_any_konten');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Konten $konten): bool
    {
        return $user->can('view_konten');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->can('create_konten');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Konten $konten): bool
    {
        return $user->can('update_konten');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Konten $konten): bool
    {
        return $user->can('delete_konten');
    }

    /**
     * Determine whether the user can bulk delete.
     */
    public function deleteAny(User $user): bool
    {
        return $user->can('delete_any_konten');
    }

    /**
     * Determine whether the user can permanently delete.
     */
    public function forceDelete(User $user, Konten $konten): bool
    {
        return $user->can('force_delete_konten');
    }

    /**
     * Determine whether the user can permanently bulk delete.
     */
    public function forceDeleteAny(User $user): bool
    {
        return $user->can('force_delete_any_konten');
    }

    /**
     * Determine whether the user can restore.
     */
    public function restore(User $user, Konten $konten): bool
    {
        return $user->can('restore_konten');
    }

    /**
     * Determine whether the user can bulk restore.
     */
    public function restoreAny(User $user): bool
    {
        return $user->can('restore_any_konten');
    }

    /**
     * Determine whether the user can replicate.
     */
    public function replicate(User $user, Konten $konten): bool
    {
        return $user->can('replicate_konten');
    }

    /**
     * Determine whether the user can reorder.
     */
    public function reorder(User $user): bool
    {
        return $user->can('reorder_konten');
    }
}
