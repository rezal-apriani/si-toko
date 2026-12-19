<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CustomerTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_petugas_dapat_menambah_pelanggan_dengan_kode_otomatis(): void
    {
        $petugas = User::factory()->create();

        Customer::factory()->create([
            'code' => 'PLG-00007',
        ]);

        $this->actingAs($petugas)
            ->post(route('customers.store'), [
                'code' => 'PLG-99999',
                'name' => 'Budi Santoso',
                'phone' => '081234567890',
            ])
            ->assertRedirect(route('customers.index'));

        $this->assertDatabaseHas('customers', [
            'name' => 'Budi Santoso',
            'code' => 'PLG-00008',
        ]);
    }

    public function test_hanya_admin_dapat_menghapus_pelanggan(): void
    {
        $customer = Customer::factory()->create();

        $this->actingAs(User::factory()->create())
            ->delete(route('customers.destroy', $customer))
            ->assertForbidden();

        $this->actingAs(User::factory()->admin()->create())
            ->delete(route('customers.destroy', $customer))
            ->assertRedirect(route('customers.index'));

        $this->assertSoftDeleted($customer);
    }

    public function test_pimpinan_hanya_dapat_melihat_pelanggan(): void
    {
        $pimpinan = User::factory()->pimpinan()->create();

        $this->actingAs($pimpinan)
            ->get(route('customers.index'))
            ->assertOk();

        $this->actingAs($pimpinan)
            ->get(route('customers.create'))
            ->assertForbidden();
    }
}
