@use('App\Models\Category')

<x-layouts.app title="Kategori">
    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <div class="row g-2 mb-3">
                <div class="col-md">
                    <form
                        method="GET"
                        action="{{ route('categories.index') }}"
                        class="d-flex gap-2"
                    >
                        <input
                            type="search"
                            name="search"
                            value="{{ $search }}"
                            class="form-control"
                            placeholder="Cari nama kategori..."
                        >

                        <button type="submit" class="btn btn-outline-primary">
                            <i class="bi bi-search"></i>
                        </button>
                    </form>
                </div>

                @can('create', Category::class)
                    <div class="col-md-auto">
                        <a href="{{ route('categories.create') }}" class="btn btn-primary w-100">
                            <i class="bi bi-plus-lg me-1"></i>
                            Tambah Kategori
                        </a>
                    </div>
                @endcan
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="text-center">No</th>
                            <th>Nama Kategori</th>
                            <th>Deskripsi</th>
                            <th class="text-end">Jumlah Produk</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($categories as $category)
                            <tr>
                                <td class="text-center">
                                    {{ $categories->firstItem() + $loop->index }}
                                </td>

                                <td class="fw-semibold">
                                    {{ $category->name }}
                                </td>

                                <td>{{ $category->description }}</td>

                                <td class="text-end">
                                    {{ $category->products_count }}
                                </td>

                                <td class="text-end text-nowrap">
                                    @can('update', $category)
                                        <a
                                            href="{{ route('categories.edit', $category) }}"
                                            class="btn btn-sm btn-outline-secondary"
                                            title="Ubah"
                                        >
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                    @endcan

                                    @can('delete', $category)
                                        <form
                                            method="POST"
                                            action="{{ route('categories.destroy', $category) }}"
                                            class="d-inline"
                                            onsubmit="return confirm('Yakin menghapus kategori ini?')"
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
                                <td colspan="5" class="text-center text-body-secondary py-4">
                                    Data kategori tidak ditemukan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>

        @if ($categories->hasPages())
            <div class="card-footer bg-white">
                {{ $categories->links() }}
            </div>
        @endif

    </div>
</x-layouts.app>