
<x-layouts.app title="Detail Transaksi">

    {{-- Tombol Aksi --}}
    <div class="d-flex flex-wrap gap-2 mb-3">

        <a href="{{ route('sales.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>
            Kembali
        </a>

        <a
            href="{{ route('sales.print', $sale) }}"
            class="btn btn-outline-primary"
            target="_blank"
        >
            <i class="bi bi-printer me-1"></i>
            Cetak Faktur
        </a>

        @can('pay', $sale)
            <form
                method="POST"
                action="{{ route('sales.pay', $sale) }}"
                onsubmit="return confirm('Tandai transaksi ini sebagai lunas?')"
            >
                @csrf
                @method('PATCH')

                <button type="submit" class="btn btn-success">
                    <i class="bi bi-check2-circle me-1"></i>
                    Tandai Lunas
                </button>
            </form>
        @endcan

        @can('cancel', $sale)
            <button
                type="button"
                class="btn btn-outline-danger"
                data-bs-toggle="modal"
                data-bs-target="#cancelModal"
            >
                <i class="bi bi-x-circle me-1"></i>
                Batalkan
            </button>
        @endcan

    </div>

    {{-- Pesan Error --}}
    @error('status')
        <div class="alert alert-danger">
            {{ $message }}
        </div>
    @enderror

    <div class="row g-4">

        {{-- Informasi Transaksi --}}
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-body">

                    <div class="d-flex justify-content-between align-items-start mb-3">

                        <div>
                            <div class="text-body-secondary small">
                                No. Faktur
                            </div>

                            <div class="h5 mb-0">
                                <code>{{ $sale->invoice_number }}</code>
                            </div>
                        </div>

                        <span class="badge fs-6 text-bg-{{ $sale->status->color() }}">
                            {{ $sale->status->label() }}
                        </span>

                    </div>

                    {{-- Detail Pelanggan dan Transaksi --}}
                    <dl class="row small mb-4">

                        <dt class="col-sm-3">
                            Tanggal
                        </dt>

                        <dd class="col-sm-9">
                            {{ $sale->sale_date->translatedFormat('l, d F Y') }}
                        </dd>

                        <dt class="col-sm-3">
                            Pelanggan
                        </dt>

                        <dd class="col-sm-9">
                            {{ $sale->customer?->name ?? 'Pembeli Umum' }}
                        </dd>

                        <dt class="col-sm-3">
                            Petugas
                        </dt>

                        <dd class="col-sm-9">
                            {{ $sale->user->name }}
                        </dd>

                        @if ($sale->paid_at)
                            <dt class="col-sm-3">
                                Dilunasi
                            </dt>

                            <dd class="col-sm-9">
                                {{ $sale->paid_at->translatedFormat('d F Y, H:i') }}
                            </dd>
                        @endif

                        @if ($sale->notes)
                            <dt class="col-sm-3">
                                Catatan
                            </dt>

                            <dd class="col-sm-9">
                                {{ $sale->notes }}
                            </dd>
                        @endif

                    </dl>

                    {{-- Tabel Barang --}}
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">

                            <thead class="table-light">
                                <tr>
                                    <th class="text-center">No</th>
                                    <th>Barang</th>
                                    <th class="text-end">Harga</th>
                                    <th class="text-center">Jumlah</th>
                                    <th class="text-end">Subtotal</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach ($sale->items as $item)
                                    <tr>
                                        <td class="text-center">
                                            {{ $loop->iteration }}
                                        </td>

                                        <td>
                                            {{ $item->product->name }}

                                            <div class="small text-body-secondary">
                                                {{ $item->product->code }}
                                            </div>
                                        </td>

                                        <td class="text-end">
                                            Rp {{ number_format($item->price, 0, ',', '.') }}
                                        </td>

                                        <td class="text-center">
                                            {{ $item->quantity }}
                                            {{ $item->product->unit }}
                                        </td>

                                        <td class="text-end">
                                            Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>

                            <tfoot>
                                <tr>
                                    <th colspan="4" class="text-end">
                                        Total
                                    </th>

                                    <th class="text-end fs-5">
                                        Rp {{ number_format($sale->total, 0, ',', '.') }}
                                    </th>
                                </tr>
                            </tfoot>

                        </table>
                    </div>

                </div>
            </div>
        </div>

        {{-- Riwayat Status --}}
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm">

                <div class="card-header bg-white fw-semibold">
                    <i class="bi bi-clock-history me-1"></i>
                    Riwayat Status
                </div>

                <ul class="list-group list-group-flush">

                    @foreach ($sale->histories as $history)
                        <li class="list-group-item">

                            <div class="d-flex justify-content-between">

                                <span class="badge text-bg-{{ $history->to_status->color() }}">
                                    {{ $history->to_status->label() }}
                                </span>

                                <small class="text-body-secondary">
                                    {{ $history->created_at->translatedFormat('d M Y H:i') }}
                                </small>

                            </div>

                            @if ($history->from_status)
                                <div class="small mt-2">
                                    Dari **{{ $history->from_status->label() }}**
                                    oleh {{ $history->user->name }}
                                </div>
                            @else
                                <div class="small mt-2">
                                    Dibuat oleh {{ $history->user->name }}
                                </div>
                            @endif

                            @if ($history->note)
                                <div class="small text-body-secondary mt-1">
                                    "{{ $history->note }}"
                                </div>
                            @endif

                        </li>
                    @endforeach

                </ul>
            </div>
        </div>

    </div>

    {{-- Modal Pembatalan --}}
    @can('cancel', $sale)
        <div
            class="modal fade"
            id="cancelModal"
            tabindex="-1"
            aria-labelledby="cancelModalLabel"
            aria-hidden="true"
        >
            <div class="modal-dialog">
                <div class="modal-content">

                    <form
                        method="POST"
                        action="{{ route('sales.cancel', $sale) }}"
                    >
                        @csrf
                        @method('PATCH')

                        <div class="modal-header">
                            <h5 class="modal-title" id="cancelModalLabel">
                                Batalkan Transaksi
                            </h5>

                            <button
                                type="button"
                                class="btn-close"
                                data-bs-dismiss="modal"
                                aria-label="Close"
                            ></button>
                        </div>

                        <div class="modal-body">

                            <p class="text-body-secondary">
                                Masukkan alasan pembatalan transaksi ini.
                            </p>

                            <label for="reason" class="form-label">
                                Alasan Pembatalan
                            </label>

                            <textarea
                                id="reason"
                                name="reason"
                                rows="3"
                                class="form-control @error('reason') is-invalid @enderror"
                                required
                            >{{ old('reason') }}</textarea>

                            @error('reason')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>

                        <div class="modal-footer">
                            <button
                                type="button"
                                class="btn btn-outline-secondary"
                                data-bs-dismiss="modal"
                            >
                                Tutup
                            </button>

                            <button type="submit" class="btn btn-danger">
                                Batalkan Transaksi
                            </button>
                        </div>

                    </form>

                </div>
            </div>
        </div>
    @endcan

</x-layouts.app>
