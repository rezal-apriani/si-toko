<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Membuat satu akun untuk setiap role
     * Password semua akun: password
     */
    public function run(): void
    {
        User::factory()->admin()->create([
            'name' => 'Administrator',
            'email' => 'admin@sitoko.test',
        ]);

        User::factory()->create([
            'name' => 'Petugas Kasir',
            'email' => 'petugas@sitoko.test',
        ]);

        User::factory()->pimpinan()->create([
            'name' => 'Pimpinan Toko',
            'email' => 'pimpinan@sitoko.test',
        ]);
    }
}
