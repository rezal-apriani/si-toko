<?php

namespace App\Models;

use App\Enums\SaleStatus;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * status, total, user_id, dan paid_at sengaja TIDAK fillable:
 * nilainya hanya boleh diisi oleh SaleService, bukan dari input form.
 */
#[Fillable(['invoice_number', 'sale_date', 'customer_id', 'notes'])]
class Sale extends Model
{
    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'sale_date' => 'date',
            'status' => SaleStatus::class,
            'total' => 'decimal:2',
            'paid_at' => 'datetime',
        ];
    }

    /**
     * Pelanggan (boleh kosong untuk pembeli umum).
     * withTrashed() agar nama tetap tampil walau pelanggan sudah dihapus.
     */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class)->withTrashed();
    }

    /**
     * Petugas yang mencatat transaksi.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Detail barang yang dibeli.
     */
    public function items(): HasMany
    {
        return $this->hasMany(SaleItem::class);
    }

    /**
     * Riwayat perubahan status, terbaru di atas.
     */
    public function histories(): HasMany
    {
        return $this->hasMany(SaleStatusHistory::class)->latest('id');
    }

    /**
     * Apakah transaksi masih menunggu pembayaran.
     */
    public function isPending(): bool
    {
        return $this->status === SaleStatus::Pending;
    }

    /**
     * Apakah transaksi sudah dibatalkan.
     */
    public function isCancelled(): bool
    {
        return $this->status === SaleStatus::Cancelled;
    }
}
