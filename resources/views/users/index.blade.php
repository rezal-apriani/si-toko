
<x-layouts.app title="Manajemen Pengguna">
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <form method="GET" action="{{ route('users.index') }}" class="row g-2 mb-3">
                <div class="col-md-5">
                    <input
                        type="search"
                        name="search"
                        value="{{ $filters['search'] }}"
                        class="form-control"
                        placeholder="Cari nama atau email..."
                    >
                </div>

                <div class="col-md-3">
                    <select name="role" class="form-select">
                        <option value="">Semua role</option>

                        @foreach ($roles as $role)
                            <option
                                value="{{ $role->value }}"
                                @selected($filters['role'] === $role->value)
                            >
                                {{ $role->label() }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-auto d-flex gap-2">
                    <button type="submit" class="btn btn-outline-primary">
                        <i class="bi bi-funnel me-1"></i>
                        Terapkan
                    </button>

                    <a href="{{ route('users.index') }}" class="btn btn-outline-secondary">
                        Reset
                    </a>
                </div>

                <div class="col-md text-md-end">
                    <a href="{{ route('users.create') }}" class="btn btn-primary">
                        <i class="bi bi-person-plus me-1"></i>
                        Tambah Pengguna
                    </a>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="text-center">No</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>No. HP</th>
                            <th>Role</th>
                            <th>Status</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($users as $user)
                            <tr>
                                <td class="text-center">
                                    {{ $users->firstItem() + $loop->index }}
                                </td>

                                <td class="fw-semibold">
                                    {{ $user->name }}
                                </td>

                                <td>
                                    {{ $user->email }}
                                </td>

                                <td>
                                    {{ $user->phone ?? '-' }}
                                </td>

                                <td>
                                    <span class="badge text-bg-primary">
                                        {{ $user->role->label() }}
                                    </span>
                                </td>

                                <td>
                                    @if ($user->is_active)
                                        <span class="badge text-bg-success">
                                            Aktif
                                        </span>
                                    @else
                                        <span class="badge text-bg-secondary">
                                            Nonaktif
                                        </span>
                                    @endif
                                </td>

                                <td class="text-end">
                                    <a
                                        href="{{ route('users.edit', $user) }}"
                                        class="btn btn-sm btn-outline-secondary"
                                        title="Ubah"
                                    >
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-body-secondary py-4">
                                    Data pengguna tidak ditemukan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if ($users->hasPages())
            <div class="card-footer bg-white">
                {{ $users->links() }}
            </div>
        @endif
    </div>
</x-layouts.app>
