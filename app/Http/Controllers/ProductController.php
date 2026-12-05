<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProductRequest;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProductController extends Controller
{
    /**
     * Menampilkan daftar produk beserta kategorinya, 10 data per halaman.
     */
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Product::class);
        $search = $request->string('search')->trim()->toString();
        $categoryId = $request->integer('category_id');
        $stock = $request->string('stock')->toString();
        $products = Product::with('category')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('code', 'like', "%{$search}%");
                });
            })
            ->when($categoryId > 0, fn ($query) => $query->where('category_id', $categoryId))
            ->when($stock === 'menipis', fn ($query) => $query->whereBetween('stock', [1, 10]))
            ->when($stock === 'habis', fn ($query) => $query->where('stock', 0))
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('products.index', [
            'products' => $products,
            'categories' => Category::orderBy('name')->get(),
            'filters' => [
                'search' => $search,
                'category_id' => $categoryId,
                'stock' => $stock,
            ],
        ]);
    }

    /**
     * Form tambah produk.
     */
    public function create(): View
    {
        Gate::authorize('create', Product::class);

        return view('products.create', [
            'product' => new Product,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    /**
     * Menyimpan produk baru beserta gambarnya.
     */
    public function store(ProductRequest $request): RedirectResponse
    {
        Gate::authorize('create', Product::class);
        $data = $request->safe()->except('image');
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('products', 'public');
        }
        Product::create($data);

        return redirect()->route('products.index')
            ->with('success', 'Produk berhasil ditambahkan.');
    }

    /**
     * Form ubah produk.
     */
    public function edit(Product $product): View
    {
        Gate::authorize('update', $product);

        return view('products.edit', [
            'product' => $product,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    /**
     * Menyimpan perubahan produk. Gambar lama dihapus bila diganti.
     */
    public function update(ProductRequest $request, Product $product): RedirectResponse
    {
        Gate::authorize('update', $product);
        $data = $request->safe()->except('image');
        if ($request->hasFile('image')) {
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            $data['image'] = $request->file('image')->store('products', 'public');
        }
        $product->update($data);

        return redirect()->route('products.index')
            ->with('success', 'Produk berhasil diperbarui.');
    }

    /**
     * Menghapus produk (soft delete). Gambar disimpan agar data dapat dipulihkan.
     */
    public function destroy(Product $product): RedirectResponse
    {
        Gate::authorize('delete', $product);
        $product->delete();

        return redirect()->route('products.index')
            ->with('success', 'Produk berhasil dihapus.');
    }
}
