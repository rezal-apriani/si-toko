<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\View\View;

abstract class Controller
{
    /**
     * Menampilkan daftar produk beserta kategorinya, 10 data per halaman.
     */
    // public function index(): View
    // {
    //     $products = Product::with('category')
    //         ->orderBy('name')
    //         ->paginate(10);

    //     return view('products.index', [
    //         'products' => $products,
    //     ]);
    // }
}
