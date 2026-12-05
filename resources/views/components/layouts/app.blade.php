@props(['title' => 'Dashboard'])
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
<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
<div class="container">
<a class="navbar-brand fw-semibold" href="{{ route('dashboard') }}">
<i class="bi bi-shop me-1"></i> {{ config('app.name') }}
</a>
<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bstarget="#menuUtama"
aria-controls="menuUtama" aria-expanded="false" aria-label="Buka menu">
<span class="navbar-toggler-icon"></span>
</button>
<div class="collapse navbar-collapse" id="menuUtama">
<ul class="navbar-nav me-auto">
<li class="nav-item">
<a @class(['nav-link', 'active' => request()->routeIs('dashboard')]) href="{{
route('dashboard') }}">
<i class="bi bi-speedometer2 me-1"></i> Dashboard
</a>
</li>
<li class="nav-item">
<a @class(['nav-link', 'active' => request()->routeIs('products.*')]) href="{{
route('products.index') }}">
<i class="bi bi-box-seam me-1"></i> Produk
</a>
</li>
<li class="nav-item">
<span class="nav-link disabled" title="Dibuat pada Pertemuan 3">
<i class="bi bi-cart me-1"></i> Transaksi
</span>
</li>
<li class="nav-item">
<span class="nav-link disabled" title="Dibuat pada Pertemuan 4">
<i class="bi bi-file-earmark-text me-1"></i> Laporan
</span>
</li>
</ul>
</div>
</div>
</nav>
<main class="container py-4 flex-grow-1">
<h1 class="h3 mb-4">{{ $title }}</h1>
{{ $slot }}
</main>
<footer class="border-top bg-white py-3">
<div class="container text-center text-body-secondary small">
&copy; {{ date('Y') }} {{ config('app.name') }} &middot; Praktikum Laravel 13
</div>
</footer>
</body>
</html>