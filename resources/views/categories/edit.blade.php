<x-layouts.app title="Ubah Kategori">
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <form
                method="POST"
                action="{{ route('categories.update', $category) }}"
                novalidate
            >
                @csrf
                @method('PUT')

                @include('categories._form')
            </form>
        </div>
    </div>
</x-layouts.app>