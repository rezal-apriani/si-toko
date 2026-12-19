
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Faktur {{ $sale->invoice_number }}</title>

    @vite(['resources/css/app.css'])

    <style>
        @media print {
            .no-print {
                display: none !important;
            }

            body {
                background: #fff !important;
            }
        }
    </style>
</head>

<body class="bg-body-tertiary">

    <div class="container py-4" style="max-width: 800px;">

        {{-- Tombol Aksi --}}
        <div class="no-print d-flex gap-2 mb-3">

            <button
                type="button"
                class="btn btn-primary"
                onclick="window.print()"
            >
                <i class="bi bi-printer me-1"></i>
                Cetak
            </button>

            <a
                href="{{ route('sales.show', $sale) }}"
                class="btn btn-outline-secondary"
            >
                Kembali
            </a>

        </div>

        {{-- Konten Faktur --}}
        <div class="bg-white p-4 border rounded">

            {{-- Header Faktur --}}
            <div class="d-flex justify-content-between align-items-start border-bottom pb-3 mb-3">

                <div>
                    <h1 class="h4 mb-0">
                        {{ config('app.name') }}
                    </h1>

                    <div class="small text-body-secondary">
                        Toko Maju Jaya
                    </div>
                </div>

                <div class="text-end">
                    <div class="h5 mb-0">
                        FAKTUR
                    </div>

                    <code>{{ $sale->invoice_number }}</code>
                </div>

            </div>

            {{-- Informasi Pelanggan dan Transaksi --}}
            <div class="row small mb-3">

                <div class="col-6">
                    <div class="text-body-secondary">
                        Kepada
                    </div>

                    <div class="fw-semibold">
                        {{ $sale->customer?->name ?? 'Pembeli Umum' }}
                    </div>

                    @if ($sale->customer)
                        <div>
                            {{ $sale->customer->phone }}
                        </div>

                        <div>
                            {{ $sale->customer->address }}
                        </div>
                    @endif
                </div>

                <div class="col-6 text-end">
                    <div>
                        Tanggal:
                        {{ $sale->sale_date->translatedFormat('d F Y') }}
                    </div>

                    <div>
                        Petugas: {{ $sale->user->name }}
                    </div>

                    <div>
                        Status:
                        <strong>{{ $sale->status->label() }}</strong>
                    </div>
                </div>

            </div>

            {{-- Tabel Detail Barang --}}
            <div class="table-responsive">
                <table class="table table-bordered align-middle">

                    <thead class="table-light">
                        <tr>
                            <th class="text-center">No</th>
                            <th>Barang</th>
                            <th class="text-center">Jumlah</th>
                            <th class="text-end">Harga</th>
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
                                </td>

                                <td class="text-center">
                                    {{ $item->quantity }}
                                    {{ $item->product->unit }}
                                </td>

                                <td class="text-end">
                                    Rp {{ number_format($item->price, 0, ',', '.') }}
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
                                TOTAL
                            </th>

                            <th class="text-end">
                                Rp {{ number_format($sale->total, 0, ',', '.') }}
                            </th>
                        </tr>
                    </tfoot>

                </table>
            </div>

            {{-- Footer Faktur --}}
            <div class="text-center border-top pt-3 mt-3">
                <p class="mb-0">
                    Terima kasih atas kunjungan Anda.
                </p>
            </div>

        </div>
    </div>

</body>

</html>
