
@props(['products'])

<div class="card border-0 shadow-sm h-100">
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
                    @forelse ($products as $product)
                        <tr>
                            <td>{{ $product->code }}</td>
                            <td>{{ $product->name }}</td>
                            <td>{{ $product->category->name ?? '-' }}</td>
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
