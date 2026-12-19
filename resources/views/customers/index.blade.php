@use('App\Models\Customer')

<x-layouts.app title="Pelanggan">
    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <div class="row g-2 mb-3">
                <div class="col-md">
                    <form method="GET" action="{{ route('customers.index') }}" class="d-flex gap-2">
                        <input
                            type="search"
                            name="search"
                            value="{{ $search }}"
                            class="form-control"
                            placeholder="Cari nama, kode, atau nomor HP..."
                        >

                        <button type="submit" class="btn btn-outline-primary">
                            <i class="bi bi-search"></i>
                        </button>
                    </form>
                </div>

                @can('create', Customer::class)
                    <div class="col-md-auto">
                        <a href="{{ route('customers.create') }}" class="btn btn-primary w-100">
                            <i class="bi bi-plus-lg me-1"></i>
                            Tambah Pelanggan
                        </a>
                    </div>
                @endcan
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Kode</th>
                            <th>Nama</th>
                            <th>No. HP</th>
                            <th>Email</th>
                            <th>Transaksi</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($customers as $customer)
                            <tr>
                                <td>{{ $customers->firstItem() + $loop->index }}</td>
                                <td>
                                    <code>{{ $customer->code }}</code>
                                </td>
                                <td>{{ $customer->name }}</td>
                                <td>{{ $customer->phone ?? '-' }}</td>
                                <td>{{ $customer->email ?? '-' }}</td>
                                <td>{{ $customer->sales_count }}</td>

                                <td>
                                    <div class="d-flex gap-1">
                                        @can('update', $customer)
                                            <a
                                                href="{{ route('customers.edit', $customer) }}"
                                                class="btn btn-sm btn-outline-warning"
                                                title="Edit"
                                            >
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                        @endcan

                                        @can('delete', $customer)
                                            <form
                                                method="POST"
                                                action="{{ route('customers.destroy', $customer) }}"
                                                onsubmit="return confirm('Yakin ingin menghapus pelanggan ini?')"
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
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">
                                    Data pelanggan tidak ditemukan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($customers->hasPages())
                <div class="mt-3">
                    {{ $customers->links() }}
                </div>
            @endif

        </div>
    </div>
</x-layouts.app>