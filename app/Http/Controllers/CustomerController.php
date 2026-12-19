<?php

namespace App\Http\Controllers;

use App\Http\Requests\CustomerRequest;
use App\Models\Customer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class CustomerController extends Controller
{
    /**
     * Daftar pelanggan dengan pencarian.
     */
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Customer::class);

        $search = $request->string('search')->trim()->toString();

        $customers = Customer::withCount('sales')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('code', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%");
                });
            })
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('customers.index', [
            'customers' => $customers,
            'search' => $search,
        ]);
    }

    /**
     * Form tambah pelanggan.
     */
    public function create(): View
    {
        Gate::authorize('create', Customer::class);

        return view('customers.create', [
            'customer' => new Customer(['code' => Customer::nextCode()]),
        ]);
    }

    /**
     * Menyimpan pelanggan baru dengan kode otomatis.
     */
    public function store(CustomerRequest $request): RedirectResponse
    {
        Gate::authorize('create', Customer::class);

        Customer::create([
            ...$request->validated(),
            'code' => Customer::nextCode(),
        ]);

        return redirect()->route('customers.index')
            ->with('success', 'Pelanggan berhasil ditambahkan.');
    }

    /**
     * Form ubah pelanggan.
     */
    public function edit(Customer $customer): View
    {
        Gate::authorize('update', $customer);

        return view('customers.edit', [
            'customer' => $customer,
        ]);
    }

    /**
     * Menyimpan perubahan pelanggan. Kode tidak ikut diubah.
     */
    public function update(CustomerRequest $request, Customer $customer): RedirectResponse
    {
        Gate::authorize('update', $customer);

        $customer->update($request->validated());

        return redirect()->route('customers.index')
            ->with('success', 'Data pelanggan berhasil diperbarui.');
    }

    /**
     * Menghapus (soft delete) pelanggan.
     */
    public function destroy(Customer $customer): RedirectResponse
    {
        Gate::authorize('delete', $customer);

        $customer->delete();

        return redirect()->route('customers.index')
            ->with('success', 'Pelanggan berhasil dihapus.');
    }
}
