<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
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

    public function test_tamu_diarahkan_ke_halaman_login(): void
    {
        $this->get(route('dashboard'))->assertRedirect(route('login'));
        $this->get(route('products.index'))->assertRedirect(route('login'));
    }

    public function test_daftar_produk_menampilkan_nama_kategori(): void
    {
        $product = Product::factory()->create(['name' => 'Kopi Uji Coba']);
        $response = $this->actingAs(User::factory()->create())->get(route('products.index'));
        $response->assertOk();
        $response->assertSee('Kopi Uji Coba');
        $response->assertSee($product->category->name);
    }

    public function test_daftar_produk_memakai_pagination_10_data(): void
    {
        Product::factory()->count(15)->create();
        $response = $this->actingAs(User::factory()->create())->get(route('products.index'));
        $response->assertOk();
        $response->assertViewHas('products', fn ($products) => $products->count() === 10 && $products->total() === 15);
    }
}
