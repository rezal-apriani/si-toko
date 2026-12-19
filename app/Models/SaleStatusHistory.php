<?php

namespace App\Models;

use App\Enums\SaleStatus;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['user_id', 'from_status', 'to_status', 'note'])]
class SaleStatusHistory extends Model
{
    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'from_status' => SaleStatus::class,
            'to_status' => SaleStatus::class,
        ];
    }

    /**
     * Pengguna yang mengubah status.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
