
<x-layouts.app title="Dashboard">
    <div class="row g-3 mb-4">
        {{-- Card Total Kategori --}}
        <div class="col-6 col-lg-3">
            <div class="card card-stat border-0 shadow-sm h-100">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-body-secondary small">Kategori</div>
                        <div class="fs-3 fw-semibold">{{ $totalCategories }}</div>
                    </div>
                    <i class="bi bi-tags stat-icon text-primary"></i>
                </div>
            </div>
        </div>

        {{-- Card Total Produk --}}
        <div class="col-6 col-lg-3">
            <div class="card card-stat border-0 shadow-sm h-100">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-body-secondary small">Produk</div>
                        <div class="fs-3 fw-semibold">{{ $totalProducts }}</div>
                    </div>
                    <i class="bi bi-box-seam stat-icon text-success"></i>
                </div>
            </div>
        </div>

        {{-- Card Total Pelanggan --}}
        <div class="col-6 col-lg-3">
            <div class="card card-stat border-0 shadow-sm h-100">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-body-secondary small">Pelanggan</div>
                        <div class="fs-3 fw-semibold">{{ $totalCustomers }}</div>
                    </div>
                    <i class="bi bi-people stat-icon text-info"></i>
                </div>
            </div>
        </div>

        {{-- Card Total Stok --}}
        <div class="col-6 col-lg-3">
            <div class="card card-stat border-0 shadow-sm h-100">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-body-secondary small">Total Stok</div>
                        <div class="fs-3 fw-semibold">
                            {{ number_format($totalStock, 0, ',', '.') }}
                        </div>
                    </div>
                    <i class="bi bi-stack stat-icon text-warning"></i>
                </div>
            </div>
        </div>
    </div>

    {{-- Tabel Stok Menipis --}}
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white fw-semibold">
            <i class="bi bi-exclamation-triangle text-danger me-1"></i>
            Stok Menipis (maksimal 10)
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Kode</th>
                            <th>Nama Barang</th>
                            <th>Kategori</th>
                            <th class="text-end">Stok</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($lowStockProducts as $product)
                            <tr>
                                <td>{{ $product->code }}</td>
                                <td>{{ $product->name }}</td>
                                <td>{{ $product->category->name }}</td>
                                <td class="text-end">
                                    <span class="badge text-bg-danger">
                                        {{ $product->stock }} {{ $product->unit }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-body-secondary py-4">
                                    Semua stok aman.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-layouts.app>
