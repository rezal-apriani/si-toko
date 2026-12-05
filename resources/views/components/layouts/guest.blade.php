
@props(['title' => 'Masuk'])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ $title }} | {{ config('app.name') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-body-tertiary">
    <main class="container">
        <div class="row justify-content-center align-items-center min-vh-100">
            <div class="col-sm-10 col-md-7 col-lg-5 col-xl-4">

                {{-- Header Login --}}
                <div class="text-center mb-4">
                    <i class="bi bi-shop text-primary" style="font-size: 3rem;"></i>

                    <h1 class="h4 mt-2 mb-0">
                        {{ config('app.name') }}
                    </h1>

                    <p class="text-body-secondary small">
                        Sistem Informasi Penjualan dan Stok Barang
                    </p>
                </div>

                {{-- Flash Message --}}
                <x-flash />

                {{-- Content --}}
                {{ $slot }}

            </div>
        </div>
    </main>
</body>
</html>
