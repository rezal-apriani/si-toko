<?php

namespace Database\Seeders;

use App\Enums\Role;
use App\Models\Customer;
use App\Models\Product;
use App\Models\User;
use App\Services\SaleService;
use Illuminate\Database\Seeder;

class SaleSeeder extends Seeder
{
    /**
     * Membuat 40 transaksi contoh selama 30 hari terakhir.
     * Transaksi dibuat lewat SaleService agar stok, total, dan riwayat
     * status terisi dengan aturan yang sama seperti aplikasi sungguhan.
     */
    public function run(SaleService $service): void
    {
        $cashiers = User::whereIn('role', [Role::Admin, Role::Petugas])->get();
        $admin = User::where('role', Role::Admin)->firstOrFail();
        $customerIds = Customer::pluck('id');

        for ($i = 0; $i < 40; $i++) {
            // Pilih 1 sampai 3 produk yang stoknya masih cukup.
            $products = Product::where('stock', '>=', 5)
                ->inRandomOrder()
                ->limit(fake()->numberBetween(1, 3))
                ->get();

            if ($products->isEmpty()) {
                break;
            }

            $sale = $service->create([
                'sale_date' => now()
                    ->subDays(fake()->numberBetween(0, 29))
                    ->format('Y-m-d'),

                // Sekitar 30% transaksi adalah pembeli umum (tanpa pelanggan).
                'customer_id' => fake()->boolean(70)
                    ? $customerIds->random()
                    : null,

                'notes' => null,

                'items' => $products->map(fn (Product $product) => [
                    'product_id' => $product->id,
                    'quantity' => fake()->numberBetween(1, 3),
                ])->all(),
            ], $cashiers->random());

            // Sebagian besar lunas, sebagian kecil dibatalkan, sisanya menunggu.
            $chance = fake()->numberBetween(1, 100);

            if ($chance <= 75) {
                $service->markAsPaid($sale, $sale->user);
            } elseif ($chance <= 85) {
                $service->cancel(
                    $sale,
                    $admin,
                    'Pelanggan membatalkan pesanan.'
                );
            }
        }
    }
}
