
@props(['title' => 'Dashboard'])

@use('App\Enums\Role')
@use('App\Models\Category')
@use('App\Models\Customer')
@use('App\Models\Product')
@use('App\Models\Sale')

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $title }} - {{ config('app.name') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>
    <nav class="navbar navbar-expand-lg bg-white border-bottom">
        <div class="container">

            <a class="navbar-brand fw-bold" href="{{ route('dashboard') }}">
                {{ config('app.name') }}
            </a>

            <button
                class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarContent"
                aria-controls="navbarContent"
                aria-expanded="false"
                aria-label="Toggle navigation"
            >
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarContent">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">

                    {{-- Dashboard --}}
                    <li class="nav-item">
                        <a
                            class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"
                            href="{{ route('dashboard') }}"
                        >
                            Dashboard
                        </a>
                    </li>

                    {{-- Produk --}}
                    @can('viewAny', Product::class)
                        <li class="nav-item">
                            <a
                                class="nav-link {{ request()->routeIs('products.*') ? 'active' : '' }}"
                                href="{{ route('products.index') }}"
                            >
                                Produk
                            </a>
                        </li>
                    @endcan

                    {{-- Kategori --}}
                    @can('viewAny', Category::class)
                        <li class="nav-item">
                            <a
                                class="nav-link {{ request()->routeIs('categories.*') ? 'active' : '' }}"
                                href="{{ route('categories.index') }}"
                            >
                                Kategori
                            </a>
                        </li>
                    @endcan

                    {{-- Pengguna --}}
                    @if (auth()->user()->hasRole(Role::Admin))
                        <li class="nav-item">
                            <a
                                class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}"
                                href="{{ route('users.index') }}"
                            >
                                Pengguna
                            </a>
                        </li>
                    @endif

                    {{-- Pelanggan --}}
                    @can('viewAny', Customer::class)
                        <li class="nav-item">
                            <a
                                class="nav-link {{ request()->routeIs('customers.*') ? 'active' : '' }}"
                                href="{{ route('customers.index') }}"
                            >
                                Pelanggan
                            </a>
                        </li>
                    @endcan

                    {{-- Transaksi --}}
                    @can('viewAny', Sale::class)
                        <li class="nav-item">
                            <a
                                class="nav-link {{ request()->routeIs('sales.*') ? 'active' : '' }}"
                                href="{{ route('sales.index') }}"
                            >
                                Transaksi
                            </a>
                        </li>
                    @endcan

                    {{-- Laporan --}}
                    <li class="nav-item">
                        <a class="nav-link" href="#">
                            Laporan
                        </a>
                    </li>

                </ul>

                {{-- Menu Pengguna --}}
                <div class="dropdown">
                    <button
                        class="btn btn-outline-secondary dropdown-toggle"
                        type="button"
                        data-bs-toggle="dropdown"
                        aria-expanded="false"
                    >
                        {{ auth()->user()->name }}
                        <span class="text-body-secondary">
                            ({{ auth()->user()->role->label() }})
                        </span>
                    </button>

                    <ul class="dropdown-menu dropdown-menu-end">

                        <li>
                            <a
                                class="dropdown-item"
                                href="{{ route('profile.edit') }}"
                            >
                                Profil Saya
                            </a>
                        </li>

                        <li>
                            <hr class="dropdown-divider">
                        </li>

                        <li>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf

                                <button
                                    type="submit"
                                    class="dropdown-item text-danger"
                                >
                                    Keluar
                                </button>
                            </form>
                        </li>

                    </ul>
                </div>
            </div>
        </div>
    </nav>

    <main class="container py-4">
        <h1 class="h3 mb-4">
            {{ $title }}
        </h1>

        {{ $slot }}
    </main>

    <footer class="border-top bg-white py-3">
        <div class="container text-center text-body-secondary small">
            &copy; {{ date('Y') }} {{ config('app.name') }}
            &middot; Praktikum Laravel 13
        </div>
    </footer>
</body>

</html>
