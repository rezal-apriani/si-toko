<x-layouts.app title="Tambah Produk">
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <form
                method="POST"
                action="{{ route('products.store') }}"
                enctype="multipart/form-data"
                novalidate
            >
                @csrf

                @include('products._form')
            </form>
        </div>
    </div>
</x-layouts.app>