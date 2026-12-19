<?php

namespace App\Policies;

use App\Enums\Role;
use App\Enums\SaleStatus;
use App\Models\Sale;
use App\Models\User;

class SalePolicy
{
    /**
     * Semua role boleh membuka daftar transaksi.
     * (Petugas hanya melihat transaksinya sendiri, diatur di controller.)
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * Admin dan pimpinan melihat semua transaksi; petugas hanya miliknya.
     */
    public function view(User $user, Sale $sale): bool
    {
        if ($user->hasRole(Role::Admin, Role::Pimpinan)) {
            return true;
        }

        return $sale->user_id === $user->id;
    }

    /**
     * Admin dan petugas boleh membuat transaksi. Pimpinan tidak.
     */
    public function create(User $user): bool
    {
        return $user->hasRole(Role::Admin, Role::Petugas);
    }

    /**
     * Menandai lunas: transaksi harus Menunggu; admin boleh semua,
     * petugas hanya transaksi miliknya.
     */
    public function pay(User $user, Sale $sale): bool
    {
        if ($sale->status !== SaleStatus::Pending) {
            return false;
        }

        if ($user->hasRole(Role::Admin)) {
            return true;
        }

        return $user->hasRole(Role::Petugas) && $sale->user_id === $user->id;
    }

    /**
     * Membatalkan: hanya admin, dan transaksi belum dibatalkan.
     */
    public function cancel(User $user, Sale $sale): bool
    {
        return $user->hasRole(Role::Admin)
            && $sale->status !== SaleStatus::Cancelled;
    }
}
