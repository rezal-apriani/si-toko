<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleAccessTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    public function test_setiap_role_melihat_dashboard_masing_masing(): void
    {
        $this->actingAs(User::factory()->admin()->create())
            ->get(route('dashboard'))->assertOk()->assertViewIs('dashboard.admin');
        $this->actingAs(User::factory()->create())
            ->get(route('dashboard'))->assertOk()->assertViewIs('dashboard.petugas');
        $this->actingAs(User::factory()->pimpinan()->create())
            ->get(route('dashboard'))->assertOk()->assertViewIs('dashboard.pimpinan');
    }

    public function test_hanya_admin_yang_dapat_membuka_manajemen_pengguna(): void
    {
        $this->actingAs(User::factory()->admin()->create())
            ->get(route('users.index'))->assertOk();
        $this->actingAs(User::factory()->create())
            ->get(route('users.index'))->assertForbidden();
        $this->actingAs(User::factory()->pimpinan()->create())
            ->get(route('users.index'))->assertForbidden();
    }

    public function test_petugas_dan_pimpinan_hanya_dapat_melihat_produk(): void
    {
        $product = Product::factory()->create();
        foreach ([User::factory()->create(), User::factory()->pimpinan()->create()] as $user) {
            $this->actingAs($user)->get(route('products.index'))->assertOk();
            $this->actingAs($user)->get(route('products.create'))->assertForbidden();
            $this->actingAs($user)->get(route('products.edit', $product))->assertForbidden();
            $this->actingAs($user)->delete(route('products.destroy', $product))->assertForbidden();
        }
        $this->assertNotSoftDeleted($product);
    }
}
