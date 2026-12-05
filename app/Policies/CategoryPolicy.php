<?php

namespace App\Policies;

use App\Enums\Role;
use App\Models\Category;
use App\Models\User;

class CategoryPolicy
{
    /**
     * Semua role yang sudah login boleh melihat daftar.
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Category $category): bool
    {
        return false;
    }

    /**
     * Hanya admin yang boleh menambah data.
     */
    public function create(User $user): bool
    {
        return $user->hasRole(Role::Admin);
    }

    /**
     * Hanya admin yang boleh mengubah data.
     */
    public function update(User $user, Category $category): bool
    {
        return $user->hasRole(Role::Admin);
    }

    /**
     * Hanya admin yang boleh menghapus data.
     */
    public function delete(User $user, Category $category): bool
    {
        return $user->hasRole(Role::Admin);
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Category $category): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Category $category): bool
    {
        return false;
    }
}
