<x-layouts.app title="Ubah Pengguna">
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <form
                method="POST"
                action="{{ route('users.update', $user) }}"
                novalidate
            >
                @csrf
                @method('PUT')

                @include('users._form')
            </form>
        </div>
    </div>
</x-layouts.app>