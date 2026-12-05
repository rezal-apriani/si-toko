
<x-layouts.app title="Tambah Pengguna">
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <form
                method="POST"
                action="{{ route('users.store') }}"
                novalidate
            >
                @csrf

                @include('users._form')
            </form>
        </div>
    </div>
</x-layouts.app>
