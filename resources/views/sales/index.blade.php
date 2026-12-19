
@use('App\Models\Sale')

<div class="card mb-4">
    <div class="card-body">
        <form action="{{ route('sales.index') }}" method="GET">
            <div class="row g-3 align-items-end">

                {{-- Pencarian --}}
                <div class="col-md-4">
                    <label for="search" class="form-label">
                        Cari Transaksi
                    </label>

                    <input
                        type="text"
                        name="search"
                        id="search"
                        class="form-control"
                        placeholder="Nomor faktur atau nama pelanggan..."
                        value="{{ request('search') }}"
                    >
                </div>

                {{-- Filter Status --}}
                <div class="col-md-3">
                    <label for="status" class="form-label">
                        Status
                    </label>

                    <select name="status" id="status" class="form-select">
                        <option value="">Semua status</option>

                        @foreach ($statuses as $status)
                            <option
                                value="{{ $status->value }}"
                                @selected(request('status') === $status->value)
                            >
                                {{ $status->label() }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Filter Tanggal Mulai --}}
                <div class="col-md-2">
                    <label for="from" class="form-label">
                        Dari Tanggal
                    </label>

                    <input
                        type="date"
                        name="from"
                        id="from"
                        class="form-control"
                        value="{{ request('from') }}"
                    >
                </div>

                {{-- Filter Tanggal Akhir --}}
                <div class="col-md-2">
                    <label for="to" class="form-label">
                        Sampai Tanggal
                    </label>

                    <input
                        type="date"
                        name="to"
                        id="to"
                        class="form-control"
                        value="{{ request('to') }}"
                    >
                </div>

                {{-- Tombol Filter --}}
                <div class="col-md-1">
                    <button type="submit" class="btn btn-primary w-100">
                        Cari
                    </button>
                </div>

                <div class="col-12">
                    <a
                        href="{{ route('sales.index') }}"
                        class="btn btn-outline-secondary btn-sm"
                    >
                        Reset
                    </a>
                </div>

            </div>
        </form>
    </div>
</div>

{{-- Tombol Transaksi Baru --}}
@can('create', Sale::class)
    <div class="d-flex justify-content-end mb-3">
        <a href="{{ route('sales.create') }}" class="btn btn-primary">
            Transaksi Baru
        </a>
    </div>
@endcan

{{-- Tabel Transaksi --}}
<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">

                <thead>
                    <tr>
                        <th>No. Faktur</th>
                        <th>Tanggal</th>
                        <th>Pelanggan</th>
                        <th>Petugas</th>
                        <th>Item</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($sales as $sale)
                        <tr>
                            <td>
                                <span class="fw-semibold">
                                    {{ $sale->invoice_number }}
                                </span>
                            </td>

                            <td>
                                {{ $sale->sale_date->translatedFormat('d M Y') }}
                            </td>

                            <td>
                                {{ $sale->customer?->name ?? 'Pembeli Umum' }}
                            </td>

                            <td>
                                {{ $sale->user->name }}
                            </td>

                            <td>
                                {{ $sale->items_count }}
                            </td>

                            <td>
                                Rp {{ number_format($sale->total, 0, ',', '.') }}
                            </td>

                            <td>
                                {{ $sale->status->label() }}
                            </td>

                            <td>
                                <a
                                    href="{{ route('sales.show', $sale) }}"
                                    class="btn btn-sm btn-outline-primary"
                                >
                                    Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-body-secondary py-4">
                                Belum ada transaksi.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

        {{-- Pagination --}}
        @if ($sales->hasPages())
            <div class="mt-3">
                {{ $sales->links() }}
            </div>
        @endif
    </div>
</div>
