<x-layouts.app title="Dashboard Petugas">
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form
                method="GET"
                action="{{ route('products.index') }}"
                class="row g-2 align-items-center"
            >
                <div class="col-md">
                    <label for="search" class="visually-hidden">
                        Cari produk
                    </label>

                    <input
                        type="search"
                        id="search"
                        name="search"
                        class="form-control form-control-lg"
                        placeholder="Cek stok: ketik nama atau kode barang..."
                    >
                </div>

                <div class="col-md-auto">
                    <button type="submit" class="btn btn-primary btn-lg w-100">
                        <i class="bi bi-search me-1"></i>
                        Cari
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-6">
            <x-stat-card
                label="Jenis Produk"
                :value="$totalProducts"
                icon="box-seam"
                color="success"
            />
        </div>

        <div class="col-6">
            <x-stat-card
                label="Total Stok"
                :value="number_format($totalStock, 0, ',', '.')"
                icon="stack"
                color="warning"
            />
        </div>
    </div>

    <x-low-stock-table :products="$lowStockProducts" />
</x-layouts.app>