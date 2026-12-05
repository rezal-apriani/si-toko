<x-layouts.app title="Daftar Produk">
<div class="card border-0 shadow-sm">
<div class="card-body p-0">
<div class="table-responsive">
<table class="table table-striped table-hover align-middle mb-0">
<thead class="table-light">
<tr>
<th class="text-center">No</th>
<th>Kode</th>
<th>Nama Barang</th>
<th>Kategori</th>
<th>Satuan</th>
<th class="text-end">Harga</th>
<th class="text-end">Stok</th>
</tr>
</thead>
<tbody>
@forelse ($products as $product)
<tr>
<td class="text-center">{{ $products->firstItem() + $loop->index }}
</td>
<td>{{ $product->code }}</td>
<td>{{ $product->name }}</td>
<td>{{ $product->category->name }}</td>
<td>{{ $product->unit }}</td>
<td class="text-end">Rp {{ number_format($product->price, 0, ',', '.')
}}</td>
<td class="text-end">
<span @class([
'badge',
'text-bg-danger' => $product->stock <= 10,
'text-bg-success' => $product->stock > 10,
])>{{ $product->stock }}</span>
</td>
</tr>
@empty
<tr>
<td colspan="7" class="text-center text-body-secondary py-4">Belum ada
data produk.</td>
</tr>
@endforelse
</tbody>
</table>
</div>
</div>
@if ($products->hasPages())
<div class="card-footer bg-white">
{{ $products->links() }}
</div>
@endif
</div>
</x-layouts.app>
