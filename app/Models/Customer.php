<?php

namespace App\Models;

use Database\Factories\CustomerFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable(['code', 'name', 'phone', 'email', 'address'])]
class Customer extends Model
{
    /** @use HasFactory<CustomerFactory> */
    use HasFactory, SoftDeletes;

    /**
     * Transaksi yang dilakukan pelanggan ini.
     */
    public function sales(): HasMany
    {
        return $this->hasMany(Sale::class);
    }

    /**
     * Kode pelanggan berikutnya, contoh PLG-00021.
     * withTrashed() agar kode pelanggan yang sudah dihapus tidak dipakai ulang.
     */
    public static function nextCode(): string
    {
        $last = static::withTrashed()
            ->where('code', 'like', 'PLG-%')
            ->orderByDesc('code')
            ->value('code');

        $number = $last ? (int) substr($last, 4) + 1 : 1;

        return 'PLG-'.str_pad((string) $number, 5, '0', STR_PAD_LEFT);
    }
}
