<?php

namespace App\Http\Controllers;

use App\Enums\Role;
use App\Enums\SaleStatus;
use App\Models\Category;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Sale;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Menampilkan dashboard sesuai role pengguna yang login.
     */
    public function index(Request $request): View
    {
        return match ($request->user()->role) {
            Role::Admin => $this->admin(),
            Role::Petugas => $this->petugas($request->user()),
            Role::Pimpinan => $this->pimpinan(),
        };
    }

    /**
     * Dashboard admin: ringkasan master data dan pengguna.
     */
    private function admin(): View
    {
        return view('dashboard.admin', [
            ...$this->summary(),
            'usersPerRole' => User::query()
                ->toBase()
                ->select('role')
                ->selectRaw('count(*) as total')
                ->groupBy('role')
                ->pluck('total', 'role'),
            'latestUsers' => User::latest()->limit(5)->get(),
            'lowStockProducts' => $this->lowStockProducts(),
            'roles' => Role::cases(),
        ]);
    }

    /**
     * Dashboard petugas: transaksi miliknya hari ini dan stok barang.
     */
    private function petugas(User $user): View
    {
        $todaySales = Sale::whereBelongsTo($user)
            ->whereDate('sale_date', today());

        return view('dashboard.petugas', [
            ...$this->summary(),
            'todayCount' => (clone $todaySales)
                ->where('status', '!=', SaleStatus::Cancelled)
                ->count(),
            'todayPaid' => (float) (clone $todaySales)
                ->where('status', SaleStatus::Paid)
                ->sum('total'),
            'pendingCount' => Sale::whereBelongsTo($user)
                ->where('status', SaleStatus::Pending)
                ->count(),
            'latestSales' => Sale::whereBelongsTo($user)
                ->with('customer')
                ->latest('id')
                ->limit(5)
                ->get(),
            'lowStockProducts' => $this->lowStockProducts(),
        ]);
    }

    /**
     * Dashboard pimpinan: nilai persediaan dan rekap per kategori.
     */
    private function pimpinan(): View
    {
        return view('dashboard.pimpinan', [
            ...$this->summary(),
            'stockValue' => (float) Product::sum(DB::raw('price * stock')),
            'categories' => Category::withCount('products')
                ->withSum('products', 'stock')
                ->orderBy('name')
                ->get(),
            'lowStockProducts' => $this->lowStockProducts(),
        ]);
    }

    /**
     * Angka ringkasan yang dipakai semua dashboard.
     *
     * @return array<string, int>
     */
    private function summary(): array
    {
        return [
            'totalCategories' => Category::count(),
            'totalProducts' => Product::count(),
            'totalCustomers' => Customer::count(),
            'totalStock' => (int) Product::sum('stock'),
        ];
    }

    /**
     * Lima produk dengan stok paling sedikit (maksimal 10).
     */
    private function lowStockProducts(): Collection
    {
        return Product::with('category')
            ->where('stock', '<=', 10)
            ->orderBy('stock')
            ->limit(5)
            ->get();
    }
}
