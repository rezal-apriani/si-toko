<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Pesan Validasi Bahasa Indonesia
    |--------------------------------------------------------------------------
    |
    | Pesan validasi bahasa Indonesia untuk aturan yang dipakai di SI-TOKO.
    | Aturan yang tidak tercantum di sini otomatis memakai pesan bahasa Inggris
    | (APP_FALLBACK_LOCALE=en).
    |
    */

    'array' => ':Attribute harus berupa daftar.',
    'before_or_equal' => ':Attribute harus tanggal sebelum atau sama dengan :date.',
    'boolean' => ':Attribute harus bernilai benar atau salah.',
    'confirmed' => 'Konfirmasi :attribute tidak cocok.',
    'current_password' => 'Password saat ini salah.',
    'date' => ':Attribute bukan tanggal yang valid.',
    'distinct' => ':Attribute memiliki nilai yang duplikat.',
    'email' => ':Attribute harus berupa alamat email yang valid.',
    'enum' => ':Attribute yang dipilih tidak valid.',
    'exists' => ':Attribute yang dipilih tidak valid.',
    'image' => ':Attribute harus berupa gambar.',
    'in' => ':Attribute yang dipilih tidak valid.',
    'integer' => ':Attribute harus berupa bilangan bulat.',
    'lowercase' => ':Attribute harus huruf kecil.',

    'max' => [
        'array' => ':Attribute maksimal berisi :max item.',
        'file' => ':Attribute maksimal :max kilobyte.',
        'numeric' => ':Attribute maksimal :max.',
        'string' => ':Attribute maksimal :max karakter.',
    ],

    'mimes' => ':Attribute harus berupa file bertipe: :values.',

    'min' => [
        'array' => ':Attribute minimal berisi :min item.',
        'numeric' => ':Attribute minimal :min.',
        'string' => ':Attribute minimal :min karakter.',
    ],

    'numeric' => ':Attribute harus berupa angka.',
    'required' => ':Attribute wajib diisi.',
    'string' => ':Attribute harus berupa teks.',
    'unique' => ':Attribute sudah digunakan.',

    'attributes' => [
        'name' => 'nama',
        'email' => 'email',
        'password' => 'password',
        'current_password' => 'password saat ini',
        'phone' => 'nomor HP',
        'role' => 'role',
        'is_active' => 'status aktif',
        'category_id' => 'kategori',
        'code' => 'kode',
        'unit' => 'satuan',
        'price' => 'harga',
        'stock' => 'stok',
        'image' => 'gambar',
        'description' => 'deskripsi',
    ],
];
