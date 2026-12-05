
@use('App\Models\Product')

<x-layouts.app title="Daftar Produk">
    <div class="card border-0 shadow-sm">
        <div class="card-body">

            {{-- Form Pencarian dan Filter --}}
            <form method="GET" action="{{ route('products.index') }}" class="row g-2 mb-3">

                <div class="col-md-4">
                    <input
                        type="search"
                        name="search"
                        value="{{ $filters['search'] }}"
                        class="form-control"
                        placeholder="Cari nama atau kode..."
                    >
                </div>

                <div class="col-6 col-md-3">
                    <select name="category_id" class="form-select">
                        <option value="">Semua kategori</option>

                        @foreach ($categories as $category)
                            <option
                                value="{{ $category->id }}"
                                @selected($filters['category_id'] === $category->id)
                            >
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-6 col-md-2">
                    <select name="stock" class="form-select">
                        <option value="">Semua stok</option>

                        <option
                            value="menipis"
                            @selected($filters['stock'] === 'menipis')
                        >
                            Menipis (1-10)
                        </option>

                        <option
                            value="habis"
                            @selected($filters['stock'] === 'habis')
                        >
                            Habis (0)
                        </option>
                    </select>
                </div>

                <div class="col-md-auto d-flex gap-2">
                    <button type="submit" class="btn btn-outline-primary">
                        <i class="bi bi-funnel me-1"></i>
                        Terapkan
                    </button>

                    <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">
                        Reset
                    </a>
                </div>

                @can('create', Product::class)
                    <div class="col-md text-md-end">
                        <a href="{{ route('products.create') }}" class="btn btn-primary">
                            <i class="bi bi-plus-lg me-1"></i>
                            Tambah Produk
                        </a>
                    </div>
                @endcan

            </form>

            {{-- Tabel Produk --}}
            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle mb-0">

                    <thead class="table-light">
                        <tr>
                            <th class="text-center">No</th>
                            <th>Gambar</th>
                            <th>Kode</th>
                            <th>Nama Barang</th>
                            <th>Kategori</th>
                            <th>Satuan</th>
                            <th class="text-end">Harga</th>
                            <th class="text-end">Stok</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($products as $product)
                            <tr>
                                <td class="text-center">
                                    {{ $products->firstItem() + $loop->index }}
                                </td>

                                <td>
                                    @if ($product->image_url)
                                        <img
                                            src="{{ $product->image_url }}"
                                            alt="{{ $product->name }}"
                                            class="rounded"
                                            width="48"
                                            height="48"
                                            style="object-fit: cover;"
                                        >
                                    @else
                                        <span
                                            class="d-inline-flex align-items-center justify-content-center rounded bg-light text-body-secondary"
                                            style="width: 48px; height: 48px;"
                                        >
                                            <i class="bi bi-image"></i>
                                        </span>
                                    @endif
                                </td>

                                <td>{{ $product->code }}</td>
                                <td>{{ $product->name }}</td>
                                <td>{{ $product->category->name }}</td>
                                <td>{{ $product->unit }}</td>

                                <td class="text-end">
                                    Rp {{ number_format($product->price, 0, ',', '.') }}
                                </td>

                                <td class="text-end">
                                    <span @class([
                                        'badge',
                                        'text-bg-danger' => $product->stock <= 10,
                                        'text-bg-success' => $product->stock > 10,
                                    ])>
                                        {{ $product->stock }}
                                    </span>
                                </td>

                                <td class="text-end text-nowrap">

                                    @can('update', $product)
                                        <a
                                            href="{{ route('products.edit', $product) }}"
                                            class="btn btn-sm btn-outline-secondary"
                                            title="Ubah"
                                        >
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                    @endcan

                                    @can('delete', $product)
                                        <form
                                            method="POST"
                                            action="{{ route('products.destroy', $product) }}"
                                            class="d-inline"
                                            onsubmit="return confirm('Yakin menghapus produk ini?')"
                                        >
                                            @csrf
                                            @method('DELETE')

                                            <button
                                                type="submit"
                                                class="btn btn-sm btn-outline-danger"
                                                title="Hapus"
                                            >
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    @endcan

                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="9" class="text-center text-body-secondary py-4">
                                    Data produk tidak ditemukan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

        </div>

        {{-- Pagination --}}
        @if ($products->hasPages())
            <div class="card-footer bg-white">
                {{ $products->links() }}
            </div>
        @endif

    </div>
</x-layouts.app>
