
<x-layouts.app title="Dashboard Petugas">
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('products.index') }}" class="row g-2 align-items-center">
                <div class="col-md">
                    <label for="search" class="visually-hidden">Cari produk</label>
                    <input
                        type="search"
                        id="search"
                        name="search"
                        class="form-control form-control-lg"
                        placeholder="Cek stok: ketik nama atau kode barang..."
                    >
                </div>

                <div class="col-6 col-md-auto">
                    <button type="submit" class="btn btn-outline-primary btn-lg w-100">
                        <i class="bi bi-search me-1"></i> Cari
                    </button>
                </div>

                <div class="col-6 col-md-auto">
                    <a href="{{ route('sales.create') }}" class="btn btn-primary btn-lg w-100">
                        <i class="bi bi-cart-plus me-1"></i> Transaksi Baru
                    </a>
                </div>
            </form>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-6 col-lg-3">
            <x-stat-card
                label="Transaksi Saya Hari Ini"
                :value="$todayCount"
                icon="receipt"
                color="primary"
            />
        </div>

        <div class="col-6 col-lg-3">
            <x-stat-card
                label="Lunas Hari Ini"
                :value="'Rp ' . number_format($todayPaid, 0, ',', '.')"
                icon="cash-coin"
                color="success"
            />
        </div>

        <div class="col-6 col-lg-3">
            <x-stat-card
                label="Menunggu Pembayaran"
                :value="$pendingCount"
                icon="hourglass-split"
                color="warning"
            />
        </div>

        <div class="col-6 col-lg-3">
            <x-stat-card
                label="Total Stok"
                :value="number_format($totalStock, 0, ',', '.')"
                icon="stack"
                color="info"
            />
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white fw-semibold">
                    <i class="bi bi-receipt me-1"></i> Transaksi Terakhir Saya
                </div>

                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <tbody>
                            @forelse ($latestSales as $sale)
                                <tr>
                                    <td>
                                        <a href="{{ route('sales.show', $sale) }}">
                                            <code>{{ $sale->invoice_number }}</code>
                                        </a>
                                    </td>

                                    <td>
                                        {{ $sale->customer?->name ?? 'Pembeli Umum' }}
                                    </td>

                                    <td class="text-end">
                                        Rp {{ number_format($sale->total, 0, ',', '.') }}
                                    </td>

                                    <td>
                                        <span class="badge text-bg-{{ $sale->status->color() }}">
                                            {{ $sale->status->label() }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td class="text-center text-body-secondary py-4">
                                        Belum ada transaksi.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <x-low-stock-table :products="$lowStockProducts" />
        </div>
    </div>
</x-layouts.app>
