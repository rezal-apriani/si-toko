<x-layouts.app title="Ubah Produk">
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <form
                method="POST"
                action="{{ route('products.update', $product) }}"
                enctype="multipart/form-data"
                novalidate
            >
                @csrf
                @method('PUT')

                @include('products._form')
            </form>
        </div>
    </div>
</x-layouts.app>