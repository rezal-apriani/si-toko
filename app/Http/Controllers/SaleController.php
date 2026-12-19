<?php

namespace App\Http\Controllers;

use App\Enums\Role;
use App\Enums\SaleStatus;
use App\Http\Requests\SaleRequest;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Sale;
use App\Services\SaleService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class SaleController extends Controller
{
    /**
     * SaleService disuntikkan otomatis oleh service container Laravel.
     */
    public function __construct(private SaleService $sales) {}

    /**
     * Daftar transaksi dengan filter.
     * Petugas hanya melihat transaksinya sendiri.
     */
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Sale::class);

        $filters = [
            'search' => $request->string('search')->trim()->toString(),
            'status' => SaleStatus::tryFrom(
                $request->string('status')->toString()
            ),
            'from' => $request->date('from'),
            'to' => $request->date('to'),
        ];

        $sales = Sale::with(['customer', 'user'])
            ->withCount('items')
            ->when(
                $request->user()->hasRole(Role::Petugas),
                fn ($query) => $query->where(
                    'user_id',
                    $request->user()->id
                )
            )
            ->when(
                $filters['search'] !== '',
                function ($query) use ($filters) {
                    $query->where(function ($query) use ($filters) {
                        $query->where(
                            'invoice_number',
                            'like',
                            "%{$filters['search']}%"
                        )->orWhereHas('customer', function ($query) use ($filters) {
                            $query->where(
                                'name',
                                'like',
                                "%{$filters['search']}%"
                            );
                        });
                    });
                }
            )
            ->when(
                $filters['status'],
                fn ($query, $status) => $query->where('status', $status)
            )
            ->when(
                $filters['from'],
                fn ($query, $from) => $query->whereDate(
                    'sale_date',
                    '>=',
                    $from
                )
            )
            ->when(
                $filters['to'],
                fn ($query, $to) => $query->whereDate(
                    'sale_date',
                    '<=',
                    $to
                )
            )
            ->latest('sale_date')
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('sales.index', [
            'sales' => $sales,
            'filters' => $filters,
            'statuses' => SaleStatus::cases(),
        ]);
    }

    /**
     * Form transaksi baru.
     */
    public function create(): View
    {
        Gate::authorize('create', Sale::class);

        return view('sales.create', [
            'products' => Product::where('stock', '>', 0)
                ->orderBy('name')
                ->get(),

            'customers' => Customer::orderBy('name')
                ->get(['id', 'code', 'name']),
        ]);
    }

    /**
     * Menyimpan transaksi melalui SaleService.
     */
    public function store(SaleRequest $request): RedirectResponse
    {
        // Otorisasi sudah diperiksa di SaleRequest::authorize().
        $sale = $this->sales->create(
            $request->validated(),
            $request->user()
        );

        return redirect()
            ->route('sales.show', $sale)
            ->with(
                'success',
                "Transaksi {$sale->invoice_number} berhasil disimpan."
            );
    }

    /**
     * Detail transaksi beserta riwayat status.
     */
    public function show(Sale $sale): View
    {
        Gate::authorize('view', $sale);

        $sale->load([
            'customer',
            'user',
            'items.product',
            'histories.user',
        ]);

        return view('sales.show', [
            'sale' => $sale,
        ]);
    }

    /**
     * Tampilan faktur untuk dicetak.
     */
    public function print(Sale $sale): View
    {
        Gate::authorize('view', $sale);

        $sale->load([
            'customer',
            'user',
            'items.product',
        ]);

        return view('sales.print', [
            'sale' => $sale,
        ]);
    }

    /**
     * Menandai transaksi lunas.
     */
    public function pay(Request $request, Sale $sale): RedirectResponse
    {
        Gate::authorize('pay', $sale);

        $this->sales->markAsPaid($sale, $request->user());

        return redirect()
            ->route('sales.show', $sale)
            ->with('success', 'Transaksi ditandai lunas.');
    }

    /**
     * Membatalkan transaksi dengan alasan.
     */
    public function cancel(Request $request, Sale $sale): RedirectResponse
    {
        Gate::authorize('cancel', $sale);

        $validated = $request->validate([
            'reason' => ['required', 'string', 'max:255'],
        ], [], [
            'reason' => 'alasan pembatalan',
        ]);

        $this->sales->cancel(
            $sale,
            $request->user(),
            $validated['reason']
        );

        return redirect()
            ->route('sales.show', $sale)
            ->with(
                'success',
                'Transaksi dibatalkan dan stok telah dikembalikan.'
            );
    }
}
