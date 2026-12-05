<?php

namespace Tests\Feature;

use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HalamanDasarTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        // Pengujian tidak membutuhkan file hasil build Vite.
        $this->withoutVite();
    }

    public function test_dashboard_dapat_dibuka(): void
    {
        $this->seed();
        $response = $this->get(route('dashboard'));
        $response->assertOk();
        $response->assertSee('Dashboard');
        $response->assertSee('Stok Menipis');
    }

    public function test_daftar_produk_menampilkan_nama_kategori(): void
    {
        $product = Product::factory()->create(['name' => 'Kopi Uji Coba']);
        $response = $this->get(route('products.index'));
        $response->assertOk();
        $response->assertSee('Kopi Uji Coba');
        $response->assertSee($product->category->name);
    }

    public function test_daftar_produk_memakai_pagination_10_data(): void
    {
        Product::factory()->count(15)->create();
        $response = $this->get(route('products.index'));
        $response->assertOk();
        $response->assertViewHas('products', fn ($products) => $products->count() === 10 && $products->total() === 15);
    }
}
