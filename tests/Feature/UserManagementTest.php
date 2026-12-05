<?php

namespace Tests\Feature;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UserManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    public function test_admin_dapat_menambah_pengguna_dengan_role(): void
    {
        $admin = User::factory()->admin()->create();
        $this->actingAs($admin)->post(route('users.store'), [
            'name' => 'Budi Pimpinan',
            'email' => 'budi@sitoko.test',
            'role' => 'pimpinan',
            'is_active' => '1',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ])->assertRedirect(route('users.index'));
        $user = User::where('email', 'budi@sitoko.test')->firstOrFail();
        $this->assertSame(Role::Pimpinan, $user->role);
        $this->assertTrue(Hash::check('rahasia123', $user->password));
    }

    public function test_admin_tidak_dapat_menonaktifkan_dirinya_sendiri(): void
    {
        $admin = User::factory()->admin()->create();
        $this->actingAs($admin)->put(route('users.update', $admin), [
            'name' => $admin->name,
            'email' => $admin->email,
            'role' => 'admin',
            'is_active' => '0',
        ])->assertSessionHas('error');
        $this->assertTrue($admin->fresh()->is_active);
    }

    public function test_form_profil_tidak_dapat_mengubah_role(): void
    {
        $petugas = User::factory()->create();
        $this->actingAs($petugas)->put(route('profile.update'), [
            'name' => 'Nama Baru',
            'email' => $petugas->email,
            'role' => 'admin',
        ])->assertRedirect(route('profile.edit'));
        $petugas->refresh();
        $this->assertSame('Nama Baru', $petugas->name);
        $this->assertSame(Role::Petugas, $petugas->role);
    }

    public function test_ganti_password_membutuhkan_password_lama_yang_benar(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->put(route('profile.password'), [
            'current_password' => 'salah',
            'password' => 'passwordbaru',
            'password_confirmation' => 'passwordbaru',
        ])->assertSessionHasErrorsIn('updatePassword', 'current_password');
        $this->actingAs($user)->put(route('profile.password'), [
            'current_password' => 'password',
            'password' => 'passwordbaru',
            'password_confirmation' => 'passwordbaru',
        ])->assertSessionHasNoErrors();
        $this->assertTrue(Hash::check('passwordbaru', $user->fresh()->password));
    }
}
