
@props(['title' => 'Dashboard'])

@use('App\Enums\Role')
@use('App\Models\Category')
@use('App\Models\Product')

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title }} | {{ config('app.name') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-body-tertiary d-flex flex-column min-vh-100">

    {{-- Navbar --}}
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-semibold" href="{{ route('dashboard') }}">
                <i class="bi bi-shop me-1"></i>
                {{ config('app.name') }}
            </a>

            <button
                class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#menuUtama"
                aria-controls="menuUtama"
                aria-expanded="false"
                aria-label="Buka menu"
            >
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="menuUtama">
                <ul class="navbar-nav me-auto">
                    {{-- Dashboard --}}
                    <li class="nav-item">
                        <a
                            @class(['nav-link', 'active' => request()->routeIs('dashboard')])
                            href="{{ route('dashboard') }}"
                        >
                            <i class="bi bi-speedometer2 me-1"></i>
                            Dashboard
                        </a>
                    </li>

                    {{-- Produk --}}
                    @can('viewAny', Product::class)
                        <li class="nav-item">
                            <a
                                @class(['nav-link', 'active' => request()->routeIs('products.*')])
                                href="{{ route('products.index') }}"
                            >
                                <i class="bi bi-box-seam me-1"></i>
                                Produk
                            </a>
                        </li>
                    @endcan

                    {{-- Kategori --}}
                    @can('viewAny', Category::class)
                        <li class="nav-item">
                            <a
                                @class(['nav-link', 'active' => request()->routeIs('categories.*')])
                                href="{{ route('categories.index') }}"
                            >
                                <i class="bi bi-tags me-1"></i>
                                Kategori
                            </a>
                        </li>
                    @endcan

                    {{-- Manajemen Pengguna --}}
                    @if (auth()->user()->hasRole(Role::Admin))
                        <li class="nav-item">
                            <a
                                @class(['nav-link', 'active' => request()->routeIs('users.*')])
                                href="{{ route('users.index') }}"
                            >
                                <i class="bi bi-people me-1"></i>
                                Pengguna
                            </a>
                        </li>
                    @endif

                    {{-- Menu Transaksi --}}
                    <li class="nav-item">
                        <span class="nav-link disabled" title="Dibuat pada Pertemuan 3">
                            <i class="bi bi-cart me-1"></i>
                            Transaksi
                        </span>
                    </li>

                    {{-- Menu Laporan --}}
                    <li class="nav-item">
                        <span class="nav-link disabled" title="Dibuat pada Pertemuan 4">
                            <i class="bi bi-file-earmark-text me-1"></i>
                            Laporan
                        </span>
                    </li>
                </ul>

                {{-- User Dropdown --}}
                <ul class="navbar-nav">
                    <li class="nav-item dropdown">
                        <a
                            class="nav-link dropdown-toggle"
                            href="#"
                            role="button"
                            data-bs-toggle="dropdown"
                            aria-expanded="false"
                        >
                            <i class="bi bi-person-circle me-1"></i>
                            {{ auth()->user()->name }}

                            <span class="badge text-bg-light ms-1">
                                {{ auth()->user()->role->label() }}
                            </span>
                        </a>

                        <ul class="dropdown-menu dropdown-menu-end">
                            <li>
                                <a class="dropdown-item" href="{{ route('profile.edit') }}">
                                    <i class="bi bi-person-gear me-1"></i>
                                    Profil Saya
                                </a>
                            </li>

                            <li>
                                <hr class="dropdown-divider">
                            </li>

                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf

                                    <button type="submit" class="dropdown-item text-danger">
                                        <i class="bi bi-box-arrow-right me-1"></i>
                                        Keluar
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    {{-- Main Content --}}
    <main class="container py-4 flex-grow-1">
        <h1 class="h3 mb-4">{{ $title }}</h1>

        <x-flash />

        {{ $slot }}
    </main>

    {{-- Footer --}}
    <footer class="border-top bg-white py-3">
        <div class="container text-center text-body-secondary small">
            &copy; {{ date('Y') }} {{ config('app.name') }}
            &middot; Praktikum Laravel 13
        </div>
    </footer>

</body>
</html>
