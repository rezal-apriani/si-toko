
@php
    // Baris barang: hasil input sebelumnya (bila validasi gagal) atau satu baris kosong.
    $rows = old('items', [
        [
            'product_id' => '',
            'quantity' => 1,
        ],
    ]);
@endphp

<x-layouts.app title="Transaksi Baru">

    <form
        method="POST"
        action="{{ route('sales.store') }}"
        id="sale-form"
        novalidate
    >
        @csrf

        <div class="row g-4">

            {{-- Data Transaksi --}}
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">

                        <h2 class="h6 mb-3">Data Transaksi</h2>

                        {{-- Nomor Faktur --}}
                        <div class="mb-3">
                            <label class="form-label">No. Faktur</label>

                            <input
                                type="text"
                                class="form-control"
                                value="Dibuat otomatis saat disimpan"
                                disabled
                            >
                        </div>

                        {{-- Tanggal Transaksi --}}
                        <div class="mb-3">
                            <label for="sale_date" class="form-label">
                                Tanggal <span class="text-danger">*</span>
                            </label>

                            <input
                                type="date"
                                id="sale_date"
                                name="sale_date"
                                value="{{ old('sale_date', now()->format('Y-m-d')) }}"
                                max="{{ now()->format('Y-m-d') }}"
                                @class([
                                    'form-control',
                                    'is-invalid' => $errors->has('sale_date'),
                                ])
                                required
                            >

                            @error('sale_date')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        {{-- Pelanggan --}}
                        <div class="mb-3">
                            <label for="customer_id" class="form-label">
                                Pelanggan
                            </label>

                            <select
                                id="customer_id"
                                name="customer_id"
                                @class([
                                    'form-select',
                                    'is-invalid' => $errors->has('customer_id'),
                                ])
                            >
                                <option value="">Pembeli Umum</option>

                                @foreach ($customers as $customer)
                                    <option
                                        value="{{ $customer->id }}"
                                        @selected(
                                            (string) old('customer_id') === (string) $customer->id
                                        )
                                    >
                                        {{ $customer->code }} - {{ $customer->name }}
                                    </option>
                                @endforeach
                            </select>

                            @error('customer_id')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        {{-- Catatan --}}
                        <div class="mb-0">
                            <label for="notes" class="form-label">
                                Catatan
                            </label>

                            <textarea
                                id="notes"
                                name="notes"
                                rows="2"
                                @class([
                                    'form-control',
                                    'is-invalid' => $errors->has('notes'),
                                ])
                            >{{ old('notes') }}</textarea>

                            @error('notes')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                    </div>
                </div>
            </div>

            {{-- Daftar Barang --}}
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm">

                    <div class="card-body">

                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h2 class="h6 mb-0">Daftar Barang</h2>

                            <button
                                type="button"
                                class="btn btn-sm btn-outline-primary"
                                id="add-item"
                            >
                                <i class="bi bi-plus-lg me-1"></i>
                                Tambah Baris
                            </button>
                        </div>

                        {{-- Error Daftar Barang --}}
                        @error('items')
                            <div class="alert alert-danger py-2">
                                {{ $message }}
                            </div>
                        @enderror

                        <div class="table-responsive">
                            <table class="table align-middle mb-0">

                                <thead class="table-light">
                                    <tr>
                                        <th style="min-width: 240px;">
                                            Barang
                                        </th>

                                        <th style="width: 110px;">
                                            Jumlah
                                        </th>

                                        <th class="text-end">
                                            Harga
                                        </th>

                                        <th class="text-end">
                                            Subtotal
                                        </th>

                                        <th></th>
                                    </tr>
                                </thead>

                                <tbody
                                    id="item-rows"
                                    data-next-index="{{ count($rows) }}"
                                >
                                    @foreach ($rows as $index => $row)
                                        @include('sales._item-row', [
                                            'index' => $index,
                                            'row' => $row,
                                        ])
                                    @endforeach
                                </tbody>

                                <tfoot>
                                    <tr>
                                        <th colspan="3" class="text-end">
                                            Total (perkiraan)
                                        </th>

                                        <th class="text-end" id="grand-total">
                                            Rp 0
                                        </th>

                                        <th></th>
                                    </tr>
                                </tfoot>

                            </table>
                        </div>

                        <p class="form-text mb-0">
                            Harga dan total final dihitung ulang oleh server
                            dari data produk saat transaksi disimpan.
                        </p>

                    </div>

                    {{-- Tombol Aksi --}}
                    <div class="card-footer bg-white d-flex gap-2">

                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save me-1"></i>
                            Simpan Transaksi
                        </button>

                        <a
                            href="{{ route('sales.index') }}"
                            class="btn btn-outline-secondary"
                        >
                            Batal
                        </a>

                    </div>

                </div>
            </div>

        </div>

        {{-- Cetakan baris baru. __INDEX__ diganti oleh JavaScript dengan nomor urut. --}}
        <template id="item-row-template">
            @include('sales._item-row', [
                'index' => '__INDEX__',
                'row' => [
                    'product_id' => '',
                    'quantity' => 1,
                ],
            ])
        </template>

    </form>

</x-layouts.app>
