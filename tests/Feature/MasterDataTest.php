<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class MasterDataTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();

        $this->admin = User::factory()->admin()->create();
    }

    public function test_admin_dapat_menambah_produk_dengan_gambar(): void
    {
        Storage::fake('public');

        $file = UploadedFile::fake()->image('product.jpg');

        $category = Category::factory()->create();

        $response = $this->actingAs($this->admin)->post(
            route('products.store'),
            [
                'category_id' => $category->id,
                'code' => 'BRG-12345',
                'name' => 'Teh Botol',
                'unit' => 'pcs',
                'price' => 5000,
                'stock' => 24,
                'image' => $file,
            ]
        );

        $response->assertRedirect(route('products.index'));

        $product = Product::where('code', 'BRG-12345')->firstOrFail();

        $this->assertSame('Teh Botol', $product->name);

        // Storage::disk('public')->assertExists($product->image);
        $this->assertTrue(
            Storage::disk('public')->exists($product->image)
        );
    }

    public function test_validasi_menolak_data_produk_tidak_valid(): void
    {
        $existing = Product::factory()->create();

        $response = $this->actingAs($this->admin)->post(
            route('products.store'),
            [
                'category_id' => 999,
                'code' => $existing->code,
                'name' => '',
                'unit' => 'pcs',
                'price' => -1,
                'stock' => 'banyak',
            ]
        );

        $response->assertSessionHasErrors([
            'category_id',
            'code',
            'name',
            'price',
            'stock',
        ]);

        $this->assertSame(1, Product::count());
    }

    public function test_pencarian_dan_filter_produk(): void
    {
        $makanan = Category::factory()->create([
            'name' => 'Makanan',
        ]);

        Product::factory()->for($makanan)->create([
            'name' => 'Roti Tawar',
            'stock' => 5,
        ]);

        Product::factory()->for($makanan)->create([
            'name' => 'Roti Manis',
            'stock' => 50,
        ]);

        Product::factory()->create([
            'name' => 'Sabun Cair',
            'stock' => 5,
        ]);

        $response = $this->actingAs($this->admin)->get(
            route('products.index', [
                'search' => 'roti',
                'category_id' => $makanan->id,
                'stock' => 'menipis',
            ])
        );

        $response->assertOk();

        $response->assertSee('Roti Tawar');
        $response->assertDontSee('Roti Manis');
        $response->assertDontSee('Sabun Cair');
    }

    public function test_hapus_produk_memakai_soft_delete(): void
    {
        $product = Product::factory()->create();

        $this->actingAs($this->admin)
            ->delete(route('products.destroy', $product))
            ->assertRedirect(route('products.index'));

        $this->assertSoftDeleted($product);
    }

    public function test_kategori_yang_masih_punya_produk_tidak_dapat_dihapus(): void
    {
        $product = Product::factory()->create();

        $this->actingAs($this->admin)
            ->delete(route('categories.destroy', $product->category))
            ->assertSessionHas('error');

        $this->assertNotSoftDeleted($product->category);
    }
}
