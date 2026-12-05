<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Customer;
use App\Models\Product;
use Illuminate\View\View;

class DashboardController extends Controller
{
    // * Menampilkan ringkasan data pada halaman dashboard.
    public function index(): View
    {
        return view('dashboard', [
            'totalCategories' => Category::count(),
            'totalProducts' => Product::count(),
            'totalCustomers' => Customer::count(),
            'totalStock' => (int) Product::sum('stock'),
            'lowStockProducts' => Product::with('category')
                ->where('stock', '<=', 10)
                ->orderBy('stock')
                ->limit(5)
                ->get(),
        ]);
    }
}
