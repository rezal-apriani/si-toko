<?php

namespace App\Http\Requests;

use App\Models\Sale;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SaleRequest extends FormRequest
{
    /**
     * Otorisasi dijalankan SEBELUM validasi, sehingga pimpinan langsung
     * mendapat 403 tanpa melihat pesan validasi.
     */
    public function authorize(): bool
    {
        return $this->user()->can('create', Sale::class);
    }

    /**
     * Aturan validasi transaksi. Tanda * berarti "setiap baris" pada array items.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'sale_date' => ['required', 'date', 'before_or_equal:today'],
            'customer_id' => [
                'nullable',
                'integer',
                Rule::exists('customers', 'id')->withoutTrashed(),
            ],
            'notes' => ['nullable', 'string', 'max:500'],
            'items' => ['required', 'array', 'min:1', 'max:50'],
            'items.*.product_id' => [
                'required',
                'integer',
                'distinct',
                Rule::exists('products', 'id')->withoutTrashed(),
            ],
            'items.*.quantity' => ['required', 'integer', 'min:1', 'max:10000'],
        ];
    }

    /**
     * Nama field yang tampil di pesan error.
     *
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'sale_date' => 'tanggal transaksi',
            'customer_id' => 'pelanggan',
            'notes' => 'catatan',
            'items' => 'daftar barang',
            'items.*.product_id' => 'barang baris ke-:position',
            'items.*.quantity' => 'jumlah baris ke-:position',
        ];
    }

    /**
     * Pesan khusus untuk aturan tertentu.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'items.required' => 'Tambahkan minimal satu barang.',
            'items.*.product_id.distinct' => 'Barang pada baris ke-:position sudah dipilih di baris lain.',
            'sale_date.before_or_equal' => 'Tanggal transaksi tidak boleh melebihi hari ini.',
        ];
    }
}
