<x-layouts.app title="Dashboard Pimpinan">
    <div class="row g-3 mb-4">

        <div class="col-6 col-lg-3">
            <x-stat-card
                label="Nilai Persediaan"
                :value="'Rp ' . number_format($stockValue, 0, ',', '.')"
                icon="cash-stack"
                color="success"
            />
        </div>

        <div class="col-6 col-lg-3">
            <x-stat-card
                label="Produk"
                :value="$totalProducts"
                icon="box-seam"
                color="primary"
            />
        </div>

        <div class="col-6 col-lg-3">
            <x-stat-card
                label="Pelanggan"
                :value="$totalCustomers"
                icon="people"
                color="info"
            />
        </div>

        <div class="col-6 col-lg-3">
            <x-stat-card
                label="Total Stok"
                :value="number_format($totalStock, 0, ',', '.')"
                icon="stack"
                color="warning"
            />
        </div>

    </div>

    <div class="row g-3">

        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100">

                <div class="card-header bg-white fw-semibold">
                    <i class="bi bi-diagram-3 me-1"></i>
                    Rekap per Kategori
                </div>

                <div class="table-responsive">
                    <table class="table align-middle mb-0">

                        <thead class="table-light">
                            <tr>
                                <th>Kategori</th>
                                <th class="text-end">Jenis Produk</th>
                                <th class="text-end">Total Stok</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($categories as $category)
                                <tr>
                                    <td>{{ $category->name }}</td>

                                    <td class="text-end">
                                        {{ $category->products_count }}
                                    </td>

                                    <td class="text-end">
                                        {{ number_format($category->products_sum_stock ?? 0, 0, ',', '.') }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>

                    </table>
                </div>

            </div>
        </div>

        <div class="col-lg-6">
            <x-low-stock-table :products="$lowStockProducts" />
        </div>

    </div>
</x-layouts.app>