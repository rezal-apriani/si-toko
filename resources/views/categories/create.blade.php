<x-layouts.app title="Tambah Kategori">
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <form
                method="POST"
                action="{{ route('categories.store') }}"
                novalidate
            >
                @csrf

                @include('categories._form')
            </form>
        </div>
    </div>
</x-layouts.app>