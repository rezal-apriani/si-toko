<?php

namespace Database\Seeders;

use App\Models\Customer;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CustomerSeeder extends Seeder
{
    /**
    * Membuat 20 pelanggan contoh menggunakan factory.
    */
    public function run(): void
    {
        Customer::factory()->count(20)->create();
    }
}
