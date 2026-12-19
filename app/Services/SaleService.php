<?php

namespace App\Services;

use App\Enums\SaleStatus;
use App\Models\Product;
use App\Models\Sale;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Seluruh aturan bisnis transaksi penjualan dikumpulkan di kelas ini,
 * sehingga controller, seeder, dan test memakai logika yang sama.
 */
class SaleService
{
    /**
     * Menyimpan transaksi baru beserta detailnya, lalu mengurangi stok.
     *
     * @param array{
     *     sale_date: string,
     *     customer_id: int|null,
     *     notes: string|null,
     *     items: array<int, array{product_id: int, quantity: int}>
     * } $data
     *
     * @throws ValidationException
     */
    public function create(array $data, User $user): Sale
    {
        return DB::transaction(function () use ($data, $user) {
            // 1. Gabungkan baris dengan produk yang sama: [product_id => total qty]
            $quantities = [];

            foreach ($data['items'] as $item) {
                $productId = (int) $item['product_id'];
                $quantities[$productId] = ($quantities[$productId] ?? 0) + (int) $item['quantity'];
            }

            // 2. Ambil produk dan KUNCI barisnya sampai transaksi selesai,
            // agar dua kasir tidak menjual stok yang sama bersamaan.
            $products = Product::whereKey(array_keys($quantities))
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            // 3. Periksa stok setiap produk.
            foreach ($quantities as $productId => $quantity) {
                $product = $products->get($productId);

                if ($product === null) {
                    throw ValidationException::withMessages([
                        'items' => 'Produk yang dipilih tidak ditemukan.',
                    ]);
                }

                if ($product->stock < $quantity) {
                    throw ValidationException::withMessages([
                        'items' => "Stok {$product->name} tidak mencukupi. Tersisa {$product->stock} {$product->unit}, diminta {$quantity}.",
                    ]);
                }
            }

            // 4. Simpan header transaksi.
            $saleDate = Carbon::parse($data['sale_date']);

            $sale = new Sale([
                'invoice_number' => $this->nextInvoiceNumber($saleDate),
                'sale_date' => $saleDate,
                'customer_id' => $data['customer_id'] ?? null,
                'notes' => $data['notes'] ?? null,
            ]);

            $sale->user_id = $user->id;
            $sale->status = SaleStatus::Pending;
            $sale->total = 0;
            $sale->save();

            // 5. Simpan detail. Harga diambil dari database, BUKAN dari form.
            $total = 0;

            foreach ($quantities as $productId => $quantity) {
                $product = $products->get($productId);
                $subtotal = $product->price * $quantity;

                $sale->items()->create([
                    'product_id' => $product->id,
                    'quantity' => $quantity,
                    'price' => $product->price,
                    'subtotal' => $subtotal,
                ]);

                $product->decrement('stock', $quantity);
                $total += $subtotal;
            }

            // 6. Simpan total dan riwayat status pertama.
            $sale->total = $total;
            $sale->save();

            $this->recordHistory(
                $sale,
                $user,
                null,
                SaleStatus::Pending,
                'Transaksi dibuat.'
            );

            return $sale;
        });
    }

    /**
     * Menandai transaksi sebagai lunas.
     *
     * @throws ValidationException
     */
    public function markAsPaid(Sale $sale, User $user): Sale
    {
        return DB::transaction(function () use ($sale, $user) {
            $sale = Sale::whereKey($sale->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (! $sale->isPending()) {
                throw ValidationException::withMessages([
                    'status' => 'Hanya transaksi berstatus Menunggu Pembayaran yang dapat dilunasi.',
                ]);
            }

            $from = $sale->status;
            $sale->status = SaleStatus::Paid;
            $sale->paid_at = now();
            $sale->save();

            $this->recordHistory(
                $sale,
                $user,
                $from,
                SaleStatus::Paid,
                'Pembayaran diterima.'
            );

            return $sale;
        });
    }

    /**
     * Membatalkan transaksi dan mengembalikan stok.
     *
     * @throws ValidationException
     */
    public function cancel(Sale $sale, User $user, string $reason): Sale
    {
        return DB::transaction(function () use ($sale, $user, $reason) {
            $sale = Sale::whereKey($sale->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($sale->isCancelled()) {
                throw ValidationException::withMessages([
                    'status' => 'Transaksi ini sudah dibatalkan sebelumnya.',
                ]);
            }

            foreach ($sale->items as $item) {
                Product::withTrashed()
                    ->whereKey($item->product_id)
                    ->increment('stock', $item->quantity);
            }

            $from = $sale->status;
            $sale->status = SaleStatus::Cancelled;
            $sale->save();

            $this->recordHistory(
                $sale,
                $user,
                $from,
                SaleStatus::Cancelled,
                $reason
            );

            return $sale;
        });
    }

    /**
     * Nomor faktur berikutnya untuk tanggal tertentu: INV-20261128-0001.
     * Dipanggil di dalam DB::transaction agar lockForUpdate berlaku.
     */
    public function nextInvoiceNumber(Carbon $date): string
    {
        $prefix = 'INV-'.$date->format('Ymd').'-';

        $last = Sale::where('invoice_number', 'like', $prefix.'%')
            ->lockForUpdate()
            ->orderByDesc('invoice_number')
            ->value('invoice_number');

        $number = $last ? (int) substr($last, -4) + 1 : 1;

        return $prefix.str_pad((string) $number, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Mencatat satu baris riwayat status.
     */
    private function recordHistory(
        Sale $sale,
        User $user,
        ?SaleStatus $from,
        SaleStatus $to,
        ?string $note
    ): void {
        $sale->histories()->create([
            'user_id' => $user->id,
            'from_status' => $from,
            'to_status' => $to,
            'note' => $note,
        ]);
    }
}
