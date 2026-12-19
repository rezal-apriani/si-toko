<?php

namespace Tests\Feature;

use App\Enums\SaleStatus;
use App\Models\Product;
use App\Models\Sale;
use App\Models\User;
use App\Services\SaleService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SaleTest extends TestCase
{
    use RefreshDatabase;

    private User $petugas;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        $this->petugas = User::factory()->create();
    }

    /**
     * Membuat transaksi lewat service untuk test yang tidak menguji form.
     */
    private function makeSale(User $user, Product $product, int $quantity = 1): Sale
    {
        return app(SaleService::class)->create([
            'sale_date' => now()->format('Y-m-d'),
            'customer_id' => null,
            'notes' => null,
            'items' => [
                [
                    'product_id' => $product->id,
                    'quantity' => $quantity,
                ],
            ],
        ], $user);
    }

    public function test_petugas_dapat_membuat_transaksi_dan_stok_berkurang(): void
    {
        $beras = Product::factory()->create([
            'price' => 72000,
            'stock' => 10,
        ]);

        $gula = Product::factory()->create([
            'price' => 17500,
            'stock' => 5,
        ]);

        $response = $this->actingAs($this->petugas)->post(route('sales.store'), [
            'sale_date' => now()->format('Y-m-d'),
            'customer_id' => null,
            'items' => [
                [
                    'product_id' => $beras->id,
                    'quantity' => 2,
                ],
                [
                    'product_id' => $gula->id,
                    'quantity' => 3,
                ],
            ],
        ]);

        $sale = Sale::firstOrFail();

        $response->assertRedirect(route('sales.show', $sale));

        $this->assertSame(
            'INV-'.now()->format('Ymd').'-0001',
            $sale->invoice_number
        );

        $this->assertSame(SaleStatus::Pending, $sale->status);
        $this->assertSame('196500.00', $sale->total); // 2 x 72.000 + 3 x 17.500
        $this->assertSame($this->petugas->id, $sale->user_id);
        $this->assertCount(2, $sale->items);
        $this->assertSame(8, $beras->fresh()->stock);
        $this->assertSame(2, $gula->fresh()->stock);

        $this->assertDatabaseHas('sale_status_histories', [
            'sale_id' => $sale->id,
            'from_status' => null,
            'to_status' => 'pending',
        ]);
    }

    public function test_harga_dan_total_dari_form_diabaikan(): void
    {
        $product = Product::factory()->create([
            'price' => 10000,
            'stock' => 10,
        ]);

        $this->actingAs($this->petugas)->post(route('sales.store'), [
            'sale_date' => now()->format('Y-m-d'),
            'total' => 1,
            'status' => 'paid',
            'items' => [
                [
                    'product_id' => $product->id,
                    'quantity' => 2,
                    'price' => 1,
                ],
            ],
        ]);

        $sale = Sale::firstOrFail();

        $this->assertSame('20000.00', $sale->total);
        $this->assertSame(SaleStatus::Pending, $sale->status);
        $this->assertSame('10000.00', $sale->items->first()->price);
    }

    public function test_transaksi_ditolak_bila_stok_tidak_cukup(): void
    {
        $cukup = Product::factory()->create([
            'stock' => 10,
        ]);

        $kurang = Product::factory()->create([
            'name' => 'Kopi Bubuk',
            'stock' => 2,
        ]);

        $response = $this->actingAs($this->petugas)
            ->from(route('sales.create'))
            ->post(route('sales.store'), [
                'sale_date' => now()->format('Y-m-d'),
                'items' => [
                    [
                        'product_id' => $cukup->id,
                        'quantity' => 1,
                    ],
                    [
                        'product_id' => $kurang->id,
                        'quantity' => 5,
                    ],
                ],
            ]);

        $response->assertRedirect(route('sales.create'));
        $response->assertSessionHasErrors('items');

        $this->assertDatabaseCount('sales', 0);
        $this->assertSame(10, $cukup->fresh()->stock); // Tidak ada yang berubah (rollback)
        $this->assertSame(2, $kurang->fresh()->stock);
    }

    public function test_validasi_transaksi(): void
    {
        $product = Product::factory()->create();

        $this->actingAs($this->petugas)->post(route('sales.store'), [
            'sale_date' => now()->addDay()->format('Y-m-d'),
            'items' => [
                [
                    'product_id' => $product->id,
                    'quantity' => 0,
                ],
                [
                    'product_id' => $product->id,
                    'quantity' => 1,
                ],
            ],
        ])->assertSessionHasErrors([
            'sale_date',
            'items.0.quantity',
            'items.0.product_id',
        ]);

        $this->actingAs($this->petugas)->post(route('sales.store'), [
            'sale_date' => now()->format('Y-m-d'),
        ])->assertSessionHasErrors('items');
    }

    public function test_nomor_faktur_berurutan_per_hari(): void
    {
        $product = Product::factory()->create([
            'stock' => 10,
        ]);

        $first = $this->makeSale($this->petugas, $product);
        $second = $this->makeSale($this->petugas, $product);

        $prefix = 'INV-'.now()->format('Ymd');

        $this->assertSame($prefix.'-0001', $first->invoice_number);
        $this->assertSame($prefix.'-0002', $second->invoice_number);
    }

    public function test_pimpinan_tidak_dapat_membuat_transaksi(): void
    {
        $pimpinan = User::factory()->pimpinan()->create();

        $this->actingAs($pimpinan)
            ->get(route('sales.create'))
            ->assertForbidden();

        $this->actingAs($pimpinan)
            ->post(route('sales.store'), [])
            ->assertForbidden();
    }

    public function test_petugas_hanya_melihat_transaksi_miliknya(): void
    {
        $product = Product::factory()->create([
            'stock' => 10,
        ]);

        $lain = User::factory()->create();

        $milikSaya = $this->makeSale($this->petugas, $product);
        $milikLain = $this->makeSale($lain, $product);

        $this->actingAs($this->petugas)
            ->get(route('sales.index'))
            ->assertOk()
            ->assertSee($milikSaya->invoice_number)
            ->assertDontSee($milikLain->invoice_number);

        $this->actingAs($this->petugas)
            ->get(route('sales.show', $milikLain))
            ->assertForbidden();
    }

    public function test_petugas_dapat_melunasi_transaksi_miliknya_saja(): void
    {
        $product = Product::factory()->create([
            'stock' => 10,
        ]);

        $milikSaya = $this->makeSale($this->petugas, $product);
        $milikLain = $this->makeSale(User::factory()->create(), $product);

        $this->actingAs($this->petugas)
            ->patch(route('sales.pay', $milikSaya))
            ->assertRedirect(route('sales.show', $milikSaya));

        $this->actingAs($this->petugas)
            ->patch(route('sales.pay', $milikLain))
            ->assertForbidden();

        $milikSaya->refresh();

        $this->assertSame(SaleStatus::Paid, $milikSaya->status);
        $this->assertNotNull($milikSaya->paid_at);
        $this->assertSame(2, $milikSaya->histories()->count());

        // Transaksi yang sudah lunas tidak bisa dilunasi lagi.
        $this->actingAs($this->petugas)
            ->patch(route('sales.pay', $milikSaya))
            ->assertForbidden();
    }

    public function test_hanya_admin_dapat_membatalkan_dan_stok_kembali(): void
    {
        $admin = User::factory()->admin()->create();

        $product = Product::factory()->create([
            'stock' => 10,
        ]);

        $sale = $this->makeSale($this->petugas, $product, 4);

        $this->assertSame(6, $product->fresh()->stock);

        $this->actingAs($this->petugas)
            ->patch(route('sales.cancel', $sale), [
                'reason' => 'Salah input',
            ])
            ->assertForbidden();

        $this->actingAs($admin)
            ->patch(route('sales.cancel', $sale), [
                'reason' => '',
            ])
            ->assertSessionHasErrors('reason');

        $this->actingAs($admin)
            ->patch(route('sales.cancel', $sale), [
                'reason' => 'Salah input',
            ])
            ->assertRedirect(route('sales.show', $sale));

        $this->assertSame(SaleStatus::Cancelled, $sale->fresh()->status);
        $this->assertSame(10, $product->fresh()->stock);

        $this->assertDatabaseHas('sale_status_histories', [
            'sale_id' => $sale->id,
            'from_status' => 'pending',
            'to_status' => 'cancelled',
            'note' => 'Salah input',
        ]);

        // Pembatalan kedua ditolak sehingga stok tidak bertambah dua kali.
        $this->actingAs($admin)
            ->patch(route('sales.cancel', $sale), [
                'reason' => 'Lagi',
            ])
            ->assertForbidden();

        $this->assertSame(10, $product->fresh()->stock);
    }

    public function test_halaman_detail_dan_cetak_dapat_dibuka(): void
    {
        $product = Product::factory()->create([
            'name' => 'Teh Celup',
            'stock' => 10,
        ]);

        $sale = $this->makeSale($this->petugas, $product, 2);

        $this->actingAs($this->petugas)
            ->get(route('sales.show', $sale))
            ->assertOk()
            ->assertSee($sale->invoice_number)
            ->assertSee('Teh Celup')
            ->assertSee('Menunggu Pembayaran');

        $this->actingAs($this->petugas)
            ->get(route('sales.print', $sale))
            ->assertOk()
            ->assertSee('FAKTUR');
    }
}
