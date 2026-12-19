<?php

namespace App\Policies;

use App\Enums\Role;
use App\Models\Customer;
use App\Models\User;

class CustomerPolicy
{
    /**
     * Semua role boleh melihat daftar pelanggan.
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * Admin dan petugas boleh menambah pelanggan.
     */
    public function create(User $user): bool
    {
        return $user->hasRole(Role::Admin, Role::Petugas);
    }

    /**
     * Admin dan petugas boleh mengubah pelanggan.
     */
    public function update(User $user, Customer $customer): bool
    {
        return $user->hasRole(Role::Admin, Role::Petugas);
    }

    /**
     * Hanya admin yang boleh menghapus pelanggan.
     */
    public function delete(User $user, Customer $customer): bool
    {
        return $user->hasRole(Role::Admin);
    }
}
