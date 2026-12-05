<x-layouts.app title="Dashboard Admin">
    <div class="row g-3 mb-4">

        <div class="col-6 col-lg-3">
            <x-stat-card
                label="Kategori"
                :value="$totalCategories"
                icon="tags"
                color="primary"
            />
        </div>

        <div class="col-6 col-lg-3">
            <x-stat-card
                label="Produk"
                :value="$totalProducts"
                icon="box-seam"
                color="success"
            />
        </div>

        <div class="col-6 col-lg-3">
            <x-stat-card
                label="Pelanggan"
                :value="$totalCustomers"
                icon="people"
                color="info"
            />
        </div>

        <div class="col-6 col-lg-3">
            <x-stat-card
                label="Total Stok"
                :value="number_format($totalStock, 0, ',', '.')"
                icon="stack"
                color="warning"
            />
        </div>

    </div>

    <div class="row g-3">

        <div class="col-lg-5">
            <div class="card border-0 shadow-sm h-100">

                <div class="card-header bg-white fw-semibold">
                    <i class="bi bi-person-badge me-1"></i>
                    Pengguna per Role
                </div>

                <ul class="list-group list-group-flush">
                    @foreach ($roles as $role)
                        <li class="list-group-item d-flex justify-content-between">
                            {{ $role->label() }}

                            <span class="badge text-bg-primary rounded-pill">
                                {{ $usersPerRole[$role->value] ?? 0 }}
                            </span>
                        </li>
                    @endforeach
                </ul>

                <div class="card-header bg-white fw-semibold border-top">
                    <i class="bi bi-clock-history me-1"></i>
                    Pengguna Terbaru
                </div>

                <ul class="list-group list-group-flush">
                    @foreach ($latestUsers as $user)
                        <li class="list-group-item">
                            <div class="fw-semibold">
                                {{ $user->name }}
                            </div>

                            <div class="small text-body-secondary">
                                {{ $user->email }} &middot;
                                {{ $user->role->label() }}
                            </div>
                        </li>
                    @endforeach
                </ul>

            </div>
        </div>

        <div class="col-lg-7">
            <x-low-stock-table :products="$lowStockProducts" />
        </div>

    </div>
</x-layouts.app>